package com.ajgames.app.addTranfer

import android.content.res.ColorStateList
import android.annotation.SuppressLint
import android.app.Activity
import android.content.Context
import android.content.Intent
import android.graphics.Color
import android.net.ConnectivityManager
import android.net.Uri
import android.os.Build
import androidx.appcompat.app.AppCompatActivity
import android.os.Bundle
import android.view.Gravity
import android.view.View
import android.view.Window
import android.view.WindowManager
import android.widget.*
import androidx.annotation.RequiresApi
import androidx.recyclerview.widget.LinearLayoutManager
import androidx.recyclerview.widget.RecyclerView
import androidx.swiperefreshlayout.widget.SwipeRefreshLayout
import com.ajgames.app.AdapterSare.AddFundHistoryAdapter
import com.ajgames.app.DataHolder.AddFundHistoryDataholder
import com.ajgames.app.retrofit.RetrofitClient
import com.ajgames.app.session.MySession
import com.google.android.material.snackbar.Snackbar
import com.google.gson.JsonObject
import com.google.android.material.bottomsheet.BottomSheetDialog
import com.ajgames.app.R
import com.ajgames.app.retrofit.AppKeyHolderClass
import com.ajgames.app.retrofit.RetrofitClient.env_type
import retrofit2.Call
import retrofit2.Callback
import retrofit2.Response

class FundAdd : AppCompatActivity() {
    lateinit var userback: ImageView
    lateinit var progressBar: RelativeLayout
    lateinit var app_key: AppKeyHolderClass
    lateinit var session: MySession
    lateinit var Ac_holder_name: String
    lateinit var recyclerView: RecyclerView
    lateinit var proceedButton: Button
    lateinit var My_Random_Refrence_number: String
    lateinit var Account_number: String
    lateinit var Upi_payment_id: String
    lateinit var points_ED: EditText
    lateinit var balanceValue: TextView
    lateinit var Google_upi_payment_id: String
    lateinit var Phonepay_upi_payment_id: String
    lateinit var Min_amt: String
    lateinit var Account_Holder_Name: String
    lateinit var Transaction_Amount: String
    lateinit var swipeRefreshLayout: SwipeRefreshLayout
    var adapterarrylist: ArrayList<AddFundHistoryDataholder> = ArrayList()
    lateinit var Max_amt: String

    private lateinit var amount100: View
    private lateinit var amount200: View
    private lateinit var amount500: View
    private lateinit var amount1000: View

    val GOOGLE_PAY_PACKAGE_NAME = "com.google.android.apps.nbu.paisa.user"
    val PHONEPE_PACKAGE_NAME = "com.phonepe.app"

    val GOOGLE_PAY_REQUEST_CODE = 14574
    val Phonepe_REQUEST_CODE = 65454
    val Other_REQUEST_CODE = 58595
    val PAYMENT_WEBVIEW_REQUEST_CODE = 9999

    override fun onCreate(savedInstanceState: Bundle?) {
        requestWindowFeature(Window.FEATURE_NO_TITLE)
        supportActionBar?.hide()
        super.onCreate(savedInstanceState)
        setContentView(R.layout.activity_fund_add)
        initvalues()

        swipeRefreshLayout.setOnRefreshListener {
            RetrofitAddedfundhistory()
            swipeRefreshLayout.isRefreshing = false
        }

        proceedButton.setOnClickListener(View.OnClickListener {
            if (points_ED.text.isEmpty()) {
                points_ED.error = "Enter Amount"
                return@OnClickListener
            }
            val getpoints = points_ED.text.toString()

            val cast_point: Long = getpoints.toLong()
            val cast_min_amount: Long = Min_amt.toLong()
            val cast_max_amount: Long = Max_amt.toLong()

            if (cast_point >= cast_min_amount) {
                if (cast_point <= cast_max_amount) {
                    Transaction_Amount = getpoints
                    // Call the new fund request API
                    callFundRequestAddApi(getpoints)


                } else {
                    val snack2 = Snackbar.make(
                        findViewById(android.R.id.content),
                        "Should be less than maximum amount $Max_amt",
                        Snackbar.LENGTH_LONG)
                    val view: View = snack2.view
                    val params = view.layoutParams as FrameLayout.LayoutParams
                    params.gravity = Gravity.CENTER_HORIZONTAL or Gravity.TOP
                    view.layoutParams = params
                    snack2.setBackgroundTint(Color.RED)
                    snack2.show()
                }

            } else {
                val snack2 = Snackbar.make(
                    findViewById(android.R.id.content),
                    "Should be greater than minimum amount $Min_amt",
                    Snackbar.LENGTH_LONG)
                val view: View = snack2.view
                val params = view.layoutParams as FrameLayout.LayoutParams
                params.gravity = Gravity.CENTER_HORIZONTAL or Gravity.TOP
                view.layoutParams = params
                snack2.setBackgroundTint(Color.RED)
                snack2.show()
            }
        })

        userback.setOnClickListener {
            onBackPressed()
        }

        handleIntent(intent)
    }

