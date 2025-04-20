<script setup>
import { ref, computed, onMounted } from 'vue';
import Chart from 'chart.js';

import { hex } from '@/admin/common/functions.js';

class BalanceChart {
  constructor(element, type, data, options) {
    this.element = element;
    this.ctx = element.getContext('2d');
    this.type = type;
    if (data && options) {
      this.renderChart(data, options);
    }
  }

  renderChart(data, options) {
    this.chart = new Chart(this.ctx, {
      type: this.type,
      data,
      options
    });
  }
}

defineProps({
  id: {
    type: String,
    default: null
  },
  title: {
    type: String,
    default: null
  },
  type: {
    type: String,
    required: true,
    validator(chartType) {
      return ['line', 'bar', 'pie'].includes(chartType);
    }
  },
  width: {
    type: String,
    default: '100%'
  },
  height: {
    type: String,
    default: '100%'
  },
  backgroundColor: {
    type: String,
    default: null
  },
  data: {
    type: Object,
    default: () => ({
      labels: [],
      dataSets: []
    })
  }
});

const chartName = ref(id ?? hex());
const chart = ref(null);

const chartData = computed(() => ({
  labels: data.labels,
  datasets: data.datasets
}));

const chartOptions = computed(() => {
  return {
    // title: {
    //   text: title ?? '',
    //   fontFamily: '"Crete Round", "sans-serif"',
    //   display: !!title,
    //   position: 'top'
    // }
  };
});

const style = computed(() => {
  const styles = [
    ['width', width],
    ['height', height],
    ['background-color', backgroundColor ?? '#ffffff']
  ];
  return styles
    .map(([cssName, value]) => `${cssName}: ${value};`)
    .join(' ');
});

const init = () => {
  setTimeout(() => {
    chart.value = new BalanceChart(
      document.getElementById(chartName.value),
      type,
      chartData.value,
      chartOptions.value
    );
  }, 120);
};

onMounted(() => {
  init();
});
import Chart from 'chart.js';
import { hex } from '@/admin/common/functions.js';

class BalanceChart {
  constructor(element, type, data, options) {
    this.element = element;
    this.ctx = element.getContext('2d');
    this.type = type;
    if (data && options) {
      this.renderChart(data, options);
    }
  }

  renderChart(data, options) {
    this.chart = new Chart(this.ctx, {
      type: this.type,
      data,
      options
    });
  }
}

export default {
  props: {
    id: {
      type: String,
      default: null
    },
    title: {
      type: String,
      default: null
    },
    type: {
      type: String,
      required: true,
      validator(chartType) {
        return ['line', 'bar', 'pie'].includes(chartType);
      }
    },
    width: {
      type: String,
      default: '100%'
    },
    height: {
      type: String,
      default: '100%'
    },
    backgroundColor: {
      type: String,
      default: null
    },
    data: {
      type: Object,
      default: () => ({
        labels: [],
        dataSets: []
      })
    }
  },
  data() {
    return {
      chartName: this.id ?? hex(),
      chart: null
    };
  },
  computed: {
    chartData() {
      return {
        labels: this.data.labels,
        datasets: this.data.datasets
      };
    },
    chartOptions() {
      return {
        // title: {
        //   text: this.title ?? '',
        //   fontFamily: '"Crete Round", "sans-serif"',
        //   display: !!this.title,
        //   position: 'top'
        // }
      };
    },

    style() {
      const styles = [
        ['width', this.width],
        ['height', this.height],
        ['background-color', this.backgroundColor ?? '#ffffff']
      ];
      return styles
        .map(([cssName, value]) => `${cssName}: ${value};`)
        .join(' ');
    }
  },
  mounted() {
    this.init();
  },
  methods: {
    init() {
      setTimeout(() => {
        this.chart = new BalanceChart(
          document.getElementById(this.chartName),
          this.type,
          this.chartData,
          this.chartOptions
        );
      }, 120);
    }
  }
};
</script>

<template>
  <h2 v-if="title" v-text="title" />
  <canvas :id="chartName" :style="style" />
</template>
