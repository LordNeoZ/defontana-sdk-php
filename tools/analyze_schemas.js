// Analiza qué schemas necesitamos generar como DTOs
// Estrategia: partir de los requestBody y resolver transitivamente todas las referencias

const fs = require('fs');
const path = require('path');

const spec = JSON.parse(fs.readFileSync(path.join(__dirname, 'swagger.json'), 'utf8'));
const allSchemas = spec.components?.schemas || {};

// 1. Schemas usados directamente en requestBody
const rootSchemas = new Set();
for (const [p, methods] of Object.entries(spec.paths)) {
  for (const [m, op] of Object.entries(methods)) {
    if (!op.requestBody?.content) continue;
    for (const ct of Object.values(op.requestBody.content)) {
      const ref = ct.schema?.$ref;
      if (ref) rootSchemas.add(ref.split('/').pop());
    }
  }
}

console.log(`Schemas referenciados en requestBody: ${rootSchemas.size}`);

// 2. Resolver transitivamente
const visited = new Set();
function walk(schemaName) {
  if (visited.has(schemaName)) return;
  visited.add(schemaName);
  const s = allSchemas[schemaName];
  if (!s) {
    console.log(`  MISSING: ${schemaName}`);
    return;
  }
  // properties
  if (s.properties) {
    for (const prop of Object.values(s.properties)) {
      collectRefs(prop);
    }
  }
  // additionalProperties, items, oneOf, allOf, anyOf
  if (s.items) collectRefs(s.items);
  if (s.additionalProperties && typeof s.additionalProperties === 'object') collectRefs(s.additionalProperties);
  for (const k of ['oneOf','allOf','anyOf']) {
    if (Array.isArray(s[k])) for (const sub of s[k]) collectRefs(sub);
  }
}
function collectRefs(node) {
  if (!node || typeof node !== 'object') return;
  if (node.$ref) {
    const n = node.$ref.split('/').pop();
    walk(n);
  }
  if (node.items) collectRefs(node.items);
  if (node.properties) for (const p of Object.values(node.properties)) collectRefs(p);
  for (const k of ['oneOf','allOf','anyOf']) {
    if (Array.isArray(node[k])) for (const sub of node[k]) collectRefs(sub);
  }
}

for (const r of rootSchemas) walk(r);

console.log(`Total schemas alcanzables (incluyendo transitivos): ${visited.size}`);

// 3. Agrupar por dominio (penúltimo segmento del nombre FQN, e.g. "Sale" en "Api.Defontana.Models.Sale.SaleInputData")
const byDomain = {};
for (const name of visited) {
  const parts = name.split('.');
  // strip "+" nested marker for domain extraction
  const baseLast = parts[parts.length - 1].split('+')[0];
  let domain;
  if (parts.length >= 2) {
    domain = parts[parts.length - 2];
  } else {
    domain = 'Misc';
  }
  byDomain[domain] = byDomain[domain] || [];
  byDomain[domain].push(name);
}

console.log('\nPor dominio:');
for (const [d, list] of Object.entries(byDomain).sort()) {
  console.log(`  ${d}: ${list.length}`);
}

// 4. Inspeccionar enums (string con enum:[...])
const enums = [];
for (const name of visited) {
  const s = allSchemas[name];
  if (s?.enum && s.type === 'string') enums.push({ name, values: s.enum });
  if (s?.enum && s.type === 'integer') enums.push({ name, values: s.enum, type: 'int' });
}
console.log(`\nEnums: ${enums.length}`);
for (const e of enums.slice(0, 10)) console.log(`  ${e.name}: ${JSON.stringify(e.values)}`);
if (enums.length > 10) console.log(`  ... y ${enums.length-10} más`);

// 5. Inspeccionar tipos con "+" (nested C# types)
const nested = [...visited].filter(n => n.includes('+'));
console.log(`\nNested types (con +): ${nested.length}`);
nested.slice(0, 10).forEach(n => console.log(`  ${n}`));

fs.writeFileSync(path.join(__dirname, 'schemas_to_generate.json'), JSON.stringify({
  total: visited.size,
  rootSchemas: [...rootSchemas].sort(),
  allSchemas: [...visited].sort(),
  byDomain,
  enums,
  nested,
}, null, 2));
console.log('\ntools/schemas_to_generate.json written');
