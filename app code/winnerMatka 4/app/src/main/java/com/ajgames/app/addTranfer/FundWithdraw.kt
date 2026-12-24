package com.ajgames.app.addTranfer

import android.annotation.SuppressLint
import android.content.Intent
import android.graphics.Color
import android.os.Bundle
import android.os.Handler
import android.util.Log
import android.view.Gravity
import android.view.View
import android.view.Window
import android.view.WindowManager
import android.widget.*
import androidx.appcompat.app.AppCompatActivity
import androidx.recyclerview.widget.LinearLayoutManager
import androidx.recyclerview.widget.RecyclerView
import com.google.android.material.button.MaterialButton
import com.google.android.material.button.MaterialButtonToggleGroup
import com.google.android.material.snackbar.Snackbar
import com.google.gson.JsonObject
import com.ajgames.app.AdapterSare.WithdrawTransHistoryRecyclerAdapter
import com.ajgames.app.DataHolder.WithdrawTransHistoryDataHolder
import com.ajgames.app.R
import com.ajgames.app.SecurityPinWaliScreen
import com.ajgames.app.retrofit.AppKeyHolderClass
import com.ajgames.app.retrofit.RetrofitClient
import com.ajgames.app.retrofit.RetrofitClient.env_type
import com.ajgames.app.session.MySession
import androidx.appcompat.app.AlertDialog
import com.google.android.material.bottomsheet.BottomSheetDialog
import com.goodiebag.pinview.Pinview
import android.os.CountDownTimer
import android.os.Vibrator
import android.os.VibrationEffect
import android.os.Build
import android.content.Context
import retrofit2.Call
import retrofit2.Callback
import retrofit2.Response
import java.text.SimpleDateFormat
import java.util.Date
import java.util.Locale

class FundWithdraw : AppCompatActivity() {
    lateinit var userback: ImageView
    lateinit var walletbalance: TextView
    lateinit var timingstv: TextView
    lateinit var with_Point_value: EditText
    lateinit var withdrawNumberEd: EditText
    lateinit var minAmountTv: TextView
    private lateinit var methodToggle: MaterialButtonToggleGroup
    private lateinit var methodPaytm: MaterialButton
    private lateinit var methodPhonepe: MaterialButton
    private lateinit var methodGpay: MaterialButton
    lateinit var submitButton: Button
    lateinit var recyclerView: RecyclerView
    lateinit var last_request_status: String
    lateinit var Min_Withdraw: String
    lateinit var Max_Withdraw: String
    lateinit var Withdraw_status: String
    var minwithdrawamt: String = "0"
    var maxwithdrawamt: String = "0"
    lateinit var progressBar: RelativeLayout
    lateinit var app_key: AppKeyHolderClass
    lateinit var session: MySession
    lateinit var addfunds: Spinner
    var adapterarrylist: ArrayList<WithdrawTransHistoryDataHolder> = ArrayList()
    val categories: MutableList<String> = ArrayList() // legacy spinner data (hidden)

    private var paytmNumber: String = ""
    private var phonepeNumber: String = ""
    private var gpayNumber: String = ""
    private var selectedPaymentMethod: String = "" // "1"=Paytm, "2"=GPay, "3"=PhonePe

    var withdraw_open_time = ""
    var withdraw_close_time = ""
    var withdraw_open_time_evening = ""
    var withdraw_close_time_evening = ""
    private var otpMain: String = ""
    private lateinit var walletOtp: TextView
    private var phonenumerget: String = ""

