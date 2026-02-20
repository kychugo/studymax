<div class="col-md-6 mb-3">
    <div class="card h-100 border-info">
        <div class="card-body">
            <h5 class="card-title">Balance Sheet Balancer</h5>
            <p class="card-text">Input a list of accounts and the AI will help you organize them into a Balance Sheet.</p>
            <textarea id="bafs-balance" class="form-control mb-2" rows="3" placeholder="Cash 1000, Inventory 500, Loan 200..."></textarea>
            <button class="btn btn-info" onclick="runSpecial('bafs_balance', 'bafs-balance', 'BAFS')">Balance it</button>
            <div id="bafs_balance-result" class="mt-3"></div>
        </div>
    </div>
</div>
<div class="col-md-6 mb-3">
    <div class="card h-100 border-primary">
        <div class="card-body">
            <h5 class="card-title">Business Strategy AI</h5>
            <p class="card-text">Propose a business strategy and the AI will evaluate it based on DSE criteria.</p>
            <textarea id="bafs-strategy" class="form-control mb-2" rows="3" placeholder="Strategy for a new coffee shop..."></textarea>
            <button class="btn btn-primary" onclick="runSpecial('bafs_strategy', 'bafs-strategy', 'BAFS')">Evaluate</button>
            <div id="bafs_strategy-result" class="mt-3"></div>
        </div>
    </div>
</div>
