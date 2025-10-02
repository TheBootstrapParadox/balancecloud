<script setup>
import { ref, onMounted } from 'vue';
import Card from 'primevue/card';
import Badge from 'primevue/badge';
import Timeline from 'primevue/timeline';
import api from '@/admin/api.js';

const releases = ref([]);
const loading = ref(true);

const formatDate = (value) => {
  if (!value) return '';
  const date = new Date(value);
  return date.toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'long',
    day: 'numeric'
  });
};

const getTypeSeverity = (type) => {
  switch (type?.toLowerCase()) {
    case 'major': return 'danger';
    case 'minor': return 'warning';
    case 'patch': return 'success';
    case 'hotfix': return 'info';
    default: return 'secondary';
  }
};

const loadReleases = async () => {
  try {
    loading.value = true;
    // This would typically come from an API
    // For now, we'll use mock data
    const mockData = [
      {
        id: 1,
        version: 'v2.1.0',
        title: 'PrimeVue Migration Complete',
        type: 'major',
        date: '2025-08-16',
        description: 'Successfully migrated from Element Plus to PrimeVue with enhanced UI/UX.',
        features: [
          'Complete Element Plus to PrimeVue migration',
          'Modern DataTable components with pagination and sorting',
          'Enhanced Toast notification system',
          'Improved responsive design',
          'Vue 3 Composition API adoption'
        ],
        bugfixes: [
          'Fixed loading state issues',
          'Improved error handling',
          'Better mobile responsiveness'
        ]
      },
      {
        id: 2,
        version: 'v2.0.5',
        title: 'Security Updates',
        type: 'patch',
        date: '2025-08-10',
        description: 'Security improvements and bug fixes.',
        features: [],
        bugfixes: [
          'Updated dependencies',
          'Fixed authentication edge cases',
          'Improved API error handling'
        ]
      },
      {
        id: 3,
        version: 'v2.0.0',
        title: 'Major Platform Update',
        type: 'major',
        date: '2025-07-15',
        description: 'Major platform overhaul with new features and improvements.',
        features: [
          'New admin dashboard',
          'Enhanced user management',
          'Improved transaction handling',
          'Better reporting capabilities'
        ],
        bugfixes: [
          'Performance optimizations',
          'UI consistency improvements',
          'Database query optimizations'
        ]
      }
    ];

    releases.value = mockData;
  } catch (error) {
    console.error('Error loading releases:', error);
  } finally {
    loading.value = false;
  }
};

onMounted(() => {
  loadReleases();
});
</script>

<template>
  <article class="whats-new p-4">
    <div class="mb-6">
      <h1 class="text-3xl font-bold mb-2">What's New</h1>
      <p class="text-gray-600">Latest updates and improvements to BalanceCloud</p>
    </div>

    <div v-if="!loading" class="space-y-6">
      <Card
        v-for="release in releases"
        :key="release.id"
        class="release-card"
      >
        <template #header>
          <div class="p-4 border-b">
            <div class="flex justify-between items-start">
              <div>
                <h2 class="text-xl font-bold">{{ release.title }}</h2>
                <p class="text-gray-600 mt-1">{{ release.description }}</p>
              </div>
              <div class="flex gap-2 items-center">
                <Badge :value="release.version" severity="info" />
                <Badge :value="release.type" :severity="getTypeSeverity(release.type)" />
              </div>
            </div>
            <div class="mt-3">
              <span class="text-sm text-gray-500">Released on {{ formatDate(release.date) }}</span>
            </div>
          </div>
        </template>
        <template #content>
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- New Features -->
            <div v-if="release.features && release.features.length > 0">
              <h3 class="text-lg font-semibold mb-3 text-green-600">
                <i class="pi pi-plus-circle mr-2"></i>
                New Features
              </h3>
              <ul class="space-y-2">
                <li
                  v-for="(feature, index) in release.features"
                  :key="index"
                  class="flex items-start"
                >
                  <i class="pi pi-check text-green-500 mt-1 mr-2 text-sm"></i>
                  <span>{{ feature }}</span>
                </li>
              </ul>
            </div>

            <!-- Bug Fixes -->
            <div v-if="release.bugfixes && release.bugfixes.length > 0">
              <h3 class="text-lg font-semibold mb-3 text-blue-600">
                <i class="pi pi-wrench mr-2"></i>
                Bug Fixes & Improvements
              </h3>
              <ul class="space-y-2">
                <li
                  v-for="(fix, index) in release.bugfixes"
                  :key="index"
                  class="flex items-start"
                >
                  <i class="pi pi-check text-blue-500 mt-1 mr-2 text-sm"></i>
                  <span>{{ fix }}</span>
                </li>
              </ul>
            </div>
          </div>

          <!-- Breaking Changes (if any) -->
          <div v-if="release.breakingChanges" class="mt-6">
            <div class="bg-red-50 border border-red-200 rounded-lg p-4">
              <h3 class="text-lg font-semibold mb-3 text-red-700">
                <i class="pi pi-exclamation-triangle mr-2"></i>
                Breaking Changes
              </h3>
              <ul class="space-y-2">
                <li
                  v-for="(change, index) in release.breakingChanges"
                  :key="index"
                  class="flex items-start"
                >
                  <i class="pi pi-times text-red-500 mt-1 mr-2 text-sm"></i>
                  <span>{{ change }}</span>
                </li>
              </ul>
            </div>
          </div>
        </template>
      </Card>

      <!-- Coming Soon Section -->
      <Card class="border-dashed border-2 border-gray-300">
        <template #content>
          <div class="text-center py-8">
            <i class="pi pi-clock text-4xl text-gray-400 mb-4"></i>
            <h3 class="text-xl font-semibold mb-2">Coming Soon</h3>
            <p class="text-gray-600">
              We're always working on new features and improvements.
              Stay tuned for upcoming releases!
            </p>
          </div>
        </template>
      </Card>
    </div>

    <!-- Loading State -->
    <div v-else class="flex justify-center items-center py-12">
      <i class="pi pi-spin pi-spinner text-3xl text-gray-400"></i>
    </div>
  </article>
</template>

<style scoped>
.release-card {
  transition: transform 0.2s ease-in-out;
}

.release-card:hover {
  transform: translateY(-2px);
}
</style>