    override fun onCreate(savedInstanceState: Bundle?) {
        requestWindowFeature(Window.FEATURE_NO_TITLE)
        supportActionBar?.hide()
        super.onCreate(savedInstanceState)
        setContentView(R.layout.activity_fund_withdraw)

        Min_Withdraw = intent.getStringExtra("min_withdraw").toString()
        Max_Withdraw = intent.getStringExtra("max_withdraw").toString()
        Withdraw_status = intent.getStringExtra("withdraw_status").toString()
        maxwithdrawamt = Max_Withdraw

        initValues()

        userback.setOnClickListener {
            onBackPressed()
        }

        submitButton.setOnClickListener(View.OnClickListener {
            Retrofitwithdrawhistoryinside()

            if (selectedPaymentMethod.isBlank()) {
                showTopSnack("Please select a payment method!")
                return@OnClickListener
            }

            val with_point = with_Point_value.text.toString()
            if (with_point.isEmpty()) {
                with_Point_value.error = "Enter values!"
                return@OnClickListener
            }

            val withdrawNumber = withdrawNumberEd.text.toString().trim()
            if (withdrawNumber.isEmpty()) {
                withdrawNumberEd.error = "Enter withdraw number!"
                return@OnClickListener
            }

            if (withdrawNumber.length != 10) {
                withdrawNumberEd.error = "Invalid number!"
                return@OnClickListener
            }

            var cast_with_point: Int = 0
            cast_with_point = with_point.toInt()
            var cast_min_balance: Int = 0
            cast_min_balance = minwithdrawamt.toIntOrNull() ?: 0
            val cast_max_balance: Int = maxwithdrawamt.toIntOrNull() ?: 0
            val temp = walletbalance.text.toString().replace("\u20B9 ", "")
            var cast_wallet_balance: Int = 0
            cast_wallet_balance = temp.toInt()

            Log.d("withdrawwww", "onCreate: $Withdraw_status")

            // Time Validation
            val inMorning = isCurrentTimeBetween(withdraw_open_time, withdraw_close_time)
            val inEvening = isCurrentTimeBetween(withdraw_open_time_evening, withdraw_close_time_evening)

            if (!inMorning && !inEvening) {
                var msg = "You can withdraw only between $withdraw_open_time - $withdraw_close_time"
                if (withdraw_open_time_evening.isNotEmpty() && withdraw_close_time_evening.isNotEmpty()) {
                    msg += " & $withdraw_open_time_evening - $withdraw_close_time_evening"
                }
                showTopSnack(msg)
                return@OnClickListener
            }

            if (Withdraw_status.equals("1")) {
                if (cast_with_point <= cast_wallet_balance) { //amount should less then account balance

                    if (cast_with_point < cast_min_balance) { //amount should greater then min balance
                        showTopSnack("Min Amount $cast_min_balance")

                    } else {

                        if (last_request_status.equals("0")) {
                            showTopSnack("Previous Request Pending!")

                        } else {
                            if (cast_max_balance > 0 && cast_with_point > cast_max_balance) {
                                showTopSnack("Max Amount $cast_max_balance")
                            } else {
                                phonenumerget = withdrawNumber
                                // Check if the number is already linked
                                val linkedNumber = when (selectedPaymentMethod) {
                                    "1" -> paytmNumber
                                    "2" -> phonepeNumber
                                    "3" -> gpayNumber
                                    else -> ""
                                }

                                if (phonenumerget == linkedNumber) {
                                    // Directly proceed to withdrawal
                                    RetrofitWithdrowfund()
                                } else {
                                    // Trigger OTP to link/update number
                                    showBottomSheet(selectedPaymentMethod.toInt())
                                }
                            }
                        }

                    }

                } else {
                    showTopSnack("Should be less than wallet balance:$cast_wallet_balance")
                }
            }
            else {
                var msg = "You can withdraw only between $withdraw_open_time - $withdraw_close_time"
                if (withdraw_open_time_evening.isNotEmpty() && withdraw_close_time_evening.isNotEmpty()) {
                    msg += " & $withdraw_open_time_evening - $withdraw_close_time_evening"
                }
                showTopSnack(msg)
            }
        })
    }

    override fun onResume() {
        Retrofitwithdrawhistory()
        retrofitCheckWithdrawCondition()
        super.onResume()
    }

