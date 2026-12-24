package com.ajgames.app.DataHolder

data class AddFundHistoryDataholder(
    var amount: String,
    var txn_id: String,
    var payment_method: String,
    var insert_date: String,
    var fund_status: String,
    var deposit_type: String,
    var reject_remark: String
)

