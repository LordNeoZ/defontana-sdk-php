// Genera clases PHP DTO desde los schemas alcanzables por requestBody.
// Salida: src/Model/<Dominio>/<Clase>.php
//
// Convenciones:
//   - Namespace: Defontana\Sdk\Model\<Dominio> (penúltimo segmento del FQN)
//   - Clase:     último segmento, con + → _ para nested types C#
//   - Si hay colisión (Api.* vs Nova.*), las versiones Nova.* se prefijan con "Nova"
//   - Propiedades public no readonly, default null (para construcción incremental)
//   - Constructor con argumentos nombrados promocionados
//   - toArray() heredado de AbstractModel (omite nulls, serializa DTOs anidados)
//   - fromArray() override sólo cuando hay sub-objetos o listas de sub-objetos

const fs = require('fs');
const path = require('path');

const spec = JSON.parse(fs.readFileSync(path.join(__dirname, 'swagger.json'), 'utf8'));
const data = JSON.parse(fs.readFileSync(path.join(__dirname, 'schemas_to_generate.json'), 'utf8'));
const allSchemas = spec.components.schemas;

// --- Naming ---

function splitFqn(fqn) {
  const parts = fqn.split('.');
  const last = parts[parts.length - 1];
  const domain = parts.length >= 2 ? parts[parts.length - 2] : 'Misc';
  const ns = parts.slice(0, -2).join('.'); // e.g. "Nova.NetCore.Models" or "Api.Defontana.Models"
  return { ns, domain, last };
}

// Detectar colisiones dentro de dominio y prefijar Nova
const collisionTracker = {};
for (const fqn of data.allSchemas) {
  const { domain, last } = splitFqn(fqn);
  const lastSafe = last.replace(/\+/g, '_');
  const key = `${domain}\\${lastSafe}`;
  collisionTracker[key] = collisionTracker[key] || [];
  collisionTracker[key].push(fqn);
}

function classNameFor(fqn) {
  const { ns, domain, last } = splitFqn(fqn);
  const lastSafe = last.replace(/\+/g, '_');
  const key = `${domain}\\${lastSafe}`;
  const isNova = ns.startsWith('Nova.NetCore');
  if (collisionTracker[key].length > 1 && isNova) {
    return 'Nova' + lastSafe;
  }
  return lastSafe;
}

function fqcnFor(fqn) {
  const { domain } = splitFqn(fqn);
  return `Defontana\\Sdk\\Model\\${domain}\\${classNameFor(fqn)}`;
}

function nsFor(fqn) {
  const { domain } = splitFqn(fqn);
  return `Defontana\\Sdk\\Model\\${domain}`;
}

// --- Type mapping ---

// Returns { phpType, docType, isObject, refFqn, isList, listOfFqn }
function mapType(prop) {
  if (!prop) return { phpType: 'mixed', docType: 'mixed' };

  if (prop.$ref) {
    const ref = prop.$ref.split('/').pop();
    if (data.allSchemas.includes(ref)) {
      // Check if it's an enum (we don't generate classes for enums)
      const refSchema = allSchemas[ref];
      if (refSchema?.enum) {
        const t = refSchema.type === 'integer' ? 'int' : 'string';
        return { phpType: t, docType: t, enumValues: refSchema.enum };
      }
      const fqcn = fqcnFor(ref);
      // phpType siempre con leading backslash para no ser ambiguo respecto al namespace actual
      return { phpType: '\\' + fqcn, docType: '\\' + fqcn, isObject: true, refFqn: ref };
    }
    // ref not in our generate set — fallback to array
    return { phpType: 'array', docType: 'array<string,mixed>' };
  }

  if (prop.type === 'array') {
    const itemRef = prop.items?.$ref;
    if (itemRef) {
      const ref = itemRef.split('/').pop();
      if (data.allSchemas.includes(ref)) {
        const refSchema = allSchemas[ref];
        if (refSchema?.enum) {
          const t = refSchema.type === 'integer' ? 'int' : 'string';
          return { phpType: 'array', docType: `list<${t}>` };
        }
        const fqcn = fqcnFor(ref);
        return { phpType: 'array', docType: `list<\\${fqcn}>`, isList: true, listOfFqn: ref };
      }
    }
    if (prop.items?.type) {
      const inner = mapType(prop.items);
      return { phpType: 'array', docType: `list<${inner.phpType}>` };
    }
    return { phpType: 'array', docType: 'list<mixed>' };
  }

  switch (prop.type) {
    case 'string':
      return { phpType: 'string', docType: 'string' };
    case 'integer':
      return { phpType: 'int', docType: 'int' };
    case 'number':
      return { phpType: 'float', docType: 'float' };
    case 'boolean':
      return { phpType: 'bool', docType: 'bool' };
    case 'object':
      return { phpType: 'array', docType: 'array<string,mixed>' };
  }
  return { phpType: 'mixed', docType: 'mixed' };
}

// Sanitize property name (PHP reserved words, etc.)
const PHP_RESERVED = new Set([
  'class','function','interface','trait','enum','namespace','use','if','else','elseif',
  'while','for','foreach','do','switch','case','break','continue','return','public',
  'protected','private','static','final','abstract','new','clone','throw','try','catch',
  'finally','list','array','match','default','goto','print','echo','require','include',
  'require_once','include_once','yield','global','const','var','true','false','null',
  'and','or','xor','not','instanceof','as','self','parent','this','readonly','fn',
]);