    private fun initValues() {
        userback = findViewById(R.id.userbackbut)
        progressBar = findViewById(R.id.progressbar2)
        session = MySession(applicationContext)
        addfunds = findViewById(R.id.addfund_addmethod)
        walletbalance = findViewById(R.id.updatedbalancetxt)
        submitButton = findViewById(R.id.user_submit_Button)
        recyclerView = findViewById(R.id.withdraw_Fund_recyclerview)
        timingstv = findViewById(R.id.timingstv)

        with_Point_value = findViewById(R.id.withdraw_pointsvalue)
        withdrawNumberEd = findViewById(R.id.withdraw_number)
        methodToggle = findViewById(R.id.withdraw_method_toggle)
        methodPaytm = findViewById(R.id.withdraw_method_paytm)
        methodPhonepe = findViewById(R.id.withdraw_method_phonepe)
        methodGpay = findViewById(R.id.withdraw_method_gpay)

        val llm = LinearLayoutManager(this)
        llm.orientation = LinearLayoutManager.VERTICAL
        recyclerView.layoutManager = llm

        methodToggle.addOnButtonCheckedListener { _, checkedId, isChecked ->
            if (isChecked) {
                when (checkedId) {
                    R.id.withdraw_method_paytm -> {
                        selectedPaymentMethod = "1"
                    }
                    R.id.withdraw_method_phonepe -> {
                        selectedPaymentMethod = "2"
                    }
                    R.id.withdraw_method_gpay -> {
                        selectedPaymentMethod = "3"
                    }
                }
            }
        }

        Retrofitwithdrawhistory()
        retrofitCheckWithdrawCondition()
    }

    // --- Added Missing Function ---
    private fun showTopSnack(message: String) {
        val snackbar = Snackbar.make(
            findViewById(android.R.id.content),
            message,
            Snackbar.LENGTH_LONG
        )
        val view = snackbar.view
        val params = view.layoutParams as FrameLayout.LayoutParams
        params.gravity = Gravity.TOP or Gravity.CENTER_HORIZONTAL
        view.layoutParams = params
        snackbar.setBackgroundTint(Color.RED)
        snackbar.show()
    }
    // ----------------------------

    private fun retrofitCheckWithdrawCondition() {
        categories.clear()
        myHideShowProgress(true)
        val jsonvalues = JsonObject()
        jsonvalues.addProperty("app_key", AppKeyHolderClass().getAppKey())
        jsonvalues.addProperty("env_type", env_type)
        jsonvalues.addProperty("unique_token", session.getSession_userid())
        RetrofitClient.service.PaymentmethodListAPI(jsonvalues)
            .enqueue(object : Callback<JsonObject> {
                override fun onResponse(
                    call: Call<JsonObject>, response: Response<JsonObject>
                ) {
                    if (response.isSuccessful) {
                        categories.clear()

                        val status = response.body()?.get("status").toString().replace("\"", "")
                        val minWithdrawal =
                            response.body()?.get("min_amt").toString().replace("\"", "")
                        minwithdrawamt = minWithdrawal

                        if (status == "true") {
                            var jsonObject = JsonObject()
                            val jsonArray = response.body()?.getAsJsonArray("result")!!
                            var i = 0
                            while (i < jsonArray.size()) {
                                jsonObject = jsonArray[i] as JsonObject
                                ++i
                                val type = jsonObject.get("type").toString().replace("\"", "")
                                val phone_value =
                                    jsonObject.get("value").toString().replace("\"", "")
                                jsonObject.get("name").toString().replace("\"", "")

                                if (type == "2") {
                                    paytmNumber = phone_value
                                }
                                if (type == "3") {
                                    phonepeNumber = phone_value
                                }
                                if (type == "4") {
                                    gpayNumber = phone_value
                                }
                            }

                            // Auto-select first available if none selected
                            if (selectedPaymentMethod.isEmpty()) {
                                if (paytmNumber.isNotEmpty()) {
                                    methodToggle.check(R.id.withdraw_method_paytm)
                                } else if (phonepeNumber.isNotEmpty()) {
                                    methodToggle.check(R.id.withdraw_method_phonepe)
                                } else if (gpayNumber.isNotEmpty()) {
                                    methodToggle.check(R.id.withdraw_method_gpay)
                                }
                            }

                            addSpinnerdata()
                            myHideShowProgress(false)
                        } else {
                            myHideShowProgress(false)
                        }

                    }

                }

                override fun onFailure(call: Call<JsonObject>, t: Throwable) {
                    Toast.makeText(
                        applicationContext, "Unable to Connect to Internet", Toast.LENGTH_LONG
                    ).show()
                    myHideShowProgress(false)


                }
            })
    }