    override fun onNewIntent(intent: Intent?) {
        super.onNewIntent(intent)
        setIntent(intent)
        handleIntent(intent)
    }

    private fun handleIntent(intent: Intent?) {
        val data: Uri? = intent?.data
        if (data != null && data.scheme == "winnermatka" && data.host == "payment-success") {
            val snack2 = Snackbar.make(
                findViewById(android.R.id.content),
                "Deposit request submitted! Waiting for Admin approval...",
                Snackbar.LENGTH_LONG
            )
            val view: View = snack2.view
            val params = view.layoutParams as FrameLayout.LayoutParams
            params.gravity = Gravity.CENTER_HORIZONTAL or Gravity.TOP
            view.layoutParams = params
            snack2.setBackgroundTint(Color.GREEN)
            snack2.show()

            // Refresh balance and history
            retrofitRefreshAmt()
            RetrofitAddedfundhistory()
        }
    }


    override fun onResume() {
        RetrofitAddedfundhistory()
        retrofitRefreshAmt()
        super.onResume()
    }

    private fun initvalues() {
        userback = findViewById(R.id.userbackbut)
        progressBar = findViewById(R.id.progressbar2)
        session = MySession(applicationContext)
        proceedButton = findViewById(R.id.user_proceed_Button)
        points_ED = findViewById(R.id.addfund_apppoints)
        balanceValue = findViewById(R.id.fundadd_balance_value)
        amount100 = findViewById(R.id.fundadd_amount_100)
        amount200 = findViewById(R.id.fundadd_amount_200)
        amount500 = findViewById(R.id.fundadd_amount_500)
        amount1000 = findViewById(R.id.fundadd_amount_1000)

        swipeRefreshLayout = findViewById(R.id.addfund_swiprefresh)
        recyclerView = findViewById(R.id.Add_Fund_recyclerview)
        val llm = LinearLayoutManager(this)
        llm.orientation = LinearLayoutManager.VERTICAL
        recyclerView.layoutManager = llm


        // Quick amount buttons
        amount100.setOnClickListener { points_ED.setText("100") }
        amount200.setOnClickListener { points_ED.setText("200") }
        amount500.setOnClickListener { points_ED.setText("500") }
        amount1000.setOnClickListener { points_ED.setText("1000") }

        retrofitGetAdminDetais()
        RetrofitGetpaymentList()
        RetrofitAddedfundhistory()
        retrofitRefreshAmt()
    }


