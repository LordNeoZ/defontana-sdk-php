// Genera una clase PHP por cada tag del swagger.
// Lee endpoints.json (producido por parse_swagger.js) y escribe src/Service/<Tag>Service.php
const fs = require('fs');
const path = require('path');

const spec = JSON.parse(fs.readFileSync(path.join(__dirname, 'swagger.json'), 'utf8'));
const endpointsByTag = JSON.parse(fs.readFileSync(path.join(__dirname, 'endpoints.json'), 'utf8'));

// Skip Auth — lo escribimos a mano
const SKIP_TAGS = new Set(['Auth']);

// --- Cargar mapeo de DTOs (FQN del schema → FQCN PHP) ---
let schemasData = null;
try {
  schemasData = JSON.parse(fs.readFileSync(path.join(__dirname, 'schemas_to_generate.json'), 'utf8'));
} catch (e) {
  console.warn('schemas_to_generate.json no encontrado — los servicios no tendrán type-hints a DTOs.');
}

function dtoFqcnFor(schemaFqn) {
  if (!schemasData || !schemasData.allSchemas.includes(schemaFqn)) return null;
  const parts = schemaFqn.split('.');
  const last = parts[parts.length - 1].replace(/\+/g, '_');
  const domain = parts.length >= 2 ? parts[parts.length - 2] : 'Misc';
  const ns = parts.slice(0, -2).join('.');
  // Detect collision with prefix Nova logic (replicado de generate_dtos.js)
  const collisions = {};
  for (const fqn of schemasData.allSchemas) {
    const p = fqn.split('.');
    const l = p[p.length - 1].replace(/\+/g, '_');
    const d = p.length >= 2 ? p[p.length - 2] : 'Misc';
    const k = `${d}\\${l}`;
    collisions[k] = (collisions[k] || 0) + 1;
  }
  const key = `${domain}\\${last}`;
  const isNova = ns.startsWith('Nova.NetCore');
  const finalClass = (collisions[key] > 1 && isNova) ? 'Nova' + last : last;
  // Verify that the schema actually produces a PHP class (objects only, not enums)
  const s = spec.components?.schemas?.[schemaFqn];
  if (!s || s.type !== 'object' || !s.properties) return null;
  return `Defontana\\Sdk\\Model\\${domain}\\${finalClass}`;
}

function paramType(p) {
  const s = p.schema || {};
  if (s.type === 'integer') return 'int';
  if (s.type === 'number') return 'float';
  if (s.type === 'boolean') return 'bool';
  if (s.type === 'string') return 'string';
  return 'mixed';
}

function lcFirst(s) { return s.length ? s[0].toLowerCase() + s.slice(1) : s; }