    private fun RetrofitWithdrowfund() {
        val withdrountamount = with_Point_value.text.toString()
        val withdrawNumber = withdrawNumberEd.text.toString().trim()
        with_Point_value.text.clear()
        myHideShowProgress(true)
        val jsonvalues = JsonObject()
        jsonvalues.addProperty("app_key", AppKeyHolderClass().getAppKey())
        jsonvalues.addProperty("env_type", env_type)
        jsonvalues.addProperty("unique_token", session.getSession_userid())
        jsonvalues.addProperty("request_amount", withdrountamount)
        jsonvalues.addProperty("payment_method", selectedPaymentMethod)
        
        // Add the specific phone number field as required by backend
        when (selectedPaymentMethod) {
            "1" -> jsonvalues.addProperty("paytm_number", withdrawNumber)
            "2" -> jsonvalues.addProperty("phone_pay_number", withdrawNumber)
            "3" -> jsonvalues.addProperty("google_pay_number", withdrawNumber)
        }

        RetrofitClient.service.WithdrowFundRequest(jsonvalues)
            .enqueue(object : Callback<JsonObject> {
                @SuppressLint("SetTextI18n")
                override fun onResponse(
                    call: Call<JsonObject>, response: Response<JsonObject>
                ) {
                    if (response.isSuccessful) {
                        val status =
                            response.body()?.get("status").toString().replace("\"", "")
                        val msg = response.body()?.get("msg").toString().replace("\"", "")

                        if (status == "true") {
                            val withcon = withdrountamount
                            val withcast: Int = withcon.toInt()
                            val temp = walletbalance.text.toString().replace("\u20B9 ", "")
                            var castWalletBalance: Int = temp.toInt()
                            castWalletBalance -= withcast
                            walletbalance.text = "\u20B9 $castWalletBalance"

                            Snackbar.make(
                                findViewById(android.R.id.content), msg, Snackbar.LENGTH_LONG
                            ).show()

                        } else {
                            Snackbar.make(
                                findViewById(android.R.id.content), msg, Snackbar.LENGTH_LONG
                            ).show()

                        }

                    }
                    onResume()
                    myHideShowProgress(false)
                }

                override fun onFailure(call: Call<JsonObject>, t: Throwable) {
                    Snackbar.make(
                        findViewById(android.R.id.content),
                        "Unable to Connect to Internet",
                        Snackbar.LENGTH_LONG
                    ).show()
                    onResume()
                    myHideShowProgress(false)
                }
            })
    }

    private fun myHideShowProgress(check: Boolean) {
        if (check) {
            progressBar.visibility = View.VISIBLE
            window.setFlags(
                WindowManager.LayoutParams.FLAG_NOT_TOUCHABLE,
                WindowManager.LayoutParams.FLAG_NOT_TOUCHABLE
            )
        } else {
            progressBar.visibility = View.GONE
            window.clearFlags(WindowManager.LayoutParams.FLAG_NOT_TOUCHABLE)
        }
    }

