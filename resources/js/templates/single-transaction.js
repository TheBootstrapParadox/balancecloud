/**
 * @requires bootstrap
 */
const template = document.createElement('template');

template.innerHTML = `
<div class="form-group">
  <label>Name</label>
  <input type="text" name="name" class="form-control" />
</div>
<div class="form-group">
  <label>Amount</label>
  <input type="text" name="amount" class="form-control" />
</div>
<div class="form-group">
  <label>Date</label>
  <input type="datetime-local" name="transaction-date" class="form-control" />
</div>
<div class="form-group">
    <label>Type</label>
    <select class="form-control" name="type">
      <option value="withdrawal">Withdrawal</option>
      <option value="deposit">Deposit</option>
    </select>
  </div>
</div>`;


export default template;