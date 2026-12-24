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
            width: 255px;
            background: linear-gradient(180deg, #081829 0%, #0F2942 100%);
            color: #CBD5E1;
            flex-shrink: 0;
            border-right: 1px solid rgba(212, 175, 55, 0.25);
        }
        .agent-brand { padding: 18px 16px; text-align: center; border-bottom: 1px solid rgba(212, 175, 55, 0.2); }
        .agent-brand img { height: 58px; width: 58px; object-fit: contain; }
        .agent-brand h6 { color: #F5C542; font-weight: 700; margin: 8px 0 2px; letter-spacing: 0.6px; }
        .agent-brand small { color: #94A3B8; display: block; }
        .agent-nav { list-style: none; padding: 14px 10px; margin: 0; }
        .agent-nav li a {
            display: flex; align-items: center; padding: 11px 14px;
            color: #CBD5E1; border-radius: 8px; margin-bottom: 5px;
            text-decoration: none; font-weight: 500; transition: all .15s;
        }
        .agent-nav li a i { color: #D4AF37; font-size: 18px; margin-right: 10px; }
        .agent-nav li a:hover, .agent-nav li a.active { background: rgba(13, 148, 136, 0.25); color: #F5C542; }
        .agent-main { flex: 1; display: flex; flex-direction: column; min-width: 0; }
        .agent-topbar {
            background: #ffffff;
            border-bottom: 2px solid #0F2942;
            padding: 12px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }
        .wallet-badge {
            background: linear-gradient(135deg, #081829 0%, #0F2942 100%);
            color: #F5C542;
            padding: 7px 16px;
            border-radius: 20px;
            font-weight: 700;
            font-size: 14px;
            border: 1px solid #D4AF37;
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
        .stat-card.gold { border-top-color: #D4AF37; }
        .stat-card.navy { border-top-color: #0F2942; }
        .stat-card h3 { color: #0F2942; font-weight: 700; margin: 6px 0 0; font-size: 24px; }
        .card { border-radius: 12px; border: 1px solid #E2E8F0; box-shadow: 0 4px 14px rgba(15, 41, 66, 0.05); }
        .table thead th { background: #0F2942; color: #F5C542; border-color: #0F2942; font-size: 13px; }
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
            <small><?php echo htmlspecialchars($agent->full_name); ?></small>
            <span class="badge badge-warning mt-1" style="background:#D4AF37;color:#081829;">@<?php echo htmlspecialchars($agent->username); ?></span>
        </div>
        <ul class="agent-nav">
            <li><a href="<?php echo base_url('agent/dashboard'); ?>" class="<?php echo $section === 'dashboard' ? 'active' : ''; ?>"><i class="bx bx-home-circle"></i> Dashboard</a></li>
            <?php if ($agent->can_manage_users) { ?>
            <li><a href="<?php echo base_url('agent/users'); ?>" class="<?php echo $section === 'users' ? 'active' : ''; ?>"><i class="bx bx-group"></i> My Players</a></li>
            <?php } ?>
            <?php if ($agent->can_add_fund) { ?>
            <li><a href="<?php echo base_url('agent/wallet'); ?>" class="<?php echo $section === 'wallet' ? 'active' : ''; ?>"><i class="bx bx-wallet"></i> Player Wallet</a></li>
            <?php } ?>
            <li><a href="<?php echo base_url('agent/ledger'); ?>" class="<?php echo $section === 'ledger' ? 'active' : ''; ?>"><i class="bx bx-book-content"></i> Agent Passbook</a></li>
            <?php if ($agent->can_view_bids) { ?>
            <li><a href="<?php echo base_url('agent/bids'); ?>" class="<?php echo $section === 'bids' ? 'active' : ''; ?>"><i class="bx bx-list-ul"></i> Bid History</a></li>
            <li><a href="<?php echo base_url('agent/reports'); ?>" class="<?php echo $section === 'reports' ? 'active' : ''; ?>"><i class="bx bx-bar-chart-alt-2"></i> Commission Report</a></li>
            <?php } ?>
            <?php if ($agent->can_view_results) { ?>
            <li><a href="<?php echo base_url('agent/markets'); ?>" class="<?php echo $section === 'markets' ? 'active' : ''; ?>"><i class="bx bx-time-five"></i> Live Markets</a></li>
            <li><a href="<?php echo base_url('agent/results'); ?>" class="<?php echo $section === 'results' ? 'active' : ''; ?>"><i class="bx bx-trophy"></i> Market Results</a></li>
            <?php } ?>
            <li><a href="<?php echo base_url('agent/profile'); ?>" class="<?php echo $section === 'profile' ? 'active' : ''; ?>"><i class="bx bx-shield-quarter"></i> Profile &amp; Password</a></li>
            <li><a href="<?php echo base_url('agent/logout'); ?>" style="color:#FCA5A5;"><i class="bx bx-log-out" style="color:#FCA5A5;"></i> Logout</a></li>
        </ul>
    </aside>

    <!-- Main Area -->
    <div class="agent-main">
        <div class="agent-topbar">
            <h5 class="mb-0 font-weight-bold" style="color:#0F2942;"><?php echo htmlspecialchars($page_title); ?></h5>
            <div class="d-flex align-items-center flex-wrap" style="gap:10px;">
                <span class="badge badge-light border p-2">Commission: <strong><?php echo number_format((float)$agent->commission_percent, 2); ?>%</strong></span>
                <span class="wallet-badge">Wallet: ₹ <?php echo number_format((float)$agent->wallet_balance, 2); ?></span>
            </div>
        </div>

        <div class="agent-content">
            <?php if ($section === 'dashboard') { ?>
                <div class="row">
                    <div class="col-md-4 col-lg-2">
                        <div class="stat-card gold">
                            <small class="text-muted">Agent Wallet</small>
                            <h3>₹ <?php echo number_format((float)$agent->wallet_balance, 0); ?></h3>
                        </div>
                    </div>
                    <div class="col-md-4 col-lg-2">
                        <div class="stat-card navy">
                            <small class="text-muted">My Players</small>
                            <h3><?php echo (int)$player_count; ?> <small class="text-success" style="font-size:12px;">(<?php echo (int)$active_players; ?> active)</small></h3>
                        </div>
                    </div>
                    <div class="col-md-4 col-lg-2">
                        <div class="stat-card">
                            <small class="text-muted">Players Wallet</small>
                            <h3>₹ <?php echo number_format((float)$total_players_bal, 0); ?></h3>
                        </div>
                    </div>
                    <div class="col-md-4 col-lg-2">
                        <div class="stat-card navy">
                            <small class="text-muted">Today's Bids</small>
                            <h3>₹ <?php echo number_format((float)$today_bids_pts, 0); ?> <small class="text-muted" style="font-size:12px;">(<?php echo (int)$today_bids_cnt; ?>)</small></h3>
                        </div>
                    </div>
                    <div class="col-md-4 col-lg-2">
                        <div class="stat-card">
                            <small class="text-muted">Today's Comm.</small>
                            <h3 style="color:#0D9488;">₹ <?php echo number_format((float)$today_comm, 2); ?></h3>
                        </div>
                    </div>
                    <div class="col-md-4 col-lg-2">
                        <div class="stat-card gold">
                            <small class="text-muted">Total Comm.</small>
                            <h3 style="color:#B45309;">₹ <?php echo number_format((float)$est_commission, 2); ?></h3>
                        </div>
                    </div>
                </div>

                <!-- 7-Day Performance Chart -->
                <div class="row mb-4">
                    <div class="col-lg-8">
                        <div class="card p-4 h-100">
                            <h6 class="font-weight-bold mb-3" style="color:#0F2942;">Last 7 Days — Bid Volume &amp; Commission (₹)</h6>
                            <canvas id="agentChart" height="110"></canvas>
                        </div>
                    </div>
                    <div class="col-lg-4 mt-3 mt-lg-0">
                        <div class="card p-4 h-100">
                            <h6 class="font-weight-bold mb-3" style="color:#0F2942;">Quick Actions</h6>
                            <div class="d-flex flex-column" style="gap:10px;">
                                <?php if ($agent->can_manage_users) { ?>
                                    <a href="<?php echo base_url('agent/users'); ?>" class="btn btn-primary btn-block text-left"><i class="bx bx-user-plus mr-2"></i>Add / Manage Players</a>
                                <?php } ?>
                                <?php if ($agent->can_add_fund) { ?>
                                    <a href="<?php echo base_url('agent/wallet'); ?>" class="btn btn-success btn-block text-left"><i class="bx bx-transfer mr-2"></i>Transfer Points to Player</a>
                                <?php } ?>
                                <?php if ($agent->can_view_bids) { ?>
                                    <a href="<?php echo base_url('agent/reports'); ?>" class="btn btn-info btn-block text-left"><i class="bx bx-bar-chart-alt-2 mr-2"></i>Commission &amp; Business Report</a>
                                <?php } ?>
                                <a href="<?php echo base_url('agent/ledger'); ?>" class="btn btn-warning btn-block text-left"><i class="bx bx-book-content mr-2"></i>My Wallet Passbook</a>
                                <a href="<?php echo base_url('agent/profile'); ?>" class="btn btn-outline-dark btn-block text-left"><i class="bx bx-key mr-2"></i>Reset My Password</a>
                            </div>
                            <hr>
                            <?php $ref = $agent->referral_code ?: ('KRS' . (1000 + $agent->agent_id)); ?>
                            <div class="p-3 rounded" style="background:#F0F5FA; border:1px dashed #0D9488;">
                                <small class="text-muted d-block">Your Agent Referral Code</small>
                                <div class="d-flex justify-content-between align-items-center mt-1">
                                    <strong style="font-size:18px; color:#0F2942;" id="refCodeVal"><?php echo htmlspecialchars($ref); ?></strong>
                                    <button type="button" class="btn btn-sm btn-primary" onclick="copyRefCode()">Copy</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="row">
                    <div class="col-lg-6 mb-3">
                        <div class="card p-3">
                            <h6 class="font-weight-bold mb-3">Recent Player Bids</h6>
                            <div class="table-responsive">
                                <table class="table table-sm table-striped mb-0">
                                    <thead><tr><th>Player</th><th>Market</th><th>Digit</th><th>Points</th></tr></thead>
                                    <tbody>
                                        <?php if (!empty($recent_bids)) { foreach ($recent_bids as $b) { ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($b->user_name); ?></td>
                                            <td><?php echo htmlspecialchars($b->game_name); ?> <small class="text-muted">(<?php echo htmlspecialchars($b->session); ?>)</small></td>
                                            <td><span class="badge badge-primary"><?php echo htmlspecialchars($b->digits); ?></span></td>
                                            <td><strong>₹<?php echo number_format((float)$b->points, 0); ?></strong></td>
                                        </tr>
                                        <?php } } else { ?>
                                        <tr><td colspan="4" class="text-center text-muted">No bids yet.</td></tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 mb-3">
                        <div class="card p-3">
                            <h6 class="font-weight-bold mb-3">Recent Wallet Transfers</h6>
                            <div class="table-responsive">
                                <table class="table table-sm table-striped mb-0">
                                    <thead><tr><th>Player</th><th>Type</th><th>Amount</th><th>Date</th></tr></thead>
                                    <tbody>
                                        <?php if (!empty($recent_txns)) { foreach ($recent_txns as $t) { ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($t->user_name); ?></td>
                                            <td><?php echo ((int)$t->transaction_type === 1) ? '<span class="badge badge-success">Credit</span>' : '<span class="badge badge-danger">Debit</span>'; ?></td>
                                            <td><strong>₹<?php echo number_format((float)$t->amount, 0); ?></strong></td>
                                            <td><small><?php echo htmlspecialchars($t->insert_date); ?></small></td>
                                        </tr>
                                        <?php } } else { ?>
                                        <tr><td colspan="4" class="text-center text-muted">No transactions yet.</td></tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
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
                    <div class="d-flex justify-content-between align-items-center flex-wrap mb-3" style="gap:10px;">
                        <h5 class="font-weight-bold mb-0">My Players (<?php echo count($players); ?>)</h5>
                        <input type="text" id="playerSearch" class="form-control" style="max-width:260px;" placeholder="Search name or mobile...">
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped" id="playersTable">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Player Name</th>
                                    <th>Mobile</th>
                                    <th>Wallet</th>
                                    <th>Betting</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($players)) { $i = 1; foreach ($players as $p) { ?>
                                <tr>
                                    <td><?php echo $i++; ?></td>
                                    <td><strong><?php echo htmlspecialchars($p->user_name); ?></strong></td>
                                    <td><?php echo htmlspecialchars($p->mobile); ?></td>
                                    <td><strong>₹ <?php echo number_format((float)$p->wallet_balance, 2); ?></strong></td>
                                    <td>
                                        <button class="btn btn-sm <?php echo $p->betting_status ? 'btn-info' : 'btn-secondary'; ?>"
                                            onclick="togglePlayerBetting(<?php echo (int)$p->user_id; ?>)">
                                            <?php echo $p->betting_status ? 'On' : 'Off'; ?>
                                        </button>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm <?php echo $p->status ? 'btn-success' : 'btn-danger'; ?>"
                                            onclick="togglePlayer(<?php echo (int)$p->user_id; ?>)">
                                            <?php echo $p->status ? 'Active' : 'Blocked'; ?>
                                        </button>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-warning"
                                            onclick="openPlayerPassModal(<?php echo (int)$p->user_id; ?>, '<?php echo htmlspecialchars($p->user_name, ENT_QUOTES); ?>')">
                                            Reset Password
                                        </button>
                                    </td>
                                </tr>
                                <?php } } else { ?>
                                <tr><td colspan="7" class="text-center text-muted">No players added yet.</td></tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Reset Player Password Modal -->
                <div class="modal fade" id="playerPassModal" tabindex="-1" role="dialog">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header" style="background:#081829;color:#F5C542;">
                                <h5 class="modal-title">Reset Password — <span id="rp_name"></span></h5>
                                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                            </div>
                            <form id="playerPassForm">
                                <input type="hidden" name="user_id" id="rp_uid">
                                <div class="modal-body">
                                    <div id="rpMsg"></div>
                                    <div class="form-group">
                                        <label>New App Login Password *</label>
                                        <input type="text" name="new_password" class="form-control" required minlength="4" placeholder="Enter new password">
                                    </div>
                                    <div class="form-group">
                                        <label>New Security PIN (optional)</label>
                                        <input type="text" name="security_pin" class="form-control" placeholder="Leave blank to keep existing PIN">
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-primary">Update Password</button>
                                </div>
                            </form>
                        </div>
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
                    <h5 class="font-weight-bold mb-3">Wallet Transaction History</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr><th>Date</th><th>Player</th><th>Type</th><th>Amount</th><th>Note</th></tr>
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
                <div class="card p-4 mb-4">
                    <form method="get" action="<?php echo base_url('agent/bids'); ?>" class="row align-items-end">
                        <div class="col-md-3 form-group mb-md-0">
                            <label>From Date</label>
                            <input type="date" name="from_date" class="form-control" value="<?php echo htmlspecialchars($from_date); ?>">
                        </div>
                        <div class="col-md-3 form-group mb-md-0">
                            <label>To Date</label>
                            <input type="date" name="to_date" class="form-control" value="<?php echo htmlspecialchars($to_date); ?>">
                        </div>
                        <div class="col-md-3 form-group mb-md-0">
                            <label>Market</label>
                            <select name="market" class="form-control">
                                <option value="">All Markets</option>
                                <?php foreach ($markets as $m) { ?>
                                <option value="<?php echo htmlspecialchars($m->game_name); ?>" <?php echo ($market === $m->game_name) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($m->game_name); ?>
                                </option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-md-3 d-flex" style="gap:8px;">
                            <button type="submit" class="btn btn-primary flex-fill">Filter</button>
                            <a href="<?php echo base_url('agent/export-bids-csv?from_date=' . urlencode($from_date) . '&to_date=' . urlencode($to_date)); ?>" class="btn btn-success">CSV</a>
                        </div>
                    </form>
                </div>

                <div class="card p-4">
                    <h5 class="font-weight-bold mb-3">Bid History (<?php echo count($bids); ?>)</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr><th>Date</th><th>Player</th><th>Market</th><th>Game</th><th>Session</th><th>Digit</th><th>Points</th></tr>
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
                                <tr><td colspan="7" class="text-center text-muted">No bids found for this filter.</td></tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            <?php } elseif ($section === 'reports') { ?>
                <div class="card p-4 mb-4">
                    <form method="get" action="<?php echo base_url('agent/reports'); ?>" class="row align-items-end">
                        <div class="col-md-4 form-group mb-md-0">
                            <label>From Date</label>
                            <input type="date" name="from_date" class="form-control" value="<?php echo htmlspecialchars($from_date); ?>">
                        </div>
                        <div class="col-md-4 form-group mb-md-0">
                            <label>To Date</label>
                            <input type="date" name="to_date" class="form-control" value="<?php echo htmlspecialchars($to_date); ?>">
                        </div>
                        <div class="col-md-4 d-flex" style="gap:8px;">
                            <button type="submit" class="btn btn-primary flex-fill">Generate Report</button>
                            <a href="<?php echo base_url('agent/export-bids-csv?from_date=' . urlencode($from_date) . '&to_date=' . urlencode($to_date)); ?>" class="btn btn-success">Export CSV</a>
                        </div>
                    </form>
                </div>

                <?php
                    $sum_pts = array_sum(array_map(function($d){ return (float)$d->total_points; }, $daily));
                    $sum_comm = ($sum_pts * (float)$comm_pct) / 100.0;
                ?>
                <div class="row">
                    <div class="col-md-3"><div class="stat-card navy"><small class="text-muted">Period Bid Volume</small><h3>₹ <?php echo number_format($sum_pts, 2); ?></h3></div></div>
                    <div class="col-md-3"><div class="stat-card gold"><small class="text-muted">Commission Earned (<?php echo $comm_pct; ?>%)</small><h3 style="color:#0D9488;">₹ <?php echo number_format($sum_comm, 2); ?></h3></div></div>
                    <div class="col-md-3"><div class="stat-card"><small class="text-muted">Total Points Credited</small><h3 class="text-success">₹ <?php echo number_format((float)$total_credit, 2); ?></h3></div></div>
                    <div class="col-md-3"><div class="stat-card"><small class="text-muted">Total Points Debited</small><h3 class="text-danger">₹ <?php echo number_format((float)$total_debit, 2); ?></h3></div></div>
                </div>

                <div class="row">
                    <div class="col-lg-6 mb-3">
                        <div class="card p-4">
                            <h6 class="font-weight-bold mb-3">Day-wise Commission Summary</h6>
                            <table class="table table-bordered table-sm">
                                <thead><tr><th>Date</th><th>Bids</th><th>Volume</th><th>Commission</th></tr></thead>
                                <tbody>
                                    <?php if (!empty($daily)) { foreach ($daily as $d) { ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($d->bid_date); ?></td>
                                        <td><?php echo (int)$d->bid_count; ?></td>
                                        <td>₹ <?php echo number_format((float)$d->total_points, 2); ?></td>
                                        <td><strong style="color:#0D9488;">₹ <?php echo number_format(((float)$d->total_points * $comm_pct) / 100.0, 2); ?></strong></td>
                                    </tr>
                                    <?php } } else { ?>
                                    <tr><td colspan="4" class="text-center text-muted">No data for selected range.</td></tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="col-lg-6 mb-3">
                        <div class="card p-4">
                            <h6 class="font-weight-bold mb-3">Market-wise Breakdown</h6>
                            <table class="table table-bordered table-sm">
                                <thead><tr><th>Market</th><th>Bids</th><th>Volume</th><th>Commission</th></tr></thead>
                                <tbody>
                                    <?php if (!empty($by_market)) { foreach ($by_market as $m) { ?>
                                    <tr>
                                        <td><strong><?php echo htmlspecialchars($m->game_name); ?></strong></td>
                                        <td><?php echo (int)$m->bid_count; ?></td>
                                        <td>₹ <?php echo number_format((float)$m->total_points, 2); ?></td>
                                        <td><strong style="color:#0D9488;">₹ <?php echo number_format(((float)$m->total_points * $comm_pct) / 100.0, 2); ?></strong></td>
                                    </tr>
                                    <?php } } else { ?>
                                    <tr><td colspan="4" class="text-center text-muted">No market bids for selected range.</td></tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            <?php } elseif ($section === 'ledger') { ?>
                <div class="card p-4">
                    <h5 class="font-weight-bold mb-3">Agent Wallet Passbook / Ledger</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead><tr><th>Date</th><th>Type</th><th>Amount</th><th>Before</th><th>After</th><th>Note</th></tr></thead>
                            <tbody>
                                <?php if (!empty($ledger)) { foreach ($ledger as $l) { ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($l->insert_date); ?></td>
                                    <td><span class="badge badge-info"><?php echo htmlspecialchars($l->tx_type); ?></span></td>
                                    <td><strong>₹ <?php echo number_format((float)$l->amount, 2); ?></strong></td>
                                    <td>₹ <?php echo number_format((float)$l->before_balance, 2); ?></td>
                                    <td><strong>₹ <?php echo number_format((float)$l->after_balance, 2); ?></strong></td>
                                    <td><?php echo htmlspecialchars($l->note); ?></td>
                                </tr>
                                <?php } } else { ?>
                                <tr><td colspan="6" class="text-center text-muted">No ledger entries yet.</td></tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            <?php } elseif ($section === 'markets') { ?>
                <div class="card p-4">
                    <h5 class="font-weight-bold mb-3">Today's Live Matka Markets &amp; Timings</h5>
                    <div class="row">
                        <?php foreach ($markets as $mk) { ?>
                        <div class="col-md-6 col-lg-4 mb-3">
                            <div class="card h-100" style="border-top:3px solid #D4AF37;">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <h6 class="font-weight-bold mb-0" style="color:#0F2942;"><?php echo htmlspecialchars($mk->game_name); ?></h6>
                                        <span class="badge badge-success">Active</span>
                                    </div>
                                    <div class="small text-muted mb-2">
                                        Open: <strong><?php echo htmlspecialchars($mk->open_time ?: 'N/A'); ?></strong> &nbsp;|&nbsp;
                                        Close: <strong><?php echo htmlspecialchars($mk->close_time ?: 'N/A'); ?></strong>
                                    </div>
                                    <div class="p-2 rounded text-center" style="background:#F0F5FA;">
                                        <strong style="font-size:18px; color:#0D9488;">
                                            <?php echo htmlspecialchars(($mk->open_number ?: '***') . ' - ' . ($mk->close_number ?: '***')); ?>
                                        </strong>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php } ?>
                    </div>
                </div>

            <?php } elseif ($section === 'results') { ?>
                <div class="card p-4">
                    <h5 class="font-weight-bold mb-3">Latest Market Results</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead><tr><th>Date</th><th>Market</th><th>Open Number</th><th>Close Number</th></tr></thead>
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

            <?php } elseif ($section === 'profile') { ?>
                <div class="row">
                    <div class="col-lg-5 mb-3">
                        <div class="card p-4">
                            <h5 class="font-weight-bold mb-3">My Agent Profile</h5>
                            <table class="table table-sm table-borderless mb-0">
                                <tr><th style="width:42%;">Full Name</th><td><strong><?php echo htmlspecialchars($agent->full_name); ?></strong></td></tr>
                                <tr><th>Username</th><td><code><?php echo htmlspecialchars($agent->username); ?></code></td></tr>
                                <tr><th>Phone</th><td><?php echo htmlspecialchars($agent->phone ?: 'N/A'); ?></td></tr>
                                <tr><th>Email</th><td><?php echo htmlspecialchars($agent->email ?: 'N/A'); ?></td></tr>
                                <tr><th>Commission</th><td><span class="badge badge-info"><?php echo number_format((float)$agent->commission_percent, 2); ?>%</span></td></tr>
                                <tr><th>Wallet Balance</th><td><strong>₹ <?php echo number_format((float)$agent->wallet_balance, 2); ?></strong></td></tr>
                                <tr><th>Joined On</th><td><?php echo htmlspecialchars($agent->insert_date); ?></td></tr>
                            </table>
                        </div>
                    </div>
                    <div class="col-lg-7 mb-3">
                        <div class="card p-4">
                            <h5 class="font-weight-bold mb-3">Change / Reset My Password</h5>
                            <div id="changePassMsg"></div>
                            <form id="changePassForm">
                                <div class="form-group">
                                    <label>Current Password *</label>
                                    <input type="password" name="current_password" class="form-control" required placeholder="Enter current password">
                                </div>
                                <div class="form-group">
                                    <label>New Password *</label>
                                    <input type="password" name="new_password" class="form-control" required minlength="4" placeholder="Enter new password (min 4 chars)">
                                </div>
                                <div class="form-group">
                                    <label>Confirm New Password *</label>
                                    <input type="password" name="confirm_password" class="form-control" required minlength="4" placeholder="Re-enter new password">
                                </div>
                                <button type="submit" class="btn btn-primary px-4">Update Password</button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</div>

<script src="<?php echo base_url('adminassets/libs/jquery/jquery.min.js'); ?>"></script>
<script src="<?php echo base_url('adminassets/libs/bootstrap/js/bootstrap.bundle.min.js'); ?>"></script>
<?php if ($section === 'dashboard') { ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
new Chart(document.getElementById('agentChart'), {
    type: 'bar',
    data: {
        labels: <?php echo json_encode($chart_labels); ?>,
        datasets: [
            { label: 'Bids (₹)', data: <?php echo json_encode($chart_bids); ?>, backgroundColor: '#0F2942', borderRadius: 6 },
            { label: 'Commission (₹)', data: <?php echo json_encode($chart_comm); ?>, backgroundColor: '#0D9488', borderRadius: 6 }
        ]
    },
    options: { responsive: true, scales: { y: { beginAtZero: true } } }
});
</script>
<?php } ?>
<script>
$('#playerSearch').on('keyup', function () {
    var val = $(this).val().toLowerCase();
    $('#playersTable tbody tr').each(function () {
        $(this).toggle($(this).text().toLowerCase().indexOf(val) > -1);
    });
});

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

$('#changePassForm').on('submit', function (e) {
    e.preventDefault();
    $.post('<?php echo base_url("agent/change-password"); ?>', $(this).serialize(), function (res) {
        if (res.status === 'success') {
            $('#changePassMsg').html('<div class="alert alert-success">' + res.msg + '</div>');
            $('#changePassForm')[0].reset();
        } else {
            $('#changePassMsg').html('<div class="alert alert-danger">' + res.msg + '</div>');
        }
    }, 'json');
});

$('#playerPassForm').on('submit', function (e) {
    e.preventDefault();
    $.post('<?php echo base_url("agent/reset-player-password"); ?>', $(this).serialize(), function (res) {
        if (res.status === 'success') {
            $('#rpMsg').html('<div class="alert alert-success">' + res.msg + '</div>');
            setTimeout(function () { $('#playerPassModal').modal('hide'); $('#playerPassForm')[0].reset(); $('#rpMsg').html(''); }, 900);
        } else {
            $('#rpMsg').html('<div class="alert alert-danger">' + res.msg + '</div>');
        }
    }, 'json');
});

function openPlayerPassModal(id, name) {
    $('#rp_uid').val(id);
    $('#rp_name').text(name);
    $('#rpMsg').html('');
    $('#playerPassModal').modal('show');
}

function togglePlayer(id) {
    $.post('<?php echo base_url("agent/toggle-user"); ?>', { user_id: id }, function (res) {
        if (res.status === 'success') location.reload();
    }, 'json');
}

function copyRefCode() {
    var code = document.getElementById('refCodeVal').innerText;
    if (navigator.clipboard) {
        navigator.clipboard.writeText(code);
        alert('Referral code copied: ' + code);
    }
}

function togglePlayerBetting(id) {
    $.post('<?php echo base_url("agent/toggle-user-betting"); ?>', { user_id: id }, function (res) {
        if (res.status === 'success') location.reload();
    }, 'json');
}
</script>
</body>
</html>