    private fun Retrofitwithdrawhistory() {
        adapterarrylist.clear()
        myHideShowProgress(true)
        val jsonvalues = JsonObject()
        jsonvalues.addProperty("app_key", AppKeyHolderClass().getAppKey())
        jsonvalues.addProperty("env_type", env_type)
        jsonvalues.addProperty("unique_token", session.getSession_userid())

        RetrofitClient.service.WithdrowTransactionHistory(jsonvalues)
            .enqueue(object : Callback<JsonObject> {
                override fun onResponse(
                    call: Call<JsonObject>, response: Response<JsonObject>
                ) {
                    adapterarrylist.clear()
                    if (response.isSuccessful) {
                        Log.d("DEBUG_WITHDRAW_RESP", "Response: " + response.body().toString())
                        val status = response.body()?.get("status").toString().replace(
                            "\"", "")


                        val opentime =
                            response.body()?.get("withdraw_open_time").toString().replace(
                                "\"", "")
                        withdraw_open_time = opentime

                        val closetime =
                            response.body()?.get("withdraw_close_time").toString().replace(
                                "\"", "")
                        withdraw_close_time = closetime

                        val opentimeEvening =
                            response.body()?.get("withdraw_open_time_evening")?.toString()?.replace(
                                "\"", "") ?: ""
                        withdraw_open_time_evening = opentimeEvening

                        val closetimeEvening =
                            response.body()?.get("withdraw_close_time_evening")?.toString()?.replace(
                                "\"", "") ?: ""
                        withdraw_close_time_evening = closetimeEvening
                        
                        var timingsText = "Morning: $withdraw_open_time - $withdraw_close_time"
                        if (withdraw_open_time_evening.isNotEmpty() && withdraw_close_time_evening.isNotEmpty()) {
                            timingsText += "\nEvening: $withdraw_open_time_evening - $withdraw_close_time_evening"
                        }
                        timingstv.text = timingsText

                        val msg = response.body()?.get("msg").toString().replace(
                            "\"", "")
                        val last_request_stat =
                            response.body()?.get("last_request_status").toString()
                                .replace("\"", "")
                        last_request_status = last_request_stat

                        val walletamt =
                            response.body()?.get("wallet_amt").toString().replace("\"", "")
                        walletbalance.text = "\u20B9 $walletamt"
                        if (status.equals("true")) {

                            var gameObject: JsonObject
                            val gamerateArrayObject =
                                response.body()?.getAsJsonArray("withdrawdata")!!

                            var i = 0
                            while (i < gamerateArrayObject.size()) {
                                gameObject = gamerateArrayObject[i] as JsonObject
                                i++
                                val request_no =
                                    gameObject.get("request_number").toString().replace("\"", "")
                                val request_amount =
                                    gameObject.get("request_amount").toString().replace("\"", "")
                                val request_status =
                                    gameObject.get("request_status").toString().replace("\"", "")
                                val payment_method =
                                    gameObject.get("payment_method").toString().replace("\"", "")
                                val insert_date =
                                    gameObject.get("insert_date").toString().replace("\"", "")
                                val remark = gameObject.get("remark").toString().replace("\"", "")
                                val paymetrecept =
                                    gameObject.get("payment_receipt").toString().replace("\"", "")

                                adapterarrylist.add(
                                    WithdrawTransHistoryDataHolder(
                                        request_no,
                                        request_amount,
                                        request_status,
                                        payment_method,
                                        remark,
                                        insert_date,
                                        paymetrecept
                                    )
                                )
                            }

                            val adaptercalling = WithdrawTransHistoryRecyclerAdapter(
                                applicationContext, adapterarrylist
                            )
                            recyclerView.adapter = adaptercalling
                            myHideShowProgress(false)
                        } else {
                            Snackbar.make(
                                findViewById(android.R.id.content), msg, Snackbar.LENGTH_LONG
                            ).show()
                        }
                    }
                }

                override fun onFailure(call: Call<JsonObject>, t: Throwable) {
                    Toast.makeText(
                        applicationContext, "Unable to Connect to Internet", Toast.LENGTH_LONG
                    ).show()
                    myHideShowProgress(false)
                }
            })
    }

    private fun Retrofitwithdrawhistoryinside() {
        val jsonvalues = JsonObject()
        jsonvalues.addProperty("app_key", AppKeyHolderClass().getAppKey())
        jsonvalues.addProperty("env_type", env_type)
        jsonvalues.addProperty("unique_token", session.getSession_userid())

        RetrofitClient.service.WithdrowTransactionHistory(jsonvalues)
            .enqueue(object : Callback<JsonObject> {
                override fun onResponse(
                    call: Call<JsonObject>, response: Response<JsonObject>
                ) {
                    if (response.isSuccessful) {
                        val last_request_stat =
                            response.body()?.get("last_request_status").toString()
                                .replace("\"", "")
                        last_request_status = last_request_stat

                        val walletamt =
                            response.body()?.get("wallet_amt").toString().replace("\"", "")
                        walletbalance.text = "\u20B9 $walletamt"
                    }

                }
                override fun onFailure(call: Call<JsonObject>, t: Throwable) {
                }
            })
    }

