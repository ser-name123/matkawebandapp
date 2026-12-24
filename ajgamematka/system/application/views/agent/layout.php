<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Krishna Agent Panel - <?php echo htmlspecialchars($page_title); ?></title>
    <link rel="shortcut icon" href="<?php echo base_url('adminassets/images/brand-logo-2.png?v=2'); ?>">
    <link href="<?php echo base_url('adminassets/css/bootstrap.min.css'); ?>" rel="stylesheet" />
    <link href="<?php echo base_url('adminassets/css/icons.min.css'); ?>" rel="stylesheet" />
    <style>
        body { background: #F0F5FA; color: #0F172A; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .agent-wrapper { display: flex; min-height: 100vh; }
        .agent-sidebar {
            width: 245px;
            background: linear-gradient(180deg, #081829 0%, #0F2942 100%);
            color: #CBD5E1;
            flex-shrink: 0;
            border-right: 1px solid rgba(212, 175, 55, 0.25);
        }
        .agent-brand {
            padding: 18px 16px;
            text-align: center;
            border-bottom: 1px solid rgba(212, 175, 55, 0.2);
        }
        .agent-brand img { height: 56px; width: 56px; object-fit: contain; }
        .agent-brand h6 { color: #F5C542; font-weight: 700; margin: 8px 0 2px; letter-spacing: 0.5px; }
        .agent-brand small { color: #94A3B8; }
        .agent-nav { list-style: none; padding: 14px 10px; margin: 0; }
        .agent-nav li a {
            display: flex; align-items: center; padding: 11px 14px;
            color: #CBD5E1; border-radius: 8px; margin-bottom: 5px;
            text-decoration: none; font-weight: 500;
        }
        .agent-nav li a i { color: #D4AF37; font-size: 18px; margin-right: 10px; }
        .agent-nav li a:hover, .agent-nav li a.active {
            background: rgba(13, 148, 136, 0.22);
            color: #F5C542;
        }
        .agent-main { flex: 1; display: flex; flex-direction: column; min-width: 0; }
        .agent-topbar {
            background: #ffffff;
            border-bottom: 2px solid #0F2942;
            padding: 12px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .wallet-badge {
            background: #0F2942;
            color: #F5C542;
            padding: 7px 14px;
            border-radius: 20px;
            font-weight: 700;
            font-size: 14px;
        }
        .agent-content { padding: 24px; }
        .stat-card {
            background: #ffffff;
            border-radius: 12px;
            padding: 18px 20px;
            border-top: 3px solid #0D9488;
            box-shadow: 0 4px 14px rgba(15, 41, 66, 0.06);
            margin-bottom: 18px;
        }
        .stat-card h3 { color: #0F2942; font-weight: 700; margin: 6px 0 0; }
        .table thead th { background: #0F2942; color: #F5C542; border-color: #0F2942; }
        .btn-primary { background: #0F2942; border-color: #0F2942; }
        .btn-primary:hover { background: #0D9488; border-color: #0D9488; }
        @media (max-width: 768px) {
            .agent-wrapper { flex-direction: column; }
            .agent-sidebar { width: 100%; }
        }
    </style>
</head>
<body>
<div class="agent-wrapper">
    <!-- Sidebar -->
    <aside class="agent-sidebar">
        <div class="agent-brand">
            <img src="<?php echo base_url('adminassets/images/brand-logo-2.png?v=2'); ?>" alt="Krishna">
            <h6>KRISHNA AGENT</h6>
            <small><?php echo htmlspecialchars($agent->full_name); ?> (<?php echo htmlspecialchars($agent->username); ?>)</small>
        </div>
        <ul class="agent-nav">
            <li><a href="<?php echo base_url('agent/dashboard'); ?>" class="<?php echo $section === 'dashboard' ? 'active' : ''; ?>"><i class="bx bx-home-circle"></i> Dashboard</a></li>
            <?php if ($agent->can_manage_users) { ?>
            <li><a href="<?php echo base_url('agent/users'); ?>" class="<?php echo $section === 'users' ? 'active' : ''; ?>"><i class="bx bx-user"></i> My Players</a></li>
            <?php } ?>
            <?php if ($agent->can_add_fund) { ?>
            <li><a href="<?php echo base_url('agent/wallet'); ?>" class="<?php echo $section === 'wallet' ? 'active' : ''; ?>"><i class="bx bx-wallet"></i> Player Wallet</a></li>
            <?php } ?>
            <?php if ($agent->can_view_bids) { ?>
            <li><a href="<?php echo base_url('agent/bids'); ?>" class="<?php echo $section === 'bids' ? 'active' : ''; ?>"><i class="bx bx-list-ul"></i> Bid History</a></li>
            <?php } ?>
            <?php if ($agent->can_view_results) { ?>
            <li><a href="<?php echo base_url('agent/results'); ?>" class="<?php echo $section === 'results' ? 'active' : ''; ?>"><i class="bx bx-trophy"></i> Market Results</a></li>
            <?php } ?>
            <li><a href="<?php echo base_url('agent/logout'); ?>" style="color:#FCA5A5;"><i class="bx bx-log-out" style="color:#FCA5A5;"></i> Logout</a></li>
        </ul>
    </aside>

    <!-- Main Area -->
    <div class="agent-main">
        <div class="agent-topbar">
            <h5 class="mb-0 font-weight-bold" style="color:#0F2942;"><?php echo htmlspecialchars($page_title); ?></h5>
            <div class="d-flex align-items-center">
                <span class="mr-3 text-muted d-none d-sm-inline">Commission: <strong><?php echo number_format((float)$agent->commission_percent, 2); ?>%</strong></span>
                <span class="wallet-badge">Wallet: ₹ <?php echo number_format((float)$agent->wallet_balance, 2); ?></span>
            </div>
        </div>

        <div class="agent-content">
            <?php if ($section === 'dashboard') { ?>
                <div class="row">
                    <div class="col-md-3">
                        <div class="stat-card">
                            <small class="text-muted">Agent Wallet Balance</small>
                            <h3>₹ <?php echo number_format((float)$agent->wallet_balance, 2); ?></h3>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card">
                            <small class="text-muted">My Players (Active)</small>
                            <h3><?php echo (int)$player_count; ?> <small class="text-success" style="font-size:14px;">(<?php echo (int)$active_players; ?> active)</small></h3>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card">
                            <small class="text-muted">Today's Bids</small>
                            <h3>₹ <?php echo number_format((float)$today_bids_pts, 2); ?> <small class="text-muted" style="font-size:13px;">(<?php echo (int)$today_bids_cnt; ?>)</small></h3>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card">
                            <small class="text-muted">Est. Commission (<?php echo number_format((float)$agent->commission_percent, 1); ?>%)</small>
                            <h3 style="color:#0D9488;">₹ <?php echo number_format((float)$est_commission, 2); ?></h3>
                        </div>
                    </div>
                </div>
                <div class="card p-4">
                    <h5 class="font-weight-bold mb-3">Quick Actions</h5>
                    <div>
                        <?php if ($agent->can_manage_users) { ?>
                            <a href="<?php echo base_url('agent/users'); ?>" class="btn btn-primary mr-2 mb-2">+ Manage / Add Players</a>
                        <?php } ?>
                        <?php if ($agent->can_add_fund) { ?>
                            <a href="<?php echo base_url('agent/wallet'); ?>" class="btn btn-success mr-2 mb-2">Transfer Points to Player</a>
                        <?php } ?>
                        <?php if ($agent->can_view_bids) { ?>
                            <a href="<?php echo base_url('agent/bids'); ?>" class="btn btn-info mr-2 mb-2">View Players Bid History</a>
                        <?php } ?>
                        <?php if ($agent->can_view_results) { ?>
                            <a href="<?php echo base_url('agent/results'); ?>" class="btn btn-warning mb-2">View Market Results</a>
                        <?php } ?>
                    </div>
                </div>

            <?php } elseif ($section === 'users') { ?>
                <div class="card p-4 mb-4">
                    <h5 class="font-weight-bold mb-3">Add New Player Under Your Agent Account</h5>
                    <div id="createPlayerMsg"></div>
                    <form id="createPlayerForm">
                        <div class="row">
                            <div class="col-md-3 form-group">
                                <label>Player Name *</label>
                                <input type="text" name="user_name" class="form-control" required placeholder="Full Name">
                            </div>
                            <div class="col-md-3 form-group">
                                <label>Mobile Number *</label>
                                <input type="text" name="mobile" class="form-control" required placeholder="10-digit mobile">
                            </div>
                            <div class="col-md-2 form-group">
                                <label>Password *</label>
                                <input type="text" name="password" class="form-control" required placeholder="e.g. 123456">
                            </div>
                            <div class="col-md-2 form-group">
                                <label>Security PIN</label>
                                <input type="text" name="security_pin" class="form-control" value="1234">
                            </div>
                            <div class="col-md-2 form-group d-flex align-items-end">
                                <button type="submit" class="btn btn-primary btn-block">+ Add Player</button>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="card p-4">
                    <h5 class="font-weight-bold mb-3">My Players List (<?php echo count($players); ?>)</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Player Name</th>
                                    <th>Mobile</th>
                                    <th>Wallet Balance</th>
                                    <th>Created Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($players)) { $i = 1; foreach ($players as $p) { ?>
                                <tr>
                                    <td><?php echo $i++; ?></td>
                                    <td><strong><?php echo htmlspecialchars($p->user_name); ?></strong></td>
                                    <td><?php echo htmlspecialchars($p->mobile); ?></td>
                                    <td><strong>₹ <?php echo number_format((float)$p->wallet_balance, 2); ?></strong></td>
                                    <td><?php echo htmlspecialchars($p->insert_date); ?></td>
                                    <td>
                                        <button class="btn btn-sm <?php echo $p->status ? 'btn-success' : 'btn-danger'; ?>"
                                            onclick="togglePlayer(<?php echo (int)$p->user_id; ?>)">
                                            <?php echo $p->status ? 'Active' : 'Blocked'; ?>
                                        </button>
                                    </td>
                                </tr>
                                <?php } } else { ?>
                                <tr><td colspan="6" class="text-center text-muted">No players added yet.</td></tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            <?php } elseif ($section === 'wallet') { ?>
                <div class="card p-4 mb-4">
                    <h5 class="font-weight-bold mb-3">Transfer / Deduct Player Points</h5>
                    <div id="transferMsg"></div>
                    <form id="transferForm">
                        <div class="row">
                            <div class="col-md-4 form-group">
                                <label>Select Player *</label>
                                <select name="user_id" class="form-control" required>
                                    <option value="">-- Choose Player --</option>
                                    <?php foreach ($players as $p) { ?>
                                    <option value="<?php echo (int)$p->user_id; ?>">
                                        <?php echo htmlspecialchars($p->user_name . ' (' . $p->mobile . ') - Bal: ₹' . $p->wallet_balance); ?>
                                    </option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="col-md-3 form-group">
                                <label>Type</label>
                                <select name="type" class="form-control">
                                    <option value="credit">Add Points to Player (Credit)</option>
                                    <option value="debit">Deduct from Player (Debit)</option>
                                </select>
                            </div>
                            <div class="col-md-3 form-group">
                                <label>Amount (₹) *</label>
                                <input type="number" min="1" step="1" name="amount" class="form-control" required placeholder="Points">
                            </div>
                            <div class="col-md-2 form-group d-flex align-items-end">
                                <button type="submit" class="btn btn-primary btn-block">Submit</button>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="card p-4">
                    <h5 class="font-weight-bold mb-3">Recent Wallet Transactions</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Player</th>
                                    <th>Type</th>
                                    <th>Amount</th>
                                    <th>Note</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($txns)) { foreach ($txns as $t) { ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($t->insert_date); ?></td>
                                    <td><?php echo htmlspecialchars($t->user_name . ' (' . $t->mobile . ')'); ?></td>
                                    <td><?php echo ((int)$t->transaction_type === 1) ? '<span class="badge badge-success">Credit</span>' : '<span class="badge badge-danger">Debit</span>'; ?></td>
                                    <td><strong>₹ <?php echo number_format((float)$t->amount, 2); ?></strong></td>
                                    <td><?php echo htmlspecialchars($t->transaction_note); ?></td>
                                </tr>
                                <?php } } else { ?>
                                <tr><td colspan="5" class="text-center text-muted">No transactions yet.</td></tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            <?php } elseif ($section === 'bids') { ?>
                <div class="card p-4">
                    <h5 class="font-weight-bold mb-3">My Players' Bid History (Last 100)</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Player</th>
                                    <th>Market</th>
                                    <th>Game</th>
                                    <th>Session</th>
                                    <th>Digit</th>
                                    <th>Points</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($bids)) { foreach ($bids as $b) { ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($b->bid_date); ?></td>
                                    <td><?php echo htmlspecialchars($b->user_name . ' (' . $b->mobile . ')'); ?></td>
                                    <td><strong><?php echo htmlspecialchars($b->game_name); ?></strong></td>
                                    <td><?php echo htmlspecialchars($b->pana); ?></td>
                                    <td><?php echo htmlspecialchars($b->session); ?></td>
                                    <td><span class="badge badge-primary"><?php echo htmlspecialchars($b->digits); ?></span></td>
                                    <td><strong>₹ <?php echo number_format((float)$b->points, 2); ?></strong></td>
                                </tr>
                                <?php } } else { ?>
                                <tr><td colspan="7" class="text-center text-muted">No bids placed by your players yet.</td></tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            <?php } elseif ($section === 'results') { ?>
                <div class="card p-4">
                    <h5 class="font-weight-bold mb-3">Latest Market Results</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Market</th>
                                    <th>Open Number</th>
                                    <th>Close Number</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($results)) { foreach ($results as $r) { ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($r->result_date); ?></td>
                                    <td><strong><?php echo htmlspecialchars($r->game_name ?: ('Game #' . $r->game_id)); ?></strong></td>
                                    <td><span class="badge badge-info p-2"><?php echo htmlspecialchars($r->open_number ?: '***'); ?></span></td>
                                    <td><span class="badge badge-success p-2"><?php echo htmlspecialchars($r->close_number ?: '***'); ?></span></td>
                                </tr>
                                <?php } } else { ?>
                                <tr><td colspan="4" class="text-center text-muted">No results available yet.</td></tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</div>

<script src="<?php echo base_url('adminassets/libs/jquery/jquery.min.js'); ?>"></script>
<script>
$('#createPlayerForm').on('submit', function (e) {
    e.preventDefault();
    $.post('<?php echo base_url("agent/create-user"); ?>', $(this).serialize(), function (res) {
        if (res.status === 'success') {
            $('#createPlayerMsg').html('<div class="alert alert-success">' + res.msg + '</div>');
            setTimeout(function () { location.reload(); }, 600);
        } else {
            $('#createPlayerMsg').html('<div class="alert alert-danger">' + res.msg + '</div>');
        }
    }, 'json');
});

$('#transferForm').on('submit', function (e) {
    e.preventDefault();
    $.post('<?php echo base_url("agent/transfer-points"); ?>', $(this).serialize(), function (res) {
        if (res.status === 'success') {
            $('#transferMsg').html('<div class="alert alert-success">' + res.msg + '</div>');
            setTimeout(function () { location.reload(); }, 600);
        } else {
            $('#transferMsg').html('<div class="alert alert-danger">' + res.msg + '</div>');
        }
    }, 'json');
});

function togglePlayer(id) {
    $.post('<?php echo base_url("agent/toggle-user"); ?>', { user_id: id }, function (res) {
        if (res.status === 'success') location.reload();
    }, 'json');
}
</script>
</body>
</html>