    private fun retrofitGetAdminDetais() {
        myHideShowProgress(true)
        val jsonvalues = JsonObject()
        jsonvalues.addProperty("app_key", AppKeyHolderClass().getAppKey())
        jsonvalues.addProperty("env_type", env_type)
        jsonvalues.addProperty("unique_token", session.getSession_userid())

        RetrofitClient.service.AddfundbankdetailsApi(jsonvalues).enqueue(
            object : Callback<JsonObject> {
                override fun onResponse(
                    call: Call<JsonObject>,
                    response: Response<JsonObject>) {
                    if (response.isSuccessful) {
                        val status =
                            response.body()?.get("status").toString().replace("\"", "")
                        response.body()?.get("msg").toString().replace("\"", "")

                        if (status.equals("true")) {
                            val paymentdetailarray =
                                response.body()?.getAsJsonArray("bank_details")
                            val itemsjsonobject: JsonObject
                            itemsjsonobject = paymentdetailarray?.get(0) as JsonObject
                            val ac_holder_name =
                                itemsjsonobject.get("ac_holder_name").toString().replace("\"", "")
                            val account_number =
                                itemsjsonobject.get("account_number").toString().replace("\"", "")
                            val upi_payment_id =
                                itemsjsonobject.get("upi_payment_id").toString().replace("\"", "")
                            val google_upi_payment_id =
                                itemsjsonobject.get("google_upi_payment_id").toString()
                                    .replace("\"", "")
                            val phonepay_upi_payment_id =
                                itemsjsonobject.get("phonepay_upi_payment_id").toString()
                                    .replace("\"", "")
                            Ac_holder_name = ac_holder_name
                            Account_number = account_number
                            Upi_payment_id = upi_payment_id
                            Google_upi_payment_id = google_upi_payment_id
                            Phonepay_upi_payment_id = phonepay_upi_payment_id
                            Account_Holder_Name = ac_holder_name

                            myHideShowProgress(false)
                        } else {
                            myHideShowProgress(false)
                        }
                    }
                }

                override fun onFailure(call: Call<JsonObject>, t: Throwable) {
                    Toast.makeText(
                        applicationContext,
                        "Unable to Connect to Internet",
                        Toast.LENGTH_LONG
                    ).show()
                    myHideShowProgress(false)
                }
            })

    }

    private fun callFundRequestAddApi(amount: String) {
        myHideShowProgress(true)
        val jsonvalues = JsonObject()
        jsonvalues.addProperty("app_key", AppKeyHolderClass().getAppKey())
        jsonvalues.addProperty("env_type", env_type)
        jsonvalues.addProperty("unique_token", session.getSession_userid())
        jsonvalues.addProperty("request_amount", amount.toInt())

        RetrofitClient.service.Addfund_request_add_Api(jsonvalues).enqueue(
            object : Callback<JsonObject> {
                override fun onResponse(
                    call: Call<JsonObject>,
                    response: Response<JsonObject>
                ) {
                    if (response.isSuccessful) {
                        val status = response.body()?.get("status").toString().replace("\"", "")
                        val msg = response.body()?.get("msg").toString().replace("\"", "")
                        
                        if (status.equals("true")) {
                            val fundRequestId = response.body()?.get("fund_request_id").toString().replace("\"", "")
                            val requestNumber = response.body()?.get("request_number").toString().replace("\"", "")
                            val paymentUrl = response.body()?.get("payment_url").toString().replace("\"", "")
                            
                            val fullResponse = response.body()?.getAsJsonObject("full_response")
                            val data = fullResponse?.getAsJsonObject("data")
                            val upiIntent = data?.getAsJsonObject("upi_intent")

                            // Show UPI Intent Selection BottomSheet
                            if (paymentUrl.isNotEmpty() && paymentUrl != "null") {
                                val intent = Intent(applicationContext, com.ajgames.app.web.PaymentWebViewActivity::class.java)
                                intent.putExtra("web_url", paymentUrl)
                                startActivityForResult(intent, PAYMENT_WEBVIEW_REQUEST_CODE)
                            } else {
                                Toast.makeText(applicationContext, "Payment URL not available", Toast.LENGTH_SHORT).show()
                            }
                        } else {
                            val snack2 = Snackbar.make(
                                findViewById(android.R.id.content),
                                msg,
                                Snackbar.LENGTH_LONG
                            )
                            val view: View = snack2.view
                            val params = view.layoutParams as FrameLayout.LayoutParams
                            params.gravity = Gravity.CENTER_HORIZONTAL or Gravity.TOP
                            view.layoutParams = params
                            snack2.setBackgroundTint(Color.RED)
                            snack2.show()
                        }
                        myHideShowProgress(false)
                    }
                }

                override fun onFailure(call: Call<JsonObject>, t: Throwable) {
                    Toast.makeText(
                        applicationContext,
                        "Unable to Connect to Internet",
                        Toast.LENGTH_LONG
                    ).show()
                    myHideShowProgress(false)
                }
            })
    }

