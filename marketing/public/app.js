/* Crayola Design Studio — v4b Alpine.js Controller
 * Loads canonical JSON exported by scripts/export_marketing_json.mjs
 */
function cdsPortfolio() {
  return {
    projects: [],
    categories: [],
    content: null,
    activeCategory: 'all',
    selected: null,
    error: '',

    async init() {
      try {
        const [projectsRes, contentRes] = await Promise.all([
          fetch('../data/projects.json'),
          fetch('../data/site_content.json'),
        ]);

        if (!projectsRes.ok || !contentRes.ok) {
          throw new Error('Could not load canonical JSON data from ../data/.');
        }

        const projectPayload = await projectsRes.json();
        this.projects = projectPayload.projects || [];
        this.categories = projectPayload.categories || [];
        this.content = await contentRes.json();
      } catch (err) {
        this.error = `Preview data load failed: ${err.message}. Serve from repo root or marketing/.`;
      }
    },

    get filteredProjects() {
      if (this.activeCategory === 'all') return this.projects;
      return this.projects.filter((project) => project.category === this.activeCategory);
    },

    formatCategory(slug) {
      const labels = {
        interior: 'Interior',
        exterior: 'Exterior',
        '3d-viz': '3D Visualizations',
      };
      return labels[slug] || slug;
    },
  };
}
