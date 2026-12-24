<div class="page-content">
    <div class="container-fluid">
        <div class="row mb-3 align-items-center">
            <div class="col-md-5">
                <h4 class="mb-0">Agent Management</h4>
                <small class="text-muted">Manage Matka Agents, Commission Settlements, Wallets &amp; Permissions.</small>
            </div>
            <div class="col-md-7 text-md-right mt-2 mt-md-0">
                <a href="<?php echo base_url() . admin . '/agent-export-csv'; ?>" class="btn btn-success mr-1 mb-1">
                    <i class="bx bx-download"></i> Export CSV
                </a>
                <a href="<?php echo base_url('agent'); ?>" target="_blank" class="btn btn-outline-primary mr-1 mb-1">
                    <i class="bx bx-link-external"></i> Agent Panel Login
                </a>
                <button type="button" class="btn btn-primary mb-1" data-toggle="modal" data-target="#createAgentModal">
                    <i class="bx bx-user-plus"></i> + Create New Agent
                </button>
            </div>
        </div>

        <!-- Summary KPI Cards -->
        <div class="row">
            <div class="col-md-4 col-lg-2">
                <div class="card"><div class="card-body">
                    <p class="text-muted mb-1 small">Total Agents</p>
                    <h4 class="mb-0"><?php echo (int)$total_agents; ?> <small class="text-success">(<?php echo (int)$active_agents; ?> active)</small></h4>
                </div></div>
            </div>
            <div class="col-md-4 col-lg-2">
                <div class="card"><div class="card-body">
                    <p class="text-muted mb-1 small">Agent Players</p>
                    <h4 class="mb-0"><?php echo (int)$total_agent_players; ?></h4>
                </div></div>
            </div>
            <div class="col-md-4 col-lg-3">
                <div class="card"><div class="card-body">
                    <p class="text-muted mb-1 small">Total Agent Wallets</p>
                    <h4 class="mb-0">₹ <?php echo number_format((float)$total_wallet, 2); ?></h4>
                </div></div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card"><div class="card-body">
                    <p class="text-muted mb-1 small">Total Agent Bid Volume</p>
                    <h4 class="mb-0 text-primary">₹ <?php echo number_format((float)$total_bid_volume, 2); ?></h4>
                </div></div>
            </div>
            <div class="col-md-6 col-lg-2">
                <div class="card"><div class="card-body">
                    <p class="text-muted mb-1 small">Est. Commission</p>
                    <h4 class="mb-0 text-success">₹ <?php echo number_format((float)$total_comm, 2); ?></h4>
                </div></div>
            </div>
        </div>

        <!-- Agents Table -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center flex-wrap mb-3" style="gap:10px;">
                            <h5 class="card-title mb-0">Agents Directory</h5>
                            <div class="d-flex align-items-center" style="gap:8px;">
                                <input type="text" id="agentSearch" class="form-control form-control-sm" style="width:220px;" placeholder="Search name, username, code...">
                                <select id="agentStatusFilter" class="form-control form-control-sm" style="width:130px;">
                                    <option value="">All Status</option>
                                    <option value="Active">Active</option>
                                    <option value="Inactive">Inactive</option>
                                </select>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped" id="agentsTable">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Agent / Ref Code</th>
                                        <th>Username &amp; Phone</th>
                                        <th>Comm %</th>
                                        <th>Wallet</th>
                                        <th>Players</th>
                                        <th>Bid Volume / Comm.</th>
                                        <th>Permissions</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($agents)) { $i = 1; foreach ($agents as $ag) { ?>
                                    <tr data-status="<?php echo $ag->status ? 'Active' : 'Inactive'; ?>">
                                        <td><?php echo $i++; ?></td>
                                        <td>
                                            <strong><?php echo htmlspecialchars($ag->full_name); ?></strong><br>
                                            <span class="badge badge-warning"><?php echo htmlspecialchars($ag->referral_code ?: ('KRS' . (1000 + $ag->agent_id))); ?></span>
                                        </td>
                                        <td>
                                            <code><?php echo htmlspecialchars($ag->username); ?></code><br>
                                            <small class="text-muted"><?php echo htmlspecialchars($ag->phone ?: 'N/A'); ?></small>
                                        </td>
                                        <td><strong><?php echo number_format((float)$ag->commission_percent, 1); ?>%</strong></td>
                                        <td><strong>₹ <?php echo number_format((float)$ag->wallet_balance, 2); ?></strong></td>
                                        <td><span class="badge badge-primary p-1"><?php echo (int)$ag->player_count; ?></span></td>
                                        <td>
                                            <div>₹ <?php echo number_format((float)$ag->bid_volume, 0); ?></div>
                                            <small class="text-success font-weight-bold">Comm: ₹ <?php echo number_format((float)$ag->est_commission, 2); ?></small>
                                        </td>
                                        <td>
                                            <?php if ($ag->can_manage_users) echo '<span class="badge badge-primary mr-1">Users</span>'; ?>
                                            <?php if ($ag->can_add_fund) echo '<span class="badge badge-success mr-1">Wallet</span>'; ?>
                                            <?php if ($ag->can_view_bids) echo '<span class="badge badge-info mr-1">Bids</span>'; ?>
                                            <?php if ($ag->can_view_results) echo '<span class="badge badge-warning">Results</span>'; ?>
                                        </td>
                                        <td>
                                            <button class="btn btn-sm <?php echo $ag->status ? 'btn-success' : 'btn-danger'; ?>"
                                                onclick="toggleAgentStatus(<?php echo (int)$ag->agent_id; ?>)">
                                                <?php echo $ag->status ? 'Active' : 'Inactive'; ?>
                                            </button>
                                        </td>
                                        <td>
                                            <a href="<?php echo base_url() . admin . '/agent-detail/' . (int)$ag->agent_id; ?>" class="btn btn-sm btn-dark mb-1">Details</a>
                                            <button class="btn btn-sm btn-info mb-1"
                                                onclick="openWalletModal(<?php echo (int)$ag->agent_id; ?>, '<?php echo htmlspecialchars($ag->full_name, ENT_QUOTES); ?>', <?php echo (float)$ag->wallet_balance; ?>)">
                                                Wallet
                                            </button>
                                            <button class="btn btn-sm btn-primary mb-1"
                                                onclick='openEditModal(<?php echo json_encode($ag); ?>)'>
                                                Edit
                                            </button>
                                            <button class="btn btn-sm btn-danger mb-1"
                                                onclick="deleteAgent(<?php echo (int)$ag->agent_id; ?>)">
                                                Delete
                                            </button>
                                        </td>
                                    </tr>
                                    <?php } } else { ?>
                                    <tr>
                                        <td colspan="10" class="text-center text-muted py-4">No agents created yet. Click <strong>+ Create New Agent</strong> to add one.</td>
                                    </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Create Agent Modal -->
<div class="modal fade" id="createAgentModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Create New Matka Agent</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form id="createAgentForm">
                <div class="modal-body">
                    <div id="createAgentMsg"></div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Full Name *</label>
                            <input type="text" name="full_name" class="form-control" required placeholder="e.g. Rahul Agent">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Login Username *</label>
                            <input type="text" name="username" class="form-control" required placeholder="e.g. agent1">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Phone Number *</label>
                            <input type="text" name="phone" class="form-control" required placeholder="10-digit phone (used for password reset)">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" placeholder="agent@krishnamatka.shop">
                        </div>
                        <div class="col-md-3 form-group">
                            <label>Password *</label>
                            <input type="text" name="password" class="form-control" required placeholder="e.g. agent@123">
                        </div>
                        <div class="col-md-3 form-group">
                            <label>Commission (%)</label>
                            <input type="number" step="0.5" min="0" max="100" name="commission_percent" class="form-control" value="5">
                        </div>
                        <div class="col-md-3 form-group">
                            <label>Opening Wallet (₹)</label>
                            <input type="number" step="1" min="0" name="wallet_balance" class="form-control" value="10000">
                        </div>
                        <div class="col-md-3 form-group">
                            <label>Credit Limit (₹)</label>
                            <input type="number" step="1" min="0" name="credit_limit" class="form-control" value="50000">
                        </div>
                    </div>
                    <hr>
                    <label class="font-weight-bold d-block mb-2">Agent Panel Permissions (Admin Control):</label>
                    <div class="row">
                        <div class="col-md-3">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="c_users" name="can_manage_users" value="1" checked>
                                <label class="custom-control-label" for="c_users">Manage Players</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="c_fund" name="can_add_fund" value="1" checked>
                                <label class="custom-control-label" for="c_fund">Wallet Transfer</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="c_bids" name="can_view_bids" value="1" checked>
                                <label class="custom-control-label" for="c_bids">Bids &amp; Reports</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="c_res" name="can_view_results" value="1" checked>
                                <label class="custom-control-label" for="c_res">Markets &amp; Results</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Create Agent</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Agent Modal -->
<div class="modal fade" id="editAgentModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Agent, Reset Password &amp; Permissions</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form id="editAgentForm">
                <input type="hidden" name="agent_id" id="e_agent_id">
                <div class="modal-body">
                    <div id="editAgentMsg"></div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Full Name</label>
                            <input type="text" name="full_name" id="e_full_name" class="form-control" required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Phone</label>
                            <input type="text" name="phone" id="e_phone" class="form-control">
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Email</label>
                            <input type="email" name="email" id="e_email" class="form-control">
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Commission (%)</label>
                            <input type="number" step="0.5" min="0" max="100" name="commission_percent" id="e_commission" class="form-control">
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Credit Limit (₹)</label>
                            <input type="number" step="1" min="0" name="credit_limit" id="e_credit_limit" class="form-control">
                        </div>
                        <div class="col-md-12 form-group">
                            <label>Reset Agent Password (leave blank to keep current password)</label>
                            <input type="text" name="password" id="e_password" class="form-control" placeholder="Type new password to reset">
                        </div>
                    </div>
                    <hr>
                    <label class="font-weight-bold d-block mb-2">Permissions:</label>
                    <div class="row">
                        <div class="col-md-3">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="e_users" name="can_manage_users" value="1">
                                <label class="custom-control-label" for="e_users">Manage Players</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="e_fund" name="can_add_fund" value="1">
                                <label class="custom-control-label" for="e_fund">Wallet Transfer</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="e_bids" name="can_view_bids" value="1">
                                <label class="custom-control-label" for="e_bids">Bids &amp; Reports</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="e_res" name="can_view_results" value="1">
                                <label class="custom-control-label" for="e_res">Markets &amp; Results</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Agent Wallet Modal -->
<div class="modal fade" id="agentWalletModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Manage Agent Wallet — <span id="w_agent_name"></span></h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form id="agentWalletForm">
                <input type="hidden" name="agent_id" id="w_agent_id">
                <div class="modal-body">
                    <div id="agentWalletMsg"></div>
                    <p>Current Balance: <strong id="w_current_bal">₹ 0</strong></p>
                    <div class="form-group">
                        <label>Action</label>
                        <select name="action" class="form-control">
                            <option value="credit">Add Points (Credit)</option>
                            <option value="debit">Deduct Points (Debit)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Amount (₹)</label>
                        <input type="number" step="1" min="1" name="amount" class="form-control" required placeholder="Enter points">
                    </div>
                    <div class="form-group">
                        <label>Note / Remark</label>
                        <input type="text" name="note" class="form-control" placeholder="e.g. Weekly top-up / Settlement">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Wallet</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    function filterAgents() {
        var q = ($('#agentSearch').val() || '').toLowerCase();
        var st = $('#agentStatusFilter').val();
        $('#agentsTable tbody tr').each(function () {
            var textOk = $(this).text().toLowerCase().indexOf(q) > -1;
            var statusOk = !st || $(this).attr('data-status') === st;
            $(this).toggle(textOk && statusOk);
        });
    }
    $('#agentSearch').on('keyup', filterAgents);
    $('#agentStatusFilter').on('change', filterAgents);

    $('#createAgentForm').on('submit', function (e) {
        e.preventDefault();
        $.post('<?php echo base_url() . admin . "/agent-create"; ?>', $(this).serialize(), function (res) {
            if (res.status === 'success') {
                $('#createAgentMsg').html('<div class="alert alert-success">' + res.msg + '</div>');
                setTimeout(function () { location.reload(); }, 700);
            } else {
                $('#createAgentMsg').html('<div class="alert alert-danger">' + res.msg + '</div>');
            }
        }, 'json');
    });

    $('#editAgentForm').on('submit', function (e) {
        e.preventDefault();
        $.post('<?php echo base_url() . admin . "/agent-update"; ?>', $(this).serialize(), function (res) {
            if (res.status === 'success') {
                $('#editAgentMsg').html('<div class="alert alert-success">' + res.msg + '</div>');
                setTimeout(function () { location.reload(); }, 700);
            } else {
                $('#editAgentMsg').html('<div class="alert alert-danger">' + res.msg + '</div>');
            }
        }, 'json');
    });

    $('#agentWalletForm').on('submit', function (e) {
        e.preventDefault();
        $.post('<?php echo base_url() . admin . "/agent-update-wallet"; ?>', $(this).serialize(), function (res) {
            if (res.status === 'success') {
                $('#agentWalletMsg').html('<div class="alert alert-success">' + res.msg + '</div>');
                setTimeout(function () { location.reload(); }, 700);
            } else {
                $('#agentWalletMsg').html('<div class="alert alert-danger">' + res.msg + '</div>');
            }
        }, 'json');
    });
});