    private fun RetrofitGetpaymentList() {

        myHideShowProgress(true)
        val jsonvalues = JsonObject()
        jsonvalues.addProperty("app_key", AppKeyHolderClass().getAppKey())
        jsonvalues.addProperty("env_type", env_type)
        jsonvalues.addProperty("unique_token", session.getSession_userid())

        RetrofitClient.service.Addfund_lastfundrequest_Api(jsonvalues).enqueue(
            object : Callback<JsonObject> {
                @RequiresApi(Build.VERSION_CODES.M)
                @SuppressLint("LongLogTag")
                override fun onResponse(
                    call: Call<JsonObject>,
                    response: Response<JsonObject>) {
                    if (response.isSuccessful) {
                        val min_amt =
                            response.body()?.get("min_amt").toString().replace("\"", "")
                        val max_amt =
                            response.body()?.get("max_amt").toString().replace("\"", "")
                        val status =
                            response.body()?.get("status").toString().replace("\"", "")

                        if (status.equals("true")) {
                            val paymentdetailarray =
                                response.body()?.getAsJsonArray("last_req_detail")
                            var itemsjsonobject = JsonObject()
                            itemsjsonobject = paymentdetailarray?.get(0) as JsonObject
                        }
                        Min_amt = min_amt
                        Max_amt = max_amt
                        myHideShowProgress(false)
                    }
                }
                override fun onFailure(call: Call<JsonObject>, t: Throwable) {
                    Toast.makeText(
                        applicationContext,
                        "Unable to Connect to Internet",
                        Toast.LENGTH_LONG
                    ).show()
                    myHideShowProgress(false)
                }
            })
    }

    private fun RetrofitAddMoneyApicall(
        getAmount: String,
        getTransID: String,
        getTransrefrence: String,
        getGpay: String,
        getPhonepe: String
    ) {
        myHideShowProgress(true)
        val jsonvalues = JsonObject()
        jsonvalues.addProperty("app_key", AppKeyHolderClass().getAppKey())
        jsonvalues.addProperty("env_type", env_type)
        jsonvalues.addProperty("unique_token", session.getSession_userid())
        jsonvalues.addProperty("amount", getAmount)
        jsonvalues.addProperty("txn_id", getTransID)
        jsonvalues.addProperty("txn_ref", getTransrefrence)
        jsonvalues.addProperty("request_amount", getTransID)
        if (getGpay == "1") {
            jsonvalues.addProperty("upigpay", "1")
            jsonvalues.addProperty("upiphonepe", "0")
            jsonvalues.addProperty("otherupi", "0")
        } else if (getPhonepe == "1") {
            jsonvalues.addProperty("upigpay", "0")
            jsonvalues.addProperty("upiphonepe", "1")
            jsonvalues.addProperty("otherupi", "0")
        } else {
            jsonvalues.addProperty("upigpay", "0")
            jsonvalues.addProperty("upiphonepe", "0")
            jsonvalues.addProperty("otherupi", "1")
        }
        RetrofitClient.service.Addfund_fundAdded_Api(jsonvalues).enqueue(
            object : Callback<JsonObject> {
                override fun onResponse(
                    call: Call<JsonObject>,
                    response: Response<JsonObject>
                ) {
                    if (response.isSuccessful) {
                        val messageGet =
                            response.body()?.get("msg").toString().replace("\"", "")
                        val statusGet =
                            response.body()?.get("status").toString().replace("\"", "")

                        if (statusGet.equals("true")) {
                            val snack2 = Snackbar.make(
                                findViewById(android.R.id.content),
                                messageGet,
                                Snackbar.LENGTH_LONG)
                            val view: View = snack2.view
                            val params = view.layoutParams as FrameLayout.LayoutParams
                            params.gravity = Gravity.CENTER_HORIZONTAL or Gravity.TOP
                            view.layoutParams = params
                            snack2.setBackgroundTint(Color.GREEN)
                            snack2.show()

                        } else {
                            val snack2 = Snackbar.make(
                                findViewById(android.R.id.content),
                                messageGet,
                                Snackbar.LENGTH_LONG)
                            val view: View = snack2.view
                            val params = view.layoutParams as FrameLayout.LayoutParams
                            params.gravity = Gravity.CENTER_HORIZONTAL or Gravity.TOP
                            view.layoutParams = params
                            snack2.setBackgroundTint(Color.RED)
                            snack2.show()
                        }
                        points_ED.text.clear()
                        // Legacy RadioGroup code removed from here
                        myHideShowProgress(false)
                    }
                }

                override fun onFailure(call: Call<JsonObject>, t: Throwable) {
                    Toast.makeText(
                        applicationContext,
                        "Unable to Connect to Internet",
                        Toast.LENGTH_LONG
                    ).show()
                    myHideShowProgress(false)
                }
            })
    }

