package com.ajgames.app.DataHolder

data class WinHistoryHolder(
    var pana_type: String,
    var winamount: String,
    var transaction_type: String,
    var transaction_note: String,
    var amount_status: String,
    var wining_date: String,
    var tx_request_number: String,
    var gamename: String,
    var sessiontype: String,
    var digits: String = "",
    var closedigits: String = "",
    var bid_points: String = ""
)