function safePropName(name) {
  if (PHP_RESERVED.has(name.toLowerCase())) {
    return name + '_';
  }
  // Must start with letter or underscore
  if (/^[0-9]/.test(name)) return '_' + name;
  return name;
}

// --- Build class ---

function buildClass(fqn) {
  const schema = allSchemas[fqn];
  if (!schema || schema.type !== 'object' || !schema.properties) {
    return null; // skip enums / non-object
  }

  const className = classNameFor(fqn);
  const namespace = nsFor(fqn);
  const properties = schema.properties;
  const required = new Set(schema.required || []);

  // Imports for sub-DTOs
  const imports = new Set();

  // Constructor signature & docblock
  const ctorParams = [];
  const docLines = [];
  const fromArrayLines = [];
  const hasObjectsToHydrate = [];

  for (const [propName, prop] of Object.entries(properties)) {
    const safe = safePropName(propName);
    const t = mapType(prop);
    // Para DTOs de input siempre nullable + default null: permite construcción incremental
    // y deja la validación de campos requeridos al API (que es la fuente de verdad).
    const isNullable = true;
    const phpType = t.phpType === 'mixed' ? 'mixed' : '?' + t.phpType;

    // imports
    if (t.isObject && t.refFqn) {
      const refFqcn = fqcnFor(t.refFqn);
      if (refFqcn !== `${namespace}\\${className}` && nsFor(t.refFqn) !== namespace) {
        imports.add(refFqcn);
      }
    }
    if (t.isList && t.listOfFqn) {
      const refFqcn = fqcnFor(t.listOfFqn);
      if (refFqcn !== `${namespace}\\${className}` && nsFor(t.listOfFqn) !== namespace) {
        imports.add(refFqcn);
      }
    }

    // docblock entry
    const docType = isNullable && !t.docType.includes('|null') && t.docType !== 'mixed'
      ? t.docType + '|null'
      : t.docType;
    let docLine = `     * @var ${docType} $${safe}`;
    if (prop.description) docLine += '  ' + prop.description.replace(/\s+/g, ' ');
    if (t.enumValues) docLine += '  Valores posibles: ' + JSON.stringify(t.enumValues);
    if (safe !== propName) docLine += `  (API key: ${propName})`;
    docLines.push(docLine);

    // ctor param
    const defaultExpr = ' = null';
    if (phpType === 'mixed') {
      ctorParams.push(`        public mixed $${safe} = null,`);
    } else {
      ctorParams.push(`        public ${phpType} $${safe}${defaultExpr},`);
    }

    // fromArray hydration
    if (t.isObject && t.refFqn) {
      const refClassShort = classNameFor(t.refFqn);
      const refFqcn = fqcnFor(t.refFqn);
      const ref = nsFor(t.refFqn) === namespace ? refClassShort : '\\' + refFqcn;
      fromArrayLines.push(`            ${safe}: isset($data['${propName}']) && is_array($data['${propName}']) ? ${ref}::fromArray($data['${propName}']) : null,`);
      hasObjectsToHydrate.push(safe);
    } else if (t.isList && t.listOfFqn) {
      const refClassShort = classNameFor(t.listOfFqn);
      const refFqcn = fqcnFor(t.listOfFqn);
      const ref = nsFor(t.listOfFqn) === namespace ? refClassShort : '\\' + refFqcn;
      fromArrayLines.push(`            ${safe}: isset($data['${propName}']) && is_array($data['${propName}']) ? array_map(static fn ($i) => is_array($i) ? ${ref}::fromArray($i) : $i, $data['${propName}']) : null,`);
      hasObjectsToHydrate.push(safe);
    } else {
      fromArrayLines.push(`            ${safe}: $data['${propName}'] ?? null,`);
    }
  }

  // Sort imports
  const importLines = [...imports].sort().map(i => `use ${i};`).join('\n');

  // Class body
  const docblock = docLines.length
    ? `/**\n${docLines.map(l => l.replace(/^     /, ' ')).join('\n')}\n */\n`
    : '';

  const ctor = `    public function __construct(\n${ctorParams.join('\n')}\n    ) {\n    }`;

  const fromArrayMethod = hasObjectsToHydrate.length > 0
    ? `
    /**
     * @param array<string,mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
${fromArrayLines.join('\n')}
        );
    }`
    : '';

  const useBlock = importLines ? '\n' + importLines + '\n' : '';

  const code = `<?php

declare(strict_types=1);

namespace ${namespace};

use Defontana\\Sdk\\Model\\AbstractModel;${useBlock}

${docblock}final class ${className} extends AbstractModel
{
${ctor}${fromArrayMethod}
}
`;

  return {
    namespace,
    className,
    code,
    filePath: path.join(__dirname, '..', 'src', 'Model', namespace.split('\\').pop(), className + '.php'),
  };
}

// --- Generate ---

const outRoot = path.join(__dirname, '..', 'src', 'Model');
let generated = 0;
let skipped = 0;
const summary = {};

for (const fqn of data.allSchemas) {
  const result = buildClass(fqn);
  if (!result) { skipped++; continue; }
  const dir = path.dirname(result.filePath);
  if (!fs.existsSync(dir)) fs.mkdirSync(dir, { recursive: true });
  fs.writeFileSync(result.filePath, result.code);
  generated++;
  const dom = result.namespace.split('\\').pop();
  summary[dom] = (summary[dom] || 0) + 1;
}

console.log(`Generadas: ${generated}`);
console.log(`Saltadas (enums/no-object): ${skipped}`);
console.log('Por dominio:');
for (const [d, n] of Object.entries(summary).sort()) console.log(`  ${d}: ${n}`);