    private fun myHideShowProgress(check: Boolean) {
        if (check) {
            progressBar.visibility = View.VISIBLE
            window.setFlags(
                WindowManager.LayoutParams.FLAG_NOT_TOUCHABLE,
                WindowManager.LayoutParams.FLAG_NOT_TOUCHABLE)
        } else {
            progressBar.visibility = View.GONE
            window.clearFlags(WindowManager.LayoutParams.FLAG_NOT_TOUCHABLE)
        }

    }

    private fun retrofitRefreshAmt() {
        val jsonvalues = JsonObject()
        jsonvalues.addProperty("app_key", AppKeyHolderClass().getAppKey())
        jsonvalues.addProperty("env_type", env_type)
        jsonvalues.addProperty("unique_token", session.getSession_userid())

        RetrofitClient.service.refreshAmtApi(jsonvalues).enqueue(object : Callback<JsonObject> {
            override fun onResponse(call: Call<JsonObject>, response: Response<JsonObject>) {
                if (response.isSuccessful) {
                    val status = response.body()?.get("status").toString().replace("\"", "")
                    if (status == "true") {
                        val walletamt =
                            response.body()?.get("wallet_amt").toString().replace("\"", "")
                        balanceValue.text = walletamt
                    }
                }
            }

            override fun onFailure(call: Call<JsonObject>, t: Throwable) {
                // Non-blocking; ignore
            }
        })
    }

    private fun googlepay_payment() {
        if (Account_Holder_Name.isEmpty()) {
            Account_Holder_Name = resources.getString(R.string.app_name)
        }
        My_Random_Refrence_number = "FR${System.currentTimeMillis()}"
        val withrawAmount = points_ED.text.toString()
        val intent = Intent(Intent.ACTION_VIEW)
        intent.data = getUpiPaymentUri(
            Account_Holder_Name,
            Google_upi_payment_id,
            "Recharge",
            withrawAmount,
            My_Random_Refrence_number
        )
        intent.setPackage(GOOGLE_PAY_PACKAGE_NAME)
        startActivityForResult(intent, GOOGLE_PAY_REQUEST_CODE)
    }

    private fun Phonepe_payment() {
        if (Account_Holder_Name.isEmpty()) {
            Account_Holder_Name = resources.getString(R.string.app_name)
        }
        My_Random_Refrence_number = "FR${System.currentTimeMillis()}"
        val withrawAmount = points_ED.text.toString()
        val intent = Intent(Intent.ACTION_VIEW)
        intent.data = getUpiPaymentUri(
            Account_Holder_Name,
            Phonepay_upi_payment_id,
            "Recharge",
            withrawAmount,
            My_Random_Refrence_number
        )
        intent.setPackage(PHONEPE_PACKAGE_NAME)
        startActivityForResult(intent, Phonepe_REQUEST_CODE)
    }

