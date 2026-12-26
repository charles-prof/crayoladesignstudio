/**
 * Exports canonical portfolio data from the React app into framework-agnostic JSON
 * for v4a (cds.charnithi.com Laravel) and v4b (Alpine.js public portfolio cutover).
 *
 * Usage: node scripts/export_marketing_json.mjs
 */
import fs from 'node:fs/promises';
import path from 'node:path';
import { fileURLToPath, pathToFileURL } from 'node:url';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const repoRoot = path.resolve(__dirname, '..');
const outDir = path.join(repoRoot, 'marketing', 'data');

async function main() {
  await fs.mkdir(outDir, { recursive: true });

  const projectsModuleUrl = pathToFileURL(
    path.join(repoRoot, 'frontend-react', 'src', 'data', 'projects.js')
  ).href;
  const projectsMod = await import(projectsModuleUrl);
  const projects = projectsMod.projects;

  if (!Array.isArray(projects) || projects.length === 0) {
    throw new Error('Expected non-empty projects array from frontend-react/src/data/projects.js');
  }

  // Validate required fields for Alpine + Laravel consumers
  for (const project of projects) {
    for (const key of ['id', 'title', 'category']) {
      if (!project[key]) {
        throw new Error(`Project missing required field "${key}": ${JSON.stringify(project).slice(0, 120)}`);
      }
    }
  }

  const projectsOut = {
    schemaVersion: '1.0.0',
    exportedAt: new Date().toISOString(),
    source: 'frontend-react/src/data/projects.js',
    count: projects.length,
    categories: [...new Set(projects.map((p) => p.category))].sort(),
    projects,
  };

  await fs.writeFile(
    path.join(outDir, 'projects.json'),
    JSON.stringify(projectsOut, null, 2) + '\n',
    'utf8'
  );

  // Copy site_content.json verbatim
  const siteContentSrc = path.join(repoRoot, 'frontend-react', 'src', 'data', 'site_content.json');
  const siteContentRaw = await fs.readFile(siteContentSrc, 'utf8');
  JSON.parse(siteContentRaw); // validate JSON
  await fs.writeFile(path.join(outDir, 'site_content.json'), siteContentRaw, 'utf8');

  // Copy team-roster.json if present
  const teamSrc = path.join(repoRoot, 'team-roster.json');
  let teamCount = 0;
  try {
    const teamRaw = await fs.readFile(teamSrc, 'utf8');
    const parsed = JSON.parse(teamRaw);
    teamCount = Array.isArray(parsed) ? parsed.length : Object.keys(parsed).length;
    await fs.writeFile(path.join(outDir, 'team_roster.json'), teamRaw, 'utf8');
  } catch (err) {
    if (err.code !== 'ENOENT') throw err;
  }

  console.log(
    `Exported ${projects.length} projects (${projectsOut.categories.join(', ')}), ` +
      `site_content.json, and team_roster.json (${teamCount} entries) -> marketing/data/`
  );
}

main().catch((err) => {
  console.error(err);
  process.exit(1);
});
