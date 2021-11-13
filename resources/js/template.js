/**
 * @rquires bootstrap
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
`;


export default template;