    private fun payUsingUpi(upiId: String) {
        if (Account_Holder_Name.isEmpty()) {
            Account_Holder_Name = resources.getString(R.string.app_name)
        }
        My_Random_Refrence_number = "FR${System.currentTimeMillis()}"
        val withrawAmount = points_ED.text.toString()
        val upiPayIntent = Intent(Intent.ACTION_VIEW)
        val uriparse = getUpiPaymentUri(
            Account_Holder_Name,
            upiId,
            "Recharge",
            withrawAmount,
            My_Random_Refrence_number
        )
        upiPayIntent.data = Uri.parse(uriparse.toString())
        val chooser = Intent.createChooser(upiPayIntent, "Pay with")
        if (null != chooser.resolveActivity(packageManager)) {
            if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.JELLY_BEAN) {
                startActivityForResult(chooser, Other_REQUEST_CODE, null)
            } else {
                Toast.makeText(
                    this,
                    "Does not support on your phone",
                    Toast.LENGTH_SHORT
                ).show()
            }
        } else {
            Toast.makeText(
                this,
                "No UPI app found, please install one to continue",
                Toast.LENGTH_SHORT
            ).show()
        }
    }


    fun isConnectionAvailable(context: Context): Boolean {
        val connectivityManager =
            context.getSystemService(CONNECTIVITY_SERVICE) as ConnectivityManager
        if (connectivityManager != null) {
            val netInfo = connectivityManager.activeNetworkInfo
            if (netInfo != null && netInfo.isConnected
                && netInfo.isConnectedOrConnecting
                && netInfo.isAvailable
            ) {
                return true
            }
        }
        return false
    }

    private fun getUpiPaymentUri(
        name: String,
        upiId: String,
        transactionNote: String,
        amount: String,
        Reference_id: String
    ): Uri? {
        return Uri.Builder()
            .scheme("upi")
            .authority("pay")
            .appendQueryParameter("pa", upiId)  //your-merchant-id
            .appendQueryParameter("pn", name)  //your-merchant-name
            .appendQueryParameter("mc", "0000") //merchant-code
            .appendQueryParameter("tr", Reference_id)  //your-transaction-ref-id
            .appendQueryParameter("tn", transactionNote) //your-transaction-note
            .appendQueryParameter("am", amount) //your-order-amount
            .appendQueryParameter("cu", "INR")
            .build()
    }

    private fun getRandomString(length: Int): String {
        val allowedChars = ('A'..'Z') + ('a'..'z') + ('0'..'9')
        return (1..length)
            .map { allowedChars.random() }
            .joinToString("")
    }

    @SuppressLint("LongLogTag")
    override fun onActivityResult(requestCode: Int, resultCode: Int, data: Intent?) {
        super.onActivityResult(requestCode, resultCode, data)

        if (requestCode == PAYMENT_WEBVIEW_REQUEST_CODE && resultCode == Activity.RESULT_OK) {
            val intent = Intent(this, com.ajgames.app.Home::class.java)
            intent.putExtra("PAYMENT_SUCCESS", true)
            intent.flags = Intent.FLAG_ACTIVITY_CLEAR_TOP or Intent.FLAG_ACTIVITY_SINGLE_TOP
            startActivity(intent)
            finish()
            return
        }

        val result_status = data?.getStringExtra("Status").toString()
        val respnse = data?.extras.toString()
        if (respnse.isNullOrBlank() || respnse.isBlank() || respnse.isEmpty()) {
            val snack2 = Snackbar.make(
                findViewById(android.R.id.content),
                "Payment Failed!",
                Snackbar.LENGTH_LONG
            )
            val view: View = snack2.view
            val params = view.layoutParams as FrameLayout.LayoutParams
            params.gravity = Gravity.CENTER_HORIZONTAL or Gravity.TOP
            view.layoutParams = params
            snack2.setBackgroundTint(Color.RED)
            snack2.show()
        }



        if (result_status == "SUCCESS" || result_status == "Success") {
            if (requestCode == GOOGLE_PAY_REQUEST_CODE || requestCode == Phonepe_REQUEST_CODE || requestCode == Other_REQUEST_CODE) {
                val transactionRefrence = data?.getStringExtra("txnRef").toString()
                val transactionId = data?.getStringExtra("txnId").toString()
                if (requestCode == GOOGLE_PAY_REQUEST_CODE) {
                    RetrofitAddMoneyApicall(
                        Transaction_Amount,
                        transactionId,
                        transactionRefrence,
                        "1",
                        "0"
                    )
                }
                if (requestCode == Phonepe_REQUEST_CODE) {
                    RetrofitAddMoneyApicall(
                        Transaction_Amount,
                        transactionId,
                        transactionRefrence,
                        "0",
                        "1"
                    )

                }
                if (requestCode == Other_REQUEST_CODE) {
                    RetrofitAddMoneyApicall(
                        Transaction_Amount,
                        transactionId,
                        transactionRefrence,
                        "0",
                        "0"
                    )
                }

            }

        } else if (result_status == "FAILURE" || result_status == "Failure" || result_status == "Failed") {
            val snack2 = Snackbar.make(
                findViewById(android.R.id.content),
                "Payment Failed",
                Snackbar.LENGTH_LONG
            )
            val view: View = snack2.view
            val params = view.layoutParams as FrameLayout.LayoutParams
            params.gravity = Gravity.CENTER_HORIZONTAL or Gravity.TOP
            view.layoutParams = params
            snack2.setBackgroundTint(Color.RED)
            snack2.show()
        } else {
            val snack2 = Snackbar.make(
                findViewById(android.R.id.content),
                "Something went wrong contact admin!",
                Snackbar.LENGTH_LONG
            )
            val view: View = snack2.view
            val params = view.layoutParams as FrameLayout.LayoutParams
            params.gravity = Gravity.CENTER_HORIZONTAL or Gravity.TOP
            view.layoutParams = params
            snack2.setBackgroundTint(Color.GRAY)
            snack2.show()
        }

    }


    private fun RetrofitAddedfundhistory() {
        adapterarrylist.clear()
        myHideShowProgress(true)
        val jsonvalues = JsonObject()
        jsonvalues.addProperty("app_key", AppKeyHolderClass().getAppKey())
        jsonvalues.addProperty("env_type", env_type)
        jsonvalues.addProperty("unique_token", session.getSession_userid())

        RetrofitClient.service.Addfund_fundAdded_HistoryApi(jsonvalues).enqueue(
            object : Callback<JsonObject> {
                override fun onResponse(
                    call: Call<JsonObject>,
                    response: Response<JsonObject>
                ) {
                    adapterarrylist.clear()
                    if (response.isSuccessful) {
                        val status = response.body()?.get("status").toString().replace(
                            "\"",
                            ""
                        )
                        val msg = response.body()?.get("msg").toString().replace(
                            "\"",
                            ""
                        )
                        if (status.equals("true")) {

                            var gameObject: JsonObject
                            val gamerateArrayObject =
                                response.body()?.getAsJsonArray("result")!!
                            var i = 0
                            while (i < gamerateArrayObject.size()) {
                                gameObject = gamerateArrayObject[i] as JsonObject
                                i++
                                val amount = gameObject.get("amount").toString().replace("\"", "")
                                val txn_id = gameObject.get("txn_id").toString().replace("\"", "")
                                val payment_method =
                                    gameObject.get("payment_method").toString().replace("\"", "")
                                val insert_date =
                                    gameObject.get("insert_date").toString().replace("\"", "")
                                val fund_status =
                                    gameObject.get("fund_status").toString().replace("\"", "")
                                val deposit_type =
                                    gameObject.get("deposit_type").toString().replace("\"", "")
                                val reject_remark =
                                    gameObject.get("reject_remark").toString().replace("\"", "")

                                adapterarrylist.add(
                                    AddFundHistoryDataholder(
                                        amount,
                                        txn_id,
                                        payment_method,
                                        insert_date,
                                        fund_status,
                                        deposit_type,
                                        reject_remark
                                    )
                                )
                            }
                            val adaptercalling = AddFundHistoryAdapter(
                                applicationContext,
                                adapterarrylist)

                            adaptercalling.notifyDataSetChanged()
                            recyclerView.adapter = adaptercalling

                            myHideShowProgress(false)
                        } else {
                            Snackbar.make(
                                findViewById(android.R.id.content),
                                msg,
                                Snackbar.LENGTH_LONG
                            ).show()
                        }

                    }

                }

                override fun onFailure(call: Call<JsonObject>, t: Throwable) {
                    Toast.makeText(
                        applicationContext,
                        "Unable to Connect to Internet",
                        Toast.LENGTH_LONG
                    ).show()
                    myHideShowProgress(false)

                }
            })
    }

}