function escapePhp(str) {
  return String(str).replace(/\\/g, '\\\\').replace(/'/g, "\\'");
}

function deriveMethodName(method, urlPath, tag) {
  // strip /api/<Tag>
  const prefix = '/api/' + tag;
  let p = urlPath.startsWith(prefix) ? urlPath.substring(prefix.length) : urlPath;
  p = p.replace(/^\//, '').replace(/\{([^}]+)\}/g, (_, n) => 'By' + n[0].toUpperCase() + n.slice(1));

  let name;
  if (p === '' || p === undefined) {
    // operations on /api/<Tag> root → use method verb
    name = (method.toLowerCase() === 'get' ? 'list' : method.toLowerCase());
  } else {
    // first segment becomes the verb
    const segs = p.split('/').filter(Boolean);
    name = segs.map((s, i) => i === 0 ? lcFirst(s) : s[0].toUpperCase() + s.slice(1)).join('');
  }
  return name;
}

function buildMethod(op, methodName, urlPath, httpMethod, opData, importsAcc) {
  // gather params
  const allParams = [];
  const pathParams = [];
  for (const p of (op.parameters || [])) {
    if (p.in === 'path') pathParams.push(p);
    if (p.in === 'query') allParams.push(p);
  }

  const required = allParams.filter(p => p.required);
  const optional = allParams.filter(p => !p.required);
  const hasBody = !!opData.bodyRef;
  const dtoFqcn = hasBody ? dtoFqcnFor(opData.bodyRef) : null;
  if (dtoFqcn) importsAcc.add(dtoFqcn);
  const bodyType = dtoFqcn
    ? `array|${dtoFqcn.split('\\').pop()}`
    : 'array';
  const bodyDoc = dtoFqcn
    ? `array<string,mixed>|\\${dtoFqcn}`
    : 'array<string,mixed>';

  // PHP signature
  const sigParts = [];
  // path params first
  for (const p of pathParams) {
    sigParts.push(`${paramType(p)} $${p.name}`);
  }
  // required query
  for (const p of required) {
    sigParts.push(`${paramType(p)} $${p.name}`);
  }
  // body (required if present)
  if (hasBody) {
    sigParts.push(`${bodyType} $body`);
  }
  // optional query (with null default)
  for (const p of optional) {
    const t = paramType(p);
    sigParts.push(`?${t === 'mixed' ? '' : t} $${p.name} = null`.replace('?  ','? ').replace('? $','$' === undefined ? '' : (t === 'mixed' ? '$' : `?${t} $`)));
  }

  // Simpler: rebuild optional segment cleanly
  const optionalSig = optional.map(p => {
    const t = paramType(p);
    if (t === 'mixed') return `mixed $${p.name} = null`;
    return `?${t} $${p.name} = null`;
  });

  const finalSig = [];
  for (const p of pathParams) finalSig.push(`${paramType(p)} $${p.name}`);
  for (const p of required) finalSig.push(`${paramType(p)} $${p.name}`);
  if (hasBody) finalSig.push(`${bodyType} $body`);
  finalSig.push(...optionalSig);

  // PHPDoc
  const docLines = [];
  if (op.summary) docLines.push('     * ' + op.summary);
  if (op.description && op.description !== op.summary) docLines.push('     * ' + op.description);
  if (docLines.length) docLines.push('     *');
  for (const p of pathParams) docLines.push(`     * @param ${paramType(p)} $${p.name}${p.description ? '  ' + p.description.replace(/\s+/g,' ') : ''}`);
  for (const p of required) docLines.push(`     * @param ${paramType(p)} $${p.name}${p.description ? '  ' + p.description.replace(/\s+/g,' ') : ''}`);
  if (hasBody) docLines.push(`     * @param ${bodyDoc} $body  Body JSON (${opData.bodyRef})`);
  for (const p of optional) docLines.push(`     * @param ${paramType(p)}|null $${p.name}${p.description ? '  ' + p.description.replace(/\s+/g,' ') : ''}`);
  docLines.push('     *');
  docLines.push('     * @return array<string,mixed>|list<mixed>');

  // Path substitution
  let pathExpr;
  if (pathParams.length > 0) {
    // Build with str_replace
    pathExpr = `'${escapePhp(urlPath)}'`;
    for (const p of pathParams) {
      pathExpr = `str_replace('{${p.name}}', (string) $${p.name}, ${pathExpr})`;
    }
  } else {
    pathExpr = `'${escapePhp(urlPath)}'`;
  }

  // Query array build
  let queryBuildLines = '';
  if (allParams.length > 0) {
    const lines = allParams.map(p => `            '${escapePhp(p.name)}' => $${p.name},`).join('\n');
    queryBuildLines = `        $query = $this->filterParams([\n${lines}\n        ]);\n`;
  } else {
    queryBuildLines = `        $query = [];\n`;
  }

  // Required validation
  let requireBlock = '';
  const requiredKeys = [
    ...pathParams.map(p => p.name),
    ...required.map(p => p.name),
  ];
  // We don't need to validate path/required params since they are typed scalars; null/empty checks add no value here.

  // Body argument
  let callExpr;
  if (httpMethod === 'GET' || httpMethod === 'DELETE') {
    callExpr = `        return $this->call('${httpMethod}', ${pathExpr}, $query);`;
  } else {
    if (hasBody) {
      callExpr = `        return $this->call('${httpMethod}', ${pathExpr}, $query, $body);`;
    } else {
      callExpr = `        return $this->call('${httpMethod}', ${pathExpr}, $query);`;
    }
  }

  const doc = '    /**\n' + docLines.join('\n') + '\n     */';
  // (docLines already include 5-space indent)
  const fn = `    public function ${methodName}(${finalSig.join(', ')}): array\n    {\n${queryBuildLines}${callExpr}\n    }`;
  return `${doc}\n${fn}`;
}

function generateService(tag, endpoints) {
  const className = tag + 'Service';
  const used = new Set();
  const methods = [];
  const dtoImports = new Set();

  for (const ep of endpoints) {
    let name = deriveMethodName(ep.method, ep.path, tag);
    // de-duplicate (same final segment, different methods)
    let candidate = name;
    let i = 2;
    while (used.has(candidate)) {
      candidate = name + ep.method.charAt(0) + ep.method.slice(1).toLowerCase();
      if (used.has(candidate)) candidate = name + i++;
    }
    used.add(candidate);

    // Find original op data in spec
    const pathSpec = spec.paths[ep.path];
    const op = pathSpec[ep.method.toLowerCase()];
    methods.push(buildMethod(op, candidate, ep.path, ep.method, ep, dtoImports));
  }

  const summary = `Servicio ${tag}: ${endpoints.length} endpoint${endpoints.length === 1 ? '' : 's'}.`;

  // Deduplicar nombres cortos colisionados → usar FQCN inline en esos casos
  const shortNames = {};
  for (const fqcn of dtoImports) {
    const short = fqcn.split('\\').pop();
    shortNames[short] = (shortNames[short] || []);
    shortNames[short].push(fqcn);
  }
  const useStatements = [];
  for (const fqcn of [...dtoImports].sort()) {
    const short = fqcn.split('\\').pop();
    if (shortNames[short].length === 1) {
      useStatements.push(`use ${fqcn};`);
    }
    // Si hay colisión, no importamos; el FQCN se mantiene inline en el docblock.
  }

  // Para los métodos, si el DTO tiene nombre corto pero hay colisión, mantenemos FQCN inline.
  // Como simplificación, reemplazamos los short types por FQCN cuando haya colisión.
  let methodsBlock = methods.join('\n\n');
  for (const fqcn of dtoImports) {
    const short = fqcn.split('\\').pop();
    if (shortNames[short].length > 1) {
      // Reemplazar 'array|Short $body' por 'array|\Foo\Bar\Short $body'
      const re = new RegExp(`array\\|${short} \\$body`, 'g');
      methodsBlock = methodsBlock.replace(re, `array|\\${fqcn} $body`);
    }
  }

  const usesBlock = useStatements.length ? '\n' + useStatements.join('\n') + '\n' : '';

  return `<?php

declare(strict_types=1);

namespace Defontana\\Sdk\\Service;
${usesBlock}
/**
 * ${summary}
 *
 * Generado automáticamente desde el OpenAPI spec de Defontana.
 */
final class ${className} extends AbstractService
{
${methodsBlock}
}
`;
}

const outDir = path.join(__dirname, '..', 'src', 'Service');
if (!fs.existsSync(outDir)) fs.mkdirSync(outDir, { recursive: true });

const generated = [];
for (const [tag, eps] of Object.entries(endpointsByTag)) {
  if (SKIP_TAGS.has(tag)) continue;
  const file = path.join(outDir, `${tag}Service.php`);
  const code = generateService(tag, eps);
  fs.writeFileSync(file, code);
  generated.push(`${tag}Service.php (${eps.length} methods)`);
}

console.log('Generated services:');
for (const g of generated) console.log(' - ' + g);
