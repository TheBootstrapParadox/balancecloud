import Template from './templates/single-transaction';

class SingleTransaction extends HTMLElement {
  static get observedAttributes() {
    return [
      'name',
      'transaction-date',
      'amount',
      'type',
      'notes',
      'cleared'
    ];
  }
  constructor() {
    super();
    this.shadow = this.attachShadow({mode: 'open'});
  }

  render() {
    this.shadow.innerHTML = Template.innerHTML;
  }

  connectedCallback() {
    this.render();
  }

  get name() { return this.getAttribute('name').trim(); }
  set name(value) { this.setAttribute('name', value.trim()); }
  get transactionDate() { return Date(this.getAttribute('transaction-date')); }
  set transactionDate(value) { this.setAttribute('transaction-date', value.toISOString()); }
  get amount() { return Number(this.getAttribute('amount')); }
  set amount(value) { this.setAttribute('amount', value); }
  get type() { return this.getAttribute('type'); }
  set isWithdrawal(is) { this.setAttribute('type', is ? 'withdrawal' : 'deposit'); }
  set isDeposit(is) { this.setAttribute('type', is ? 'deposit' : 'withdrawal'); }
  get notes() { return this.getAttribute('notes'); }
  set notes(val) { return this.setAttribute('notes', val.trim()); }
  get cleared() { return Boolean(this.getAttribute('cleared')); }
  set cleared(is) { return this.setAttribute('cleared', is ? 'true' : 'false'); }


  attributeChangedCallback(name, oldVal, newVal) {
    if (oldVal !== newVal) {

    }
  }
}

window.customElements.define('single-transaction', SingleTransaction);