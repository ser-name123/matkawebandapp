package com.ajgames.app.DataHolder

data class bidHistoryHolder(
    var game_name: String,
    var pana: String,
    var bid_date: String,
    var points: String,
    var session_type: String,
    var openndigit: String,
    var closedigit: String,
    var bid_status: String = "",
    var win_amount: String = "",
    var result_number: String = ""
)
