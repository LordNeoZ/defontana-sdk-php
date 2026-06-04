// Quick swagger summarizer — agrupa endpoints por tag
const fs = require('fs');
const nodePath = require('path');
const spec = JSON.parse(fs.readFileSync(nodePath.join(__dirname, 'swagger.json'), 'utf8'));

const byTag = {};
let totalEndpoints = 0;

for (const [path, methods] of Object.entries(spec.paths)) {
  for (const [method, op] of Object.entries(methods)) {
    if (!['get','post','put','delete','patch'].includes(method)) continue;
    totalEndpoints++;
    const tag = (op.tags && op.tags[0]) || 'Default';
    byTag[tag] = byTag[tag] || [];

    // Detect request body schema
    let bodyRef = null;
    if (op.requestBody && op.requestBody.content) {
      const ct = op.requestBody.content['application/json'] || op.requestBody.content['text/json'] || Object.values(op.requestBody.content)[0];
      if (ct && ct.schema && ct.schema.$ref) {
        bodyRef = ct.schema.$ref.split('/').pop();
      } else if (ct && ct.schema && ct.schema.type) {
        bodyRef = ct.schema.type;
      }
    }

    // Detect response schema (200)
    let respRef = null;
    if (op.responses && op.responses['200'] && op.responses['200'].content) {
      const ct = op.responses['200'].content['application/json'] || op.responses['200'].content['text/json'] || Object.values(op.responses['200'].content)[0];
      if (ct && ct.schema && ct.schema.$ref) {
        respRef = ct.schema.$ref.split('/').pop();
      }
    }

    const params = (op.parameters || []).map(p => `${p.name}(${p.in}${p.required?'*':''})`);

    byTag[tag].push({
      method: method.toUpperCase(),
      path,
      summary: op.summary || '',
      params,
      bodyRef,
      respRef,
      operationId: op.operationId || null,
    });
  }
}

console.log(`Total endpoints: ${totalEndpoints}`);
console.log(`Total tags: ${Object.keys(byTag).length}`);
console.log('');

for (const [tag, eps] of Object.entries(byTag)) {
  console.log(`\n=== ${tag} (${eps.length}) ===`);
  for (const e of eps) {
    console.log(`  ${e.method.padEnd(6)} ${e.path}`);
    if (e.summary) console.log(`         ${e.summary}`);
    if (e.params.length) console.log(`         params: ${e.params.join(', ')}`);
    if (e.bodyRef) console.log(`         body:   ${e.bodyRef}`);
    if (e.respRef) console.log(`         resp:   ${e.respRef}`);
  }
}

// Also dump for SDK generator
fs.writeFileSync(nodePath.join(__dirname, 'endpoints.json'), JSON.stringify(byTag, null, 2));
console.log('\ntools/endpoints.json written');