    fun addSpinnerdata() {
        val dataAdapter = ArrayAdapter(this, R.layout.custom_spinner, categories)
        dataAdapter.setDropDownViewResource(android.R.layout.simple_spinner_dropdown_item)
        addfunds.adapter = dataAdapter
    }

    fun showBottomSheet(calling: Int) {
        retrofitOtpSend()
        val bottomSheet = BottomSheetDialog(this)
        bottomSheet.setContentView(R.layout.bottom_sheet_layout)
        bottomSheet.dismissWithAnimation = true
        bottomSheet.setCanceledOnTouchOutside(false)
        val goBT: Button? = bottomSheet.findViewById(R.id.Otp_Go)
        val timerTV: TextView? = bottomSheet.findViewById(R.id.OtpTimer)
        walletOtp= bottomSheet.findViewById(R.id.otpText)!!
        val phoneNumber: TextView? = bottomSheet.findViewById(R.id.OtpNumber)
        val resendOtpTV: TextView? = bottomSheet.findViewById(R.id.resendOTP)
        val pinview: Pinview? = bottomSheet.findViewById(R.id.pinview)
        walletOtp.text =otpMain
        object : CountDownTimer(31000, 1000) {
            override fun onTick(millisUntilFinished: Long) {
                timerTV?.text = (millisUntilFinished / 1000).toString() + " Second"
            }

            override fun onFinish() {
                timerTV?.setTextColor(Color.BLACK)
                timerTV?.text = "Time Out"
                resendOtpTV?.visibility = View.VISIBLE
            }

        }.start()
        var Invalid_Pin_Counter: Int = 5
        val userphone = session.getSession_usermobile()
        val subNumber = userphone.substring(6, userphone.length)
        phoneNumber?.text = "XXXXXX" + subNumber
        resendOtpTV?.setOnClickListener {
            resendOtpTV.visibility = View.INVISIBLE
            object : CountDownTimer(31000, 1000) {
                override fun onTick(millisUntilFinished: Long) {
                    timerTV?.text = (millisUntilFinished / 1000).toString() + " Second"
                }

                override fun onFinish() {
                    timerTV?.setTextColor(Color.RED)
                    timerTV?.text = "Time Out"
                    resendOtpTV.visibility = View.VISIBLE
                }

            }.start()

            retrofitresendotp()
        }

        pinview?.setPinViewEventListener { pinview, _ ->
            val enteredOtp = pinview.value.toString()
            if (enteredOtp == otpMain) {
                RetrofitAddnumber(phonenumerget, calling.toString())
                bottomSheet.dismiss()
            } else {
                Invalid_Pin_Counter -= 1
                if (Invalid_Pin_Counter != 0) {
                    if (Invalid_Pin_Counter >= 0) {
                        showTopSnack("Invalid OTP \n You have $Invalid_Pin_Counter attempt left")
                        vibrate()
                    }
                }
            }
            if (Invalid_Pin_Counter == 0) {
                showTopSnack("Sorry, you have exceeded the maximum number of attempts")
                vibrate()
                Handler().postDelayed({
                    bottomSheet.dismiss()
                }, 2000)
            }
            pinview.clearValue()
        }

        goBT?.setOnClickListener {
            val codeentered = pinview?.value
            if (codeentered.equals(otpMain)) {
                RetrofitAddnumber(phonenumerget, calling.toString())
                bottomSheet.dismiss()
            } else {
                showTopSnack("Invalid OTP!")
            }
        }
        bottomSheet.show()
    }

