import Chart from 'chart.js';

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

export default BalanceChart;
