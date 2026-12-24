<div class="page-content">
    <div class="container-fluid">
        <div class="row mb-3 align-items-center">
            <div class="col-md-7">
                <h4 class="mb-0"><?php echo htmlspecialchars($agent->full_name); ?>
                    <span class="badge badge-warning ml-2"><?php echo htmlspecialchars($agent->referral_code ?: ('KRS' . (1000 + $agent->agent_id))); ?></span>
                </h4>
                <small class="text-muted">Username: <code><?php echo htmlspecialchars($agent->username); ?></code> | Phone: <?php echo htmlspecialchars($agent->phone ?: 'N/A'); ?> | Email: <?php echo htmlspecialchars($agent->email ?: 'N/A'); ?></small>
            </div>
            <div class="col-md-5 text-md-right mt-2 mt-md-0">
                <a href="<?php echo base_url() . admin . '/agent-management'; ?>" class="btn btn-secondary">&larr; Back to Agents</a>
            </div>
        </div>

        <!-- KPIs -->
        <div class="row">
            <div class="col-md-3"><div class="card"><div class="card-body"><small class="text-muted">Agent Wallet</small><h3 class="mb-0">₹ <?php echo number_format((float)$agent->wallet_balance, 2); ?></h3></div></div></div>
            <div class="col-md-3"><div class="card"><div class="card-body"><small class="text-muted">Players / Total Bids</small><h3 class="mb-0"><?php echo count($players); ?> <small class="text-muted">(<?php echo (int)$total_bid_cnt; ?> bids)</small></h3></div></div></div>
            <div class="col-md-3"><div class="card"><div class="card-body"><small class="text-muted">Total Bid Volume</small><h3 class="mb-0 text-primary">₹ <?php echo number_format((float)$total_bid_pts, 2); ?></h3></div></div></div>
            <div class="col-md-3"><div class="card"><div class="card-body"><small class="text-muted">Est. Comm (<?php echo $agent->commission_percent; ?>%) / Paid</small><h4 class="mb-0 text-success">₹ <?php echo number_format((float)$est_comm, 2); ?> <small class="text-muted">/ ₹ <?php echo number_format((float)$paid_comm, 2); ?></small></h4></div></div></div>
        </div>

        <div class="row">
            <!-- Settle Commission -->
            <div class="col-lg-5 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title mb-3">Settle / Pay Agent Commission</h5>
                        <div id="settleMsg"></div>
                        <form id="settleForm">
                            <input type="hidden" name="agent_id" value="<?php echo (int)$agent->agent_id; ?>">
                            <div class="form-group">
                                <label>Settlement Amount (₹) *</label>
                                <input type="number" step="0.01" min="1" name="amount" class="form-control" value="<?php echo max(0, round($est_comm - $paid_comm, 2)); ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Settlement Note</label>
                                <input type="text" name="note" class="form-control" value="Commission Settlement by Admin">
                            </div>
                            <button type="submit" class="btn btn-success btn-block">Credit Commission to Agent Wallet</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Assign Existing Player -->
            <div class="col-lg-7 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title mb-3">Assign Existing Unassigned Player to This Agent</h5>
                        <div id="assignMsg"></div>
                        <form id="assignForm" class="row align-items-end">
                            <input type="hidden" name="agent_id" value="<?php echo (int)$agent->agent_id; ?>">
                            <div class="col-md-8 form-group mb-md-0">
                                <label>Select Unassigned Player</label>
                                <select name="user_id" class="form-control" required>
                                    <option value="">-- Choose Player --</option>
                                    <?php foreach ($unassigned_players as $u) { ?>
                                    <option value="<?php echo (int)$u->user_id; ?>">
                                        <?php echo htmlspecialchars($u->user_name . ' (' . $u->mobile . ') - Bal: ₹' . $u->wallet_balance); ?>
                                    </option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <button type="submit" class="btn btn-primary btn-block">Assign Player</button>
                            </div>
                        </form>
                        <hr>
                        <h6 class="font-weight-bold">Assigned Players (<?php echo count($players); ?>)</h6>
                        <div class="table-responsive" style="max-height:220px;">
                            <table class="table table-sm table-bordered mb-0">
                                <thead><tr><th>Name</th><th>Mobile</th><th>Wallet</th><th>Action</th></tr></thead>
                                <tbody>
                                    <?php if (!empty($players)) { foreach ($players as $p) { ?>
                                    <tr>
                                        <td><strong><?php echo htmlspecialchars($p->user_name); ?></strong></td>
                                        <td><?php echo htmlspecialchars($p->mobile); ?></td>
                                        <td>₹ <?php echo number_format((float)$p->wallet_balance, 2); ?></td>
                                        <td><button class="btn btn-xs btn-outline-danger" onclick="unassignPlayer(<?php echo (int)$p->user_id; ?>)">Unassign</button></td>
                                    </tr>
                                    <?php } } else { ?>
                                    <tr><td colspan="4" class="text-center text-muted">No players assigned yet.</td></tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Agent Ledger -->
        <div class="card">
            <div class="card-body">
                <h5 class="card-title mb-3">Agent Wallet &amp; Settlement Ledger</h5>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr><th>Date</th><th>Type</th><th>Amount</th><th>Before</th><th>After</th><th>Note</th><th>By</th></tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($ledger)) { foreach ($ledger as $l) { ?>
                            <tr>
                                <td><?php echo htmlspecialchars($l->insert_date); ?></td>
                                <td><span class="badge badge-info"><?php echo htmlspecialchars($l->tx_type); ?></span></td>
                                <td><strong>₹ <?php echo number_format((float)$l->amount, 2); ?></strong></td>
                                <td>₹ <?php echo number_format((float)$l->before_balance, 2); ?></td>
                                <td><strong>₹ <?php echo number_format((float)$l->after_balance, 2); ?></strong></td>
                                <td><?php echo htmlspecialchars($l->note); ?></td>
                                <td><?php echo htmlspecialchars($l->created_by); ?></td>
                            </tr>
                            <?php } } else { ?>
                            <tr><td colspan="7" class="text-center text-muted">No ledger entries yet.</td></tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    $('#settleForm').on('submit', function (e) {
        e.preventDefault();
        $.post('<?php echo base_url() . admin . "/agent-settle-commission"; ?>', $(this).serialize(), function (res) {
            $('#settleMsg').html('<div class="alert alert-' + (res.status === 'success' ? 'success' : 'danger') + '">' + res.msg + '</div>');
            if (res.status === 'success') setTimeout(function () { location.reload(); }, 700);
        }, 'json');
    });

    $('#assignForm').on('submit', function (e) {
        e.preventDefault();
        $.post('<?php echo base_url() . admin . "/agent-assign-player"; ?>', $(this).serialize(), function (res) {
            $('#assignMsg').html('<div class="alert alert-' + (res.status === 'success' ? 'success' : 'danger') + '">' + res.msg + '</div>');
            if (res.status === 'success') setTimeout(function () { location.reload(); }, 600);
        }, 'json');
    });
});

function unassignPlayer(uid) {
    if (!confirm('Unassign this player from the agent?')) return;
    $.post('<?php echo base_url() . admin . "/agent-assign-player"; ?>', { agent_id: 0, user_id: uid }, function (res) {
        if (res.status === 'success') location.reload();
    }, 'json');
}
</script>