    private fun retrofitresendotp() {
        myHideShowProgress(true)
        val jsonvalues = JsonObject()
        jsonvalues.addProperty("app_key", AppKeyHolderClass().getAppKey())
        jsonvalues.addProperty("env_type", env_type)
        jsonvalues.addProperty("mobile", session.getSession_usermobile())

        RetrofitClient.service.otpresent(jsonvalues).enqueue(object : Callback<JsonObject> {
            override fun onResponse(call: Call<JsonObject>, response: Response<JsonObject>) {
                if (response.isSuccessful) {
                    val status = response.body()?.get("status").toString().replace("\"", "")
                    val newotp = response.body()?.get("otp").toString().replace("\"", "")
                    if (status.equals("true")) {
                        otpMain = newotp
                        walletOtp.text = newotp
                        myHideShowProgress(false)
                    } else {
                        myHideShowProgress(false)
                    }
                }
            }
            override fun onFailure(call: Call<JsonObject>, t: Throwable) {
                myHideShowProgress(false)
            }
        })
    }

    private fun retrofitOtpSend() {
        val jsonvalues = JsonObject()
        jsonvalues.addProperty("app_key", AppKeyHolderClass().getAppKey())
        jsonvalues.addProperty("env_type", env_type)
        jsonvalues.addProperty("mobile", session.getSession_usermobile())

        RetrofitClient.service.otpresent(jsonvalues).enqueue(object : Callback<JsonObject> {
            override fun onResponse(call: Call<JsonObject>, response: Response<JsonObject>) {
                if (response.isSuccessful && response.body() != null) {
                    val status = response.body()!!.get("status")?.asString ?: "false"
                    val newotp = response.body()!!.get("otp")?.asString ?: ""
                    if (status == "true") {
                        otpMain = newotp
                        if (::walletOtp.isInitialized) walletOtp.text = newotp
                    }
                }
            }
            override fun onFailure(call: Call<JsonObject>, t: Throwable) {}
        })
    }

    private fun vibrate() {
        val vibrator = getSystemService(Context.VIBRATOR_SERVICE) as Vibrator
        if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.O) {
            vibrator.vibrate(VibrationEffect.createOneShot(200, VibrationEffect.DEFAULT_AMPLITUDE))
        } else {
            vibrator.vibrate(200)
        }
    }

    private fun RetrofitAddnumber(phonenumerget: String, upi_type: String) {
        myHideShowProgress(true)
        val jsonvalues = JsonObject()
        jsonvalues.addProperty("app_key", AppKeyHolderClass().getAppKey())
        jsonvalues.addProperty("env_type", env_type)
        jsonvalues.addProperty("unique_token", session.getSession_userid())
        jsonvalues.addProperty("upi_type", upi_type)
        if (upi_type == "1") {
            jsonvalues.addProperty("paytm_no", phonenumerget)
            jsonvalues.addProperty("google_pay_no", "")
            jsonvalues.addProperty("phon_pay_no", "")
        } else if (upi_type == "2") {
            jsonvalues.addProperty("paytm_no", "")
            jsonvalues.addProperty("google_pay_no", "")
            jsonvalues.addProperty("phon_pay_no", phonenumerget)
        } else {
            jsonvalues.addProperty("paytm_no", "")
            jsonvalues.addProperty("google_pay_no", phonenumerget)
            jsonvalues.addProperty("phon_pay_no", "")
        }
        RetrofitClient.service.AddusernumberAPI(jsonvalues).enqueue(object : Callback<JsonObject> {
            override fun onResponse(call: Call<JsonObject>, response: Response<JsonObject>) {
                if (response.isSuccessful) {
                    val status = response.body()?.get("status").toString().replace("\"", "")
                    if (status.equals("true")) {
                        // After linking number, proceed to withdraw
                        RetrofitWithdrowfund()
                    }
                }
                myHideShowProgress(false)
            }
            override fun onFailure(call: Call<JsonObject>, t: Throwable) {
                myHideShowProgress(false)
            }
        })
    }

    private fun isCurrentTimeBetween(startTimeStr: String, endTimeStr: String): Boolean {
        if (startTimeStr.isEmpty() || endTimeStr.isEmpty()) return false
        try {
            val sdf = SimpleDateFormat("hh:mm a", Locale.US)
            val now = Date()
            val start = sdf.parse(startTimeStr)
            val end = sdf.parse(endTimeStr)
            val current = sdf.parse(sdf.format(now))

            return current != null && start != null && end != null &&
                    (!current.before(start) && !current.after(end))
        } catch (e: Exception) {
            e.printStackTrace()
            return false
        }
    }

}