function openEditModal(ag) {
    $('#e_agent_id').val(ag.agent_id);
    $('#e_full_name').val(ag.full_name);
    $('#e_phone').val(ag.phone);
    $('#e_email').val(ag.email);
    $('#e_commission').val(ag.commission_percent);
    $('#e_credit_limit').val(ag.credit_limit || 50000);
    $('#e_password').val('');
    $('#e_users').prop('checked', parseInt(ag.can_manage_users) === 1);
    $('#e_fund').prop('checked', parseInt(ag.can_add_fund) === 1);
    $('#e_bids').prop('checked', parseInt(ag.can_view_bids) === 1);
    $('#e_res').prop('checked', parseInt(ag.can_view_results) === 1);
    $('#editAgentModal').modal('show');
}

function openWalletModal(id, name, bal) {
    $('#w_agent_id').val(id);
    $('#w_agent_name').text(name);
    $('#w_current_bal').text('₹ ' + parseFloat(bal).toFixed(2));
    $('#agentWalletModal').modal('show');
}

function toggleAgentStatus(id) {
    $.post('<?php echo base_url() . admin . "/agent-toggle-status"; ?>', { agent_id: id }, function (res) {
        if (res.status === 'success') location.reload();
    }, 'json');
}

function deleteAgent(id) {
    if (!confirm('Are you sure you want to delete this agent? Assigned players will be unassigned.')) return;
    $.post('<?php echo base_url() . admin . "/agent-delete"; ?>', { agent_id: id }, function (res) {
        if (res.status === 'success') location.reload();
    }, 'json');
}
</script>
