<fieldset>
    <div class="form-group row">
        <label class="col sm-3 col-form-label">Name</label>
        <div class="col-sm-9">
            <input type="text" name="name" class="form-control" />
        </div>
    </div>

    <div class="form-group row">
        <label class="col sm-3 col-form-label">Amount {{ $currency_symbol }}</label>
        <div class="col-sm-9">
            <input type="number" name="amount" class="form-control" />
        </div>
    </div>

    <div class="form-group row">
        <label class="col sm-3 col-form-label">Transaction Date</label>
        <div class="col-sm-9">
            <input type="datetime-local" name="transaction-date" class="form-control" />
        </div>
    </div>

    <div class="form-group row">
        <label class="col sm-3 col-form-label">Type</label>
        <div class="col-sm-9">
            <select class="form-control" name="type">
                <option selected value="withdrawal">Withdrawal</option>
                <option value="deposit">Deposit</option>
            </select>
        </div>
    </div>
</fieldset>