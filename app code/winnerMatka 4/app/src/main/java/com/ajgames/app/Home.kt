package com.ajgames.app

import android.Manifest
import android.annotation.SuppressLint
import android.content.Context
import android.content.Intent
import android.content.pm.PackageManager
import android.graphics.Color
import android.net.Uri
import android.os.Build
import android.os.Bundle
import android.os.Handler
import android.provider.Settings
import android.util.Log
import android.view.*
import android.widget.*
import androidx.appcompat.app.ActionBarDrawerToggle
import androidx.appcompat.app.AlertDialog
import androidx.appcompat.app.AppCompatActivity
import androidx.appcompat.widget.Toolbar
import androidx.cardview.widget.CardView
import androidx.core.app.ActivityCompat
import androidx.core.content.ContextCompat
import com.google.firebase.messaging.FirebaseMessaging
import androidx.core.view.GravityCompat
import androidx.drawerlayout.widget.DrawerLayout
import androidx.recyclerview.widget.LinearLayoutManager
import androidx.recyclerview.widget.RecyclerView
import androidx.swiperefreshlayout.widget.SwipeRefreshLayout
import com.denzcoskun.imageslider.ImageSlider
import com.denzcoskun.imageslider.constants.ScaleTypes
import com.denzcoskun.imageslider.models.SlideModel
import com.google.android.material.navigation.NavigationView
import com.google.android.material.snackbar.Snackbar
import com.google.gson.JsonObject
import com.ajgames.app.AdapterSare.HomeRecyclerAdapter
import com.ajgames.app.DataHolder.gamedataholder
import com.ajgames.app.addTranfer.FundAdd
import com.ajgames.app.addTranfer.FundTransfer
import com.ajgames.app.addTranfer.FundWithdraw
import com.ajgames.app.addTranfer.UserWallet
import com.ajgames.app.auth.Login
import com.ajgames.app.auth.OtpWindow
import com.ajgames.app.bid.BidSmayaChakar
import com.ajgames.app.bid.WinHistory
import com.ajgames.app.common.*
import com.ajgames.app.profile.ChangePuranaPassword
import com.ajgames.app.profile.UserProfileDetails
import com.ajgames.app.realGame.RealStarlineGame
import com.ajgames.app.realGame.StarlineGame
import com.ajgames.app.retrofit.AppKeyHolderClass
import com.ajgames.app.retrofit.RetrofitClient
import com.ajgames.app.retrofit.RetrofitClient.env_type
import com.ajgames.app.session.MySession
import com.ajgames.app.web.ChartDraw
import retrofit2.Call
import retrofit2.Callback
import retrofit2.Response

class Home : AppCompatActivity(), NavigationView.OnNavigationItemSelectedListener {

    var updateMessage: String = "none"
    var updateLinkBtn: String = "none"
    var updateActionBtn: String = "none"
    private lateinit var checkUpdateFlag: CheckUpdateFlag
    private var homeTelegram: TextView? = null
    private var appVersion: String = "empty"
    var appCurrentVersion: String = "empty"
    var appMinimumVersion: String = "empty"

    private lateinit var profileNavigationItem: RelativeLayout
    lateinit var menuItemAddfunds: RelativeLayout
    lateinit var menuItemWithdrawfunds: RelativeLayout
    lateinit var menuItemTransferfunds: RelativeLayout
    lateinit var menuItempaytm: RelativeLayout
    lateinit var menuItemphonepe: RelativeLayout
    lateinit var menuItemgpay: RelativeLayout
    lateinit var walletNavigationItem: RelativeLayout
    lateinit var winHistoryNavigationItem: RelativeLayout
    lateinit var bidHistoryNavigationItem: RelativeLayout
    lateinit var gameRateNavigationItem: RelativeLayout
    lateinit var shareNavigationItem: RelativeLayout
    lateinit var contactUsNavigationItem: RelativeLayout
    lateinit var ratingNavigationItem: RelativeLayout
    lateinit var changePasswordNavigationItem: RelativeLayout
    lateinit var logoutNavigationItem: RelativeLayout
    lateinit var howToPlayNavigationItem: RelativeLayout
    lateinit var gameChartNavigationItem: RelativeLayout
    lateinit var naviUserFirstLetter: TextView
    var checkaccount: CardView? = null
    private var homesliderimage: ImageSlider? = null
    lateinit var checkDeviceId: String
    var checkSecurityPin: String = "null"
    var checkLogoutStatus: String = "null"
    var deviceArrayList: MutableList<String> = ArrayList()
    var wanumberButton: TextView? = null

    var transferAmountStatus = ""
    private lateinit var waNumberGetIntent: String
    var telegramNum: String = "null"
    var Betting_status = ""
    var Share_msg = ""
    var appLink = ""
    var registernumberget_Paytm: String = ""
    var registernumberget_Googlepay: String = ""
    var registernumberget_phonepe: String = ""
    private var upiCode: Int = 0
    lateinit var phonenumerget: String
    lateinit var maxWithdraw: String
    lateinit var minTransfer: String
    lateinit var Max_Transfer: String
    lateinit var Min_Withdraw: String
    var whatsapp_mobilenumber: String = ""
    var accountBlockStatus = ""
    var withdrowStatus = ""
    lateinit var maintainMessage: String
    lateinit var maintainStatus: String
    var callButton: TextView? = null
    
    // Changed to Button to match XML
    lateinit var addFundButton: Button
    
    lateinit var swipetorefresh: SwipeRefreshLayout
    
    // Changed to TextView to avoid ClassCastException (XML uses TextView for background toggle)
    private lateinit var whatsappBut: LinearLayout
    private lateinit var whatsappNumberTxt: TextView
    private lateinit var realplayStarlineBUT: TextView
    
    private lateinit var withdrawButton: Button
    private lateinit var menuIcon: ImageView
    private lateinit var bottomNavMyBids: LinearLayout
    private lateinit var bottomNavWin: LinearLayout
    private lateinit var bottomNavHome: LinearLayout
    private lateinit var bottomNavChart: LinearLayout
    private lateinit var bottomNavRateList: LinearLayout
    lateinit var toolbar: Toolbar
    lateinit var progressBar: RelativeLayout
    lateinit var naviUserName: TextView
    private lateinit var naviUserPhone: TextView

    var userbalancetxt: TextView? = null
    lateinit var userbalancetxttop: TextView
    var walleticon: ImageView? = null
    lateinit var notificationicon: ImageView
    lateinit var drawerLayout: DrawerLayout
    lateinit var navigationView: NavigationView
    lateinit var recyclerView: RecyclerView
    var adapterArrayList: ArrayList<gamedataholder> = ArrayList() // Main Game list
    var galiDesawarArrayList: ArrayList<gamedataholder> = ArrayList() // Gali Desawar list
    var currentGameType: String = "main" // "main" or "gali"
    lateinit var app_key: AppKeyHolderClass
    lateinit var session: MySession
    var imagearry = ArrayList<SlideModel>()
    private lateinit var gameBtn: LinearLayout
    private lateinit var walletLabel: TextView
    private lateinit var upiLabal: TextView


    @SuppressLint("HardwareIds")
    override fun onCreate(savedInstanceState: Bundle?) {
        requestWindowFeature(Window.FEATURE_NO_TITLE)
        supportActionBar?.hide()
        window.statusBarColor = ContextCompat.getColor(this, R.color.mainColor)
        super.onCreate(savedInstanceState)
        setContentView(R.layout.activity_home)

        toolbar = findViewById(R.id.toolbar)
        setSupportActionBar(toolbar)
        session = MySession(applicationContext)

        checkDeviceId = Settings.Secure.getString(
            applicationContext.contentResolver, Settings.Secure.ANDROID_ID
        )
        checkUpdateFlag = CheckUpdateFlag(true)
        appVersion = BuildConfig.VERSION_NAME

        initValues()
        retrofitImageslider()
        retrofitgamedata()
        retrofitGaliDesawarData() // Fetch Gali Desawar data

        checkaccount?.setOnClickListener {
            val intent = Intent(this, UserWallet::class.java)
            intent.putExtra("transfer_status", transferAmountStatus)
            intent.putExtra("withdraw_status", withdrowStatus)
            startActivity(intent)
        }
        homeTelegram?.setOnClickListener {
            val intent = telegramIntent(this)
            startActivity(intent)
        }
        profileNavigationItem.setOnClickListener {
            startActivity(Intent(this, UserProfileDetails::class.java))
            drawerLayout.closeDrawer(GravityCompat.START)
        }
        walletNavigationItem.setOnClickListener {
            val intent = Intent(this, UserWallet::class.java)
            intent.putExtra("transfer_status", transferAmountStatus)
            intent.putExtra("withdraw_status", withdrowStatus)
            startActivity(intent)
            drawerLayout.closeDrawer(GravityCompat.START)
        }
        menuItemAddfunds.setOnClickListener {
            startActivity(Intent(this, FundAdd::class.java))
            drawerLayout.closeDrawer(GravityCompat.START)
        }
        menuItemWithdrawfunds.setOnClickListener {
            val intent = Intent(this, FundWithdraw::class.java)
            intent.putExtra("min_transfer", minTransfer)
            intent.putExtra("max_transfer", Max_Transfer)
            intent.putExtra("withdraw_status", withdrowStatus)
            startActivity(intent)
            drawerLayout.closeDrawer(GravityCompat.START)
        }
        menuItemTransferfunds.setOnClickListener {
            if (transferAmountStatus == "0") {
                Toast.makeText(
                    this@Home,
                    "Transfer is not Available at this moment, Please Contact to Admin",
                    Toast.LENGTH_SHORT
                ).show()
            } else {
                val intent = Intent(this, FundTransfer::class.java)
                intent.putExtra("min_transfer", minTransfer)
                intent.putExtra("max_transfer", Max_Transfer)
                intent.putExtra("transfer_status", transferAmountStatus)
                startActivity(intent)
                drawerLayout.closeDrawer(GravityCompat.START)
            }
        }
        menuItempaytm.setOnClickListener {
            val phonenum = showdialog("1")
            phonenum.show()
        }

        menuItemphonepe.setOnClickListener {
            val phonenum = showdialog("3")
            phonenum.show()
        }

        menuItemgpay.setOnClickListener {
            val phonenum = showdialog("2")
            phonenum.show()
        }

        winHistoryNavigationItem.setOnClickListener {
            val intent = Intent(this, WinHistory::class.java)
            intent.putExtra("history_win", "home")
            startActivity(intent)
            drawerLayout.closeDrawer(GravityCompat.START)
        }

        bidHistoryNavigationItem.setOnClickListener {
            val intent = Intent(this, BidSmayaChakar::class.java)
            intent.putExtra("history_bid", "home")
            startActivity(intent)
            drawerLayout.closeDrawer(GravityCompat.START)
        }

        gameRateNavigationItem.setOnClickListener {
            startActivity(Intent(this, GameRates::class.java))
            drawerLayout.closeDrawer(GravityCompat.START)
        }

        shareNavigationItem.setOnClickListener {
            val shareintent = Intent()
            shareintent.action = Intent.ACTION_SEND
            shareintent.type = "text/plain"
            shareintent.putExtra(Intent.EXTRA_TEXT, Share_msg)
            startActivity(Intent.createChooser(shareintent, "Share Via"))
            drawerLayout.closeDrawer(GravityCompat.START)
        }
        contactUsNavigationItem.setOnClickListener {
            startActivity(Intent(this, ContactUs::class.java))
            drawerLayout.closeDrawer(GravityCompat.START)
        }

        ratingNavigationItem.setOnClickListener {
            startActivity(
                Intent(Intent.ACTION_VIEW, Uri.parse(appLink))
            )
            drawerLayout.closeDrawer(GravityCompat.START)
        }

        changePasswordNavigationItem.setOnClickListener {
            startActivity(Intent(this, ChangePuranaPassword::class.java))
            drawerLayout.closeDrawer(GravityCompat.START)
        }

        howToPlayNavigationItem.setOnClickListener {
            startActivity(Intent(this, KseKhleGame::class.java))
            drawerLayout.closeDrawer(GravityCompat.START)
        }
        gameChartNavigationItem.setOnClickListener {
            startActivity(Intent(this, ChartDraw::class.java))
            drawerLayout.closeDrawer(GravityCompat.START)
        }
        logoutNavigationItem.setOnClickListener {
            AlertDialog.Builder(this).setMessage("Are you sure want to logout?")
                .setCancelable(false)
                .setPositiveButton("Yes"
                ) { _, _ ->
                    drawerLayout.closeDrawer(GravityCompat.START)
                    logoutSession()
                }.setNegativeButton("No", null).show()
        }

        swipetorefresh.setOnRefreshListener {
            retrofitgamedata()
            retrofitGaliDesawarData()
            swipetorefresh.isRefreshing = false
        }
        callButton?.setOnClickListener {
            callfuntion()
        }
        wanumberButton?.setOnClickListener {
            whataappfunction()
        }
        userbalancetxttop.setOnClickListener {
            val intent = Intent(this, UserWallet::class.java)
            intent.putExtra("transfer_status", transferAmountStatus)
            intent.putExtra("withdraw_status", withdrowStatus)
            startActivity(intent)
        }
        walleticon?.setOnClickListener {
            val intent = Intent(this, UserWallet::class.java)
            intent.putExtra("transfer_status", transferAmountStatus)
            intent.putExtra("withdraw_status", withdrowStatus)
            startActivity(intent)
        }
        // WhatsApp button click listener
        whatsappBut.setOnClickListener {
            whataappfunction()
        }
        // realplayStarlineBUT = starlineBut (Main Game button)
        realplayStarlineBUT.setOnClickListener {
            // Toggle visual state - Main Game selected
            realplayStarlineBUT.setBackgroundResource(R.drawable.bg_game_slider_active)
            realplayStarlineBUT.setTextColor(ContextCompat.getColor(this, R.color.white))
            
            // Show Main Game list in same screen
            currentGameType = "main"
            updateGameList()
        }
        addFundButton.setOnClickListener {
            startActivity(Intent(this, FundAdd::class.java))
        }
        
        // Withdraw button click listener
        withdrawButton.setOnClickListener {
            val intent = Intent(this, FundWithdraw::class.java)
            intent.putExtra("min_transfer", minTransfer)
            intent.putExtra("max_transfer", Max_Transfer)
            intent.putExtra("withdraw_status", withdrowStatus)
            startActivity(intent)
        }
        
        // Menu icon click listener
        menuIcon.setOnClickListener {
            drawerLayout.openDrawer(GravityCompat.START)
        }
        
        // Bottom navigation click listeners
        bottomNavMyBids.setOnClickListener {
            val intent = Intent(this, BidSmayaChakar::class.java)
            intent.putExtra("history_bid", "home")
            startActivity(intent)
        }
        
        bottomNavWin.setOnClickListener {
            val intent = Intent(this, WinHistory::class.java)
            intent.putExtra("history_win", "home")
            startActivity(intent)
        }
        
        bottomNavChart.setOnClickListener {
            startActivity(Intent(this, ChartDraw::class.java))
        }
        
        bottomNavRateList.setOnClickListener {
            startActivity(Intent(this, GameRates::class.java))
        }

        handleIntent(intent)
        setupPushNotifications()
    }

    private fun setupPushNotifications() {
        try {
            MyFirebaseMessagingService.createChannel(this)

            // Request POST_NOTIFICATIONS runtime permission on Android 13+ (API 33+)
            if (Build.VERSION.SDK_INT >= 33) {
                if (ContextCompat.checkSelfPermission(
                        this,
                        Manifest.permission.POST_NOTIFICATIONS
                    ) != PackageManager.PERMISSION_GRANTED
                ) {
                    ActivityCompat.requestPermissions(
                        this,
                        arrayOf(Manifest.permission.POST_NOTIFICATIONS),
                        1001
                    )
                }
            }

            // Subscribe to broadcast topic so Admin Panel "Send Notification -> All" reaches this device
            FirebaseMessaging.getInstance().subscribeToTopic("all_users")

            // Sync device FCM token to server for individual notifications
            FirebaseMessaging.getInstance().token.addOnCompleteListener { task ->
                if (task.isSuccessful) {
                    val token = task.result
                    if (!token.isNullOrBlank()) {
                        MyFirebaseMessagingService.syncTokenToServer(applicationContext, token)
                    }
                }
            }
        } catch (_: Exception) {
        }
    }

    override fun onNewIntent(intent: Intent?) {
        super.onNewIntent(intent)
        setIntent(intent)
        handleIntent(intent)
    }

    private fun handleIntent(intent: Intent?) {
        if (intent?.getBooleanExtra("PAYMENT_SUCCESS", false) == true) {
            AlertDialog.Builder(this)
                .setTitle("Request Submitted")
                .setMessage("Your deposit request has been submitted. Admin will verify your UTR and approve it shortly. Your wallet balance will update once approved.")
                .setPositiveButton("OK") { dialog, _ ->
                    dialog.dismiss()
                }
                .setCancelable(false)
                .show()
            
            // Remove the extra so it doesn't show again on configuration change
            intent.removeExtra("PAYMENT_SUCCESS")
        }
    }

    override fun onResume() {
        retrofitCheckNumber()
        retrofitRefreshAmt()
        val firstLetter = session.getSession_username().substring(0, 1)
        naviUserFirstLetter.text = firstLetter
        naviUserName.text = session.getSession_username()
        retrofitgamedata()
        retrofitGaliDesawarData()
        checkNotificationBadge()
        super.onResume()
    }

    private fun telegramIntent(context: Context): Intent {
        val intent: Intent? = try {
            try {
                context.packageManager.getPackageInfo(
                    "org.telegram.messenger", 0)
            } catch (e: Exception) {
                context.packageManager.getPackageInfo(
                    "org.thunderdog.challegram", 0)
            }
            Intent(Intent.ACTION_VIEW, Uri.parse("tg://resolve?domain=${telegramNum}"))
        } catch (e: Exception) {
            Intent(Intent.ACTION_VIEW, Uri.parse("http://www.telegram.me/$telegramNum"))
        }
        return intent!!
    }

    private fun retrofitImageslider() {
        imagearry.clear()

        myHideShowProgress(true)
        val jsonvalues = JsonObject()
        jsonvalues.addProperty("app_key", AppKeyHolderClass().getAppKey())
        jsonvalues.addProperty("env_type", env_type)

        RetrofitClient.service.SliderimageApi(jsonvalues).enqueue(object : Callback<JsonObject> {
            override fun onResponse(
                call: Call<JsonObject>, response: Response<JsonObject>
            ) {
                if (response.isSuccessful) {
                    val status = response.body()?.get("status").toString().replace(
                        "\"", "")

                    if (status.equals("true")) {
                        var SliderObject: JsonObject
                        val gamerateArrayObject =
                            response.body()?.getAsJsonArray("sliderdata")!!
                        var i = 0
                        while (i < gamerateArrayObject.size()) {
                            SliderObject = gamerateArrayObject[i] as JsonObject
                            i++
                            val Image_url = SliderObject.get("slider_image").toString().replace(
                                "\"", "")

                            imagearry.add(SlideModel(Image_url, ScaleTypes.FIT))
                        }
                        homesliderimage?.setImageList(imagearry)
                        myHideShowProgress(false)
                    } else {
                        Toast.makeText(
                            this@Home.applicationContext, "No Record Found!", Toast.LENGTH_LONG
                        ).show()
                        myHideShowProgress(false)
                    }

                }
            }

            override fun onFailure(call: Call<JsonObject>, t: Throwable) {
                Toast.makeText(
                    this@Home.applicationContext, "Unable to Connect to Internet", Toast.LENGTH_LONG
                ).show()
                myHideShowProgress(false)
            }
        })
    }

    private fun callfuntion() {
        if (whatsapp_mobilenumber.isBlank()) {
            Toast.makeText(this, "Contact number is loading, please try again", Toast.LENGTH_SHORT).show()
            return
        }
        val intent = Intent(Intent.ACTION_DIAL)
        intent.data = Uri.parse("tel:" + whatsapp_mobilenumber)
        startActivity(intent)
    }

    private fun whataappfunction() {
        if (whatsapp_mobilenumber.isBlank()) {
            Toast.makeText(this, "WhatsApp number is loading, please try again", Toast.LENGTH_SHORT).show()
            return
        }
        val uri = Uri.parse("smsto:$whatsapp_mobilenumber")
        val intent = Intent(Intent.ACTION_SENDTO, uri)
        intent.setPackage("com.whatsapp")
        if (intent.resolveActivity(packageManager) == null) {
            val uri1 = Uri.parse("smsto:$whatsapp_mobilenumber")
            val intent1 = Intent(Intent.ACTION_SENDTO, uri1)
            intent1.setPackage("com.whatsapp.w4b")
            if (intent1.resolveActivity(packageManager) == null) {
                val url = "https://api.whatsapp.com/send?phone=$whatsapp_mobilenumber"
                val i = Intent(Intent.ACTION_VIEW)
                i.data = Uri.parse(url)
                startActivity(i)
            } else {
                startActivity(intent1)
            }
        } else {
            startActivity(Intent.createChooser(intent, ""))
        }
    }

    private fun initValues() {
        // 1. Initialize Views FIRST to avoid UninitializedPropertyAccessException
        swipetorefresh = findViewById(R.id.homeswipe_refresh)
        drawerLayout = findViewById(R.id.drawer_layout)
        progressBar = findViewById(R.id.progressbar2)
        notificationicon = findViewById(R.id.notificationicon)
        navigationView = findViewById(R.id.nav_view) // Initialize this first
        recyclerView = findViewById(R.id.myhomerecyclerview)
        userbalancetxttop = findViewById(R.id.userbalancetxttop)
        menuIcon = findViewById(R.id.menu_icon)
        addFundButton = findViewById(R.id.home_add_fund)
        withdrawButton = findViewById(R.id.home_withdraw_button)
        gameBtn = findViewById(R.id.gameBtn)
        realplayStarlineBUT = findViewById(R.id.starlineBut)
        whatsappBut = findViewById(R.id.whatsappBut)
        whatsappNumberTxt = findViewById(R.id.whatsappNumberTxt)
        bottomNavMyBids = findViewById(R.id.bottom_nav_my_bids)
        bottomNavWin = findViewById(R.id.bottom_nav_win)
        bottomNavHome = findViewById(R.id.bottom_nav_home)
        bottomNavChart = findViewById(R.id.bottom_nav_chart)
        bottomNavRateList = findViewById(R.id.bottom_nav_rate_list)

        // 2. Initialize Navigation Header Views (Dependent on navigationView)
        // Note: If these IDs are in a header layout, ensure they are found correctly.
        naviUserName = navigationView.findViewById(R.id.nav_usernametxt)
        naviUserPhone = navigationView.findViewById(R.id.nav_phonenumbertxt)
        naviUserFirstLetter = navigationView.findViewById(R.id.userFirstLetter)

        // 3. NOW it is safe to set Data
        waNumberGetIntent = session.getSession_Whatappnumber()
        naviUserName.text = session.getSession_username()
        naviUserPhone.text = session.getSession_usermobile()
        
        // Set User First Letter safely
        val username = session.getSession_username()
        if (username.isNotEmpty()) {
            naviUserFirstLetter.text = username.substring(0, 1)
        }

        // 4. Navigation Menu Items
        profileNavigationItem = navigationView.findViewById(R.id.menuItemUserProfile)
        walletLabel = navigationView.findViewById(R.id.walletLabel)
        upiLabal = navigationView.findViewById(R.id.upiLabal)
        menuItemAddfunds = navigationView.findViewById(R.id.menuItemAddfunds)
        menuItemWithdrawfunds = navigationView.findViewById(R.id.menuItemWithdrawfunds)
        menuItemTransferfunds = navigationView.findViewById(R.id.menuItemTransferfunds)
        menuItempaytm = navigationView.findViewById(R.id.menuItempaytm)
        menuItemphonepe = navigationView.findViewById(R.id.menuItemphonepe)
        menuItemgpay = navigationView.findViewById(R.id.menuItemgpay)
        walletNavigationItem = navigationView.findViewById(R.id.menuItemUserWallet)
        winHistoryNavigationItem = navigationView.findViewById(R.id.menuItemUserWinHistory)
        bidHistoryNavigationItem = navigationView.findViewById(R.id.menuItemBidHistory)
        gameRateNavigationItem = navigationView.findViewById(R.id.menuItemGameRate)
        shareNavigationItem = navigationView.findViewById(R.id.menuItemShare)
        contactUsNavigationItem = navigationView.findViewById(R.id.menuItemContact)
        ratingNavigationItem = navigationView.findViewById(R.id.menuItemRating)
        changePasswordNavigationItem = navigationView.findViewById(R.id.menuItemChangePassword)
        logoutNavigationItem = navigationView.findViewById(R.id.menuItemLogout)
        howToPlayNavigationItem = navigationView.findViewById(R.id.menuItemKseKhleGame)
        gameChartNavigationItem = navigationView.findViewById(R.id.menuItemGameChart)

        // 5. Logic Listeners
        val menuItemPlayStarline = navigationView.findViewById<RelativeLayout>(R.id.menuItemPlayStarline)
        menuItemPlayStarline?.setOnClickListener {
            val intent = Intent(this, StarlineGame::class.java)
            startActivity(intent)
            drawerLayout.closeDrawer(GravityCompat.START)
        }

        val menuItemSettings = navigationView.findViewById<RelativeLayout>(R.id.menuItemSettings)
        menuItemSettings?.setOnClickListener {
            startActivity(Intent(this, ContactUs::class.java))
            drawerLayout.closeDrawer(GravityCompat.START)
        }

        val llm = LinearLayoutManager(this)
        llm.orientation = LinearLayoutManager.VERTICAL
        recyclerView.layoutManager = llm

        // Drawer Logic
        menuIcon.setOnClickListener {
            if (drawerLayout.isDrawerOpen(GravityCompat.START)) {
                drawerLayout.closeDrawer(GravityCompat.START)
            } else {
                drawerLayout.openDrawer(GravityCompat.START)
            }
        }
        
        // Notification Icon Click Listener
        val notificationContainer = findViewById<View>(R.id.notification_container)
        notificationContainer.setOnClickListener {
            val intent = Intent(this, NotificationActivity::class.java)
            startActivity(intent)
        }
        
        val toggle = ActionBarDrawerToggle(
            this, drawerLayout, toolbar, 0, 0
        )
        toggle.drawerArrowDrawable.color = ContextCompat.getColor(this, R.color.white)
        drawerLayout.addDrawerListener(toggle)
        toggle.syncState()
        navigationView.setNavigationItemSelectedListener(this)

        // 6. Set Visibility
        whatsappBut.visibility = View.VISIBLE
        realplayStarlineBUT.visibility = View.VISIBLE
        addFundButton.visibility = View.VISIBLE
        withdrawButton.visibility = View.VISIBLE
        userbalancetxttop.visibility = View.VISIBLE
        
        // Nullify unused
        checkaccount = null
        userbalancetxt = null
        walleticon = null
        homesliderimage = null
        callButton = null
        wanumberButton = null
        homeTelegram = null
    }

    private fun checkNotificationBadge() {
        val jsonValues = JsonObject()
        jsonValues.addProperty("app_key", AppKeyHolderClass().getAppKey())
        jsonValues.addProperty("env_type", env_type)
        jsonValues.addProperty("unique_token", session.getSession_userid())

        RetrofitClient.service.getnotice(jsonValues).enqueue(object : Callback<JsonObject> {
            override fun onResponse(call: Call<JsonObject>, response: Response<JsonObject>) {
                if (response.isSuccessful) {
                    val status = response.body()?.get("status")?.asBoolean
                    if (status == true) {
                        val notificationArray = response.body()?.getAsJsonArray("notices")
                        val serverCount = notificationArray?.size() ?: 0
                        
                        val sharedPreferences = getSharedPreferences("NotificationPrefs", Context.MODE_PRIVATE)
                        val lastCount = sharedPreferences.getInt("last_notification_count", 0)

                        val badge = findViewById<View>(R.id.notification_badge)
                        if (serverCount > lastCount) {
                            badge.visibility = View.VISIBLE
                        } else {
                            badge.visibility = View.GONE
                        }
                    }
                }
            }
            override fun onFailure(call: Call<JsonObject>, t: Throwable) {
                // Ignore failure for badge check
            }
        })
    }

    private fun checkConditions() {
        if (maintainStatus == "1") {
            val intent = Intent(this, ServiceMaintenance::class.java)
            intent.putExtra("message", maintainMessage)
            startActivity(intent)
        }

        if (accountBlockStatus == "0") {
            session.setLogin(false)
            val intent = Intent(this, Login::class.java)
            intent.flags = Intent.FLAG_ACTIVITY_NEW_TASK or Intent.FLAG_ACTIVITY_CLEAR_TASK
            startActivity(intent)

        }

        if (Betting_status == "1") {
            howToPlayNavigationItem.visibility = View.VISIBLE
            whatsappBut.visibility = View.VISIBLE
            realplayStarlineBUT.visibility = View.VISIBLE
            // notificationicon.visibility = View.GONE

            menuItemAddfunds.visibility = View.VISIBLE
            menuItemTransferfunds.visibility = View.VISIBLE
            menuItemWithdrawfunds.visibility = View.VISIBLE
            menuItempaytm.visibility = View.VISIBLE
            menuItemphonepe.visibility = View.VISIBLE
            menuItemgpay.visibility = View.VISIBLE

            checkaccount?.visibility = View.VISIBLE
            userbalancetxt?.visibility = View.VISIBLE
            walleticon?.visibility = View.VISIBLE
            userbalancetxttop.visibility = View.VISIBLE
            walletNavigationItem.visibility = View.VISIBLE
            winHistoryNavigationItem.visibility = View.VISIBLE
            bidHistoryNavigationItem.visibility = View.VISIBLE
            gameRateNavigationItem.visibility = View.VISIBLE
            gameChartNavigationItem.visibility = View.GONE
            addFundButton.visibility = View.VISIBLE
            withdrawButton.visibility = View.VISIBLE
            gameBtn.visibility = View.VISIBLE
            walletLabel.visibility = View.VISIBLE
            upiLabal.visibility = View.VISIBLE
            userbalancetxttop.visibility = View.VISIBLE
        } else {
            walletLabel.visibility=View.GONE
            upiLabal.visibility=View.GONE
            gameBtn.visibility=View.GONE
            addFundButton.visibility=View.GONE
            howToPlayNavigationItem.visibility = View.GONE
            whatsappBut.visibility = View.GONE
            realplayStarlineBUT.visibility = View.INVISIBLE
            menuItemAddfunds.visibility = View.GONE
            menuItemTransferfunds.visibility = View.GONE
            menuItemWithdrawfunds.visibility = View.GONE
            // notificationicon.visibility = View.GONE
            menuItempaytm.visibility = View.GONE
            menuItemphonepe.visibility = View.GONE
            menuItemgpay.visibility = View.GONE

            walletNavigationItem.visibility = View.GONE
            winHistoryNavigationItem.visibility = View.GONE
            bidHistoryNavigationItem.visibility = View.GONE
            gameRateNavigationItem.visibility = View.GONE

            checkaccount?.visibility = View.GONE
            userbalancetxt?.visibility = View.GONE
            walleticon?.visibility = View.GONE
            userbalancetxttop.visibility = View.GONE
            gameChartNavigationItem.visibility = View.GONE
            withdrawButton.visibility = View.GONE
        }

        if (checkLogoutStatus == "1") {
            logoutSession()
        }
        if (checkSecurityPin == "1") {
            logoutSession()
        }
        if (!deviceArrayList.contains(checkDeviceId)) {
            logoutSession()
        }

        try {
            val floatCurrentVersion = if (appCurrentVersion != "empty") appCurrentVersion.replace(".", "").toInt() else 0
            val floatAppVersion = appVersion.replace(".", "").toInt()
            val floatAppMinimumVersion = if (appMinimumVersion != "empty") appMinimumVersion.replace(".", "").toInt() else 0

            if (floatAppVersion < floatAppMinimumVersion) {
                val show = showUpdateDialog("Hide")
                show.show()

            } else if (floatCurrentVersion > floatAppVersion) {
                if (checkUpdateFlag.check) {
                    checkUpdateFlag = CheckUpdateFlag(false)
                    val show = showUpdateDialog("show")
                    show.show()
                }
            }
        } catch (e: Exception) {
            e.printStackTrace()
            Log.e("VersionCheck", "Error parsing version: ${e.message}")
        }

    }

    private fun logoutSession() {
        session.clearSession()
        getSharedPreferences("SpecialBids", Context.MODE_PRIVATE).edit().clear().apply()
        
        val intent = Intent(this, Login::class.java)
        intent.flags = Intent.FLAG_ACTIVITY_NEW_TASK or Intent.FLAG_ACTIVITY_CLEAR_TASK
        startActivity(intent)
    }

    private fun retrofitgamedata() {
        myHideShowProgress(true)
        val jsonvalues = JsonObject()
        jsonvalues.addProperty("app_key", AppKeyHolderClass().getAppKey())
        jsonvalues.addProperty("env_type", env_type)
        jsonvalues.addProperty("unique_token", session.getSession_userid())

        RetrofitClient.service.getdashboardData(jsonvalues).enqueue(object : Callback<JsonObject> {
            @SuppressLint("SetTextI18n")
            override fun onResponse(
                call: Call<JsonObject>, response: Response<JsonObject>
            ) {
                if (response.isSuccessful) {

                    val status = response.body()?.get("status").toString().replace(
                        "\"", "")

                    if (status.equals("true")) {
                        val walletamt =
                            response.body()?.get("wallet_amt").toString().replace("\"", "")
                        userbalancetxt?.text = "\u20B9 $walletamt"
                        userbalancetxttop.text = "\u20B9 $walletamt"
                        val mobilenumber =
                            response.body()?.get("mobile_no").toString().replace(
                                "\"", "")

                        whatsapp_mobilenumber = mobilenumber
                        whatsappNumberTxt.text = mobilenumber
                        callButton?.text = mobilenumber
                        homeTelegram?.text = mobilenumber
                        wanumberButton?.text = mobilenumber

                        val telegramNumbers = response.body()?.get("telegram_no")?.asString
                        telegramNum = telegramNumbers.toString()

                        val maintainmessage =
                            response.body()?.get("app_maintainence_msg").toString()
                                .replace("\"", "")
                        val maintainstatus =
                            response.body()?.get("maintainence_msg_status").toString()
                                .replace("\"", "")
                        maintainMessage = maintainmessage
                        maintainStatus = maintainstatus
                        val Sharemsg =
                            response.body()?.get("share_msg").toString().replace("\"", "")
                        Share_msg = Sharemsg
                        val applink =
                            response.body()?.get("app_link").toString().replace("\"", "")
                        appLink = applink

                        val minimumAppVersion =
                            response.body()?.get("user_minimum_version")?.asString
                        val currentAppVersion =
                            response.body()?.get("user_current_version")?.asString
                        appCurrentVersion = currentAppVersion.toString()
                        appMinimumVersion = minimumAppVersion.toString()

                        val withdrowStatusRes =
                            response.body()?.get("withdraw_status").toString()

                        withdrowStatus = withdrowStatusRes
                        val trans = response.body()?.get("transfer_point_status").toString()
                            .replace("\"", "")
                        transferAmountStatus = trans
                        val betting = response.body()?.get("betting_status").toString()
                            .replace("\"", "")
                        Betting_status = betting
                        val accounts = response.body()?.get("account_block_status").toString()
                            .replace("\"", "")
                        accountBlockStatus = accounts
                        val updatemsg = response.body()?.get("message")?.asString.toString()
                        updateMessage = updatemsg
                        val updatelinkbtn =
                            response.body()?.get("link_btn_text")?.asString.toString()
                        updateLinkBtn = updatelinkbtn
                        val updateactionbtn =
                            response.body()?.get("action_btn_text")?.asString.toString()
                        updateActionBtn = updateactionbtn

                        val deviceArray = response.body()?.getAsJsonArray("device_result")!!
                        deviceArrayList.clear()
                        var j = 0
                        while (j < deviceArray.size()) {
                            val jsonObject = deviceArray[j] as JsonObject
                            j++
                            val device = jsonObject.get("device_id").toString().replace("\"", "")
                            val securityPin =
                                jsonObject.get("security_pin_status").toString().replace("\"", "")
                            val logoutStatus =
                                jsonObject.get("logout_status").toString().replace("\"", "")

                            if (device == checkDeviceId) {
                                checkSecurityPin = securityPin
                                checkLogoutStatus = logoutStatus
                            }
                            deviceArrayList.add(device)
                        }

                        var gameObject: JsonObject
                        val gamerateArrayObject = response.body()?.getAsJsonArray("result")!!
                        var i = 0
                        adapterArrayList.clear()
                        while (i < gamerateArrayObject.size()) {
                            gameObject = gamerateArrayObject[i] as JsonObject
                            i++
                            val opentime = gameObject.get("open_time").toString().replace(
                                "\"", "")
                            val closetime = gameObject.get("close_time").toString().replace(
                                "\"", "")
                            val gamename = gameObject.get("game_name").toString().replace(
                                "\"", "")
                            val gameopenResult = gameObject.get("open_result").toString().replace(
                                "\"", "")
                            val gamecloseResult = gameObject.get("close_result").toString().replace(
                                "\"", "")
                            var resultopenandclose: String
                            if (gameopenResult.equals("") && gamecloseResult.equals("")) {
                                resultopenandclose = "XXX-XX-XXX"
                            } else {
                                if (gameopenResult.equals("") && !gamecloseResult.equals("")) {
                                    resultopenandclose = "XXX-X" + gamecloseResult
                                } else if (!gameopenResult.equals("") && gamecloseResult.equals("")) {
                                    resultopenandclose = gameopenResult + "X-XXX"
                                } else {
                                    resultopenandclose = gameopenResult + gamecloseResult
                                }
                            }

                            val marketstatus = gameObject.get("msg").toString().replace(
                                "\"", "")
                            val weburl = gameObject.get("web_chart_url").toString().replace(
                                "\"", "")
                            val marketstate = gameObject.get("msg_status").toString().replace(
                                "\"", "")
                            val gameId = gameObject.get("game_id").toString().replace(
                                "\"", "")

                            adapterArrayList.add(
                                gamedataholder(
                                    opentime,
                                    closetime,
                                    gamename,
                                    resultopenandclose,
                                    marketstatus,
                                    weburl,
                                    marketstate,
                                    gameId,
                                    betting
                                )
                            )

                        }
                        // Update the list based on current selection
                        updateGameList()
                        myHideShowProgress(false)
                    } else {
                        Toast.makeText(
                            this@Home.applicationContext, "No Record Found!", Toast.LENGTH_LONG
                        ).show()
                        myHideShowProgress(false)
                    }
                }
                checkConditions()
            }

            override fun onFailure(call: Call<JsonObject>, t: Throwable) {
                Toast.makeText(
                    this@Home.applicationContext, "Unable to Connect to Internet", Toast.LENGTH_LONG
                ).show()
                myHideShowProgress(false)

            }
        })
    }

    private fun retrofitGaliDesawarData() {
        galiDesawarArrayList.clear()
        val jsonvalues = JsonObject()
        jsonvalues.addProperty("app_key", AppKeyHolderClass().getAppKey())
        jsonvalues.addProperty("env_type", env_type)

        val outerThis = this
        RetrofitClient.service.starlinegamedata(jsonvalues).enqueue(object : Callback<JsonObject> {
            @SuppressLint("SetTextI18n")
            override fun onResponse(
                call: Call<JsonObject>, response: Response<JsonObject>
            ) {
                if (response.isSuccessful && response.body() != null) {
                    // Gali Desawar API doesn't have "status" field, check for "result" array directly
                    val resultArray = response.body()?.getAsJsonArray("result")
                    if (resultArray != null && resultArray.size() > 0) {
                            var gameObject: JsonObject
                            var i = 0
                            while (i < resultArray.size()) {
                                gameObject = resultArray[i] as JsonObject
                                i++
                                val game_id = gameObject.get("game_id")?.toString()?.replace("\"", "") ?: ""
                                val game_name = gameObject.get("game_name")?.toString()?.replace("\"", "") ?: ""
                                val msg = gameObject.get("msg")?.toString()?.replace("\"", "") ?: ""
                                val msg_status = gameObject.get("msg_status")?.toString()?.replace("\"", "") ?: "0"
                                val open_result = gameObject.get("open_result")?.toString()?.replace("\"", "") ?: ""
                                val close_result = gameObject.get("close_result")?.toString()?.replace("\"", "") ?: ""
                                val open_time = gameObject.get("open_time")?.toString()?.replace("\"", "") ?: ""
                                
                            // Convert StarlineGamedataholder format to gamedataholder format
                            // Format: open_result-close_result (e.g., "450-90-120")
                            var resultopenandclose: String
                            if (open_result.isEmpty() && close_result.isEmpty()) {
                                resultopenandclose = "XXX-XX-XXX"
                            } else {
                                if (open_result.isEmpty() && close_result.isNotEmpty()) {
                                    // If only close_result, format as XXX-X{close_result}
                                    resultopenandclose = "XXX-X$close_result"
                                } else if (open_result.isNotEmpty() && close_result.isEmpty()) {
                                    // If only open_result, format as {open_result}X-XXX
                                    resultopenandclose = "${open_result}X-XXX"
                                } else {
                                    // Both present: combine them properly
                                    // Assuming format like "450-90" for open and "120" for close
                                    resultopenandclose = "$open_result-$close_result"
                                }
                            }
                                
                                // Get close_time if available, otherwise use empty
                                val close_time = if (gameObject.has("close_time") && !gameObject.get("close_time").isJsonNull) {
                                    gameObject.get("close_time").toString().replace("\"", "")
                                } else {
                                    ""
                                }
                                
                                // Get web_chart_url if available
                                val weburl = if (gameObject.has("web_chart_url") && !gameObject.get("web_chart_url").isJsonNull) {
                                    gameObject.get("web_chart_url").toString().replace("\"", "")
                                } else {
                                    response.body()?.get("web_galidessar_chart_url")?.toString()?.replace("\"", "") ?: ""
                                }

                                // Use Betting_status from main game data, or default to "1" if not set
                                val bettingStatus = if (outerThis.Betting_status.isNotEmpty()) outerThis.Betting_status else "1"

                                outerThis.galiDesawarArrayList.add(
                                    gamedataholder(
                                        open_time,
                                        close_time,
                                        game_name,
                                        resultopenandclose,
                                        msg,
                                        weburl,
                                        msg_status,
                                        game_id,
                                        bettingStatus
                                    )
                                )
                            }
                            android.util.Log.d("Home", "Gali Desawar: Loaded ${outerThis.galiDesawarArrayList.size} items")
                            // Always update the list if Gali Desawar is currently selected
                            if (outerThis.currentGameType == "gali") {
                                outerThis.updateGameList()
                            }
                        } else {
                            // Empty result array
                            android.util.Log.d("Home", "Gali Desawar: Empty result array")
                            if (outerThis.currentGameType == "gali") {
                                outerThis.updateGameList() // Update to show empty state
                            }
                        }
                    } else {
                        android.util.Log.e("Home", "Gali Desawar: Response not successful or null")
                        if (outerThis.currentGameType == "gali") {
                            outerThis.updateGameList() // Update to show empty state
                        }
                    }
            }

            override fun onFailure(call: Call<JsonObject>, t: Throwable) {
                android.util.Log.e("Home", "Gali Desawar API failed: ${t.message}", t)
                // Still update list to show empty state if Gali Desawar is selected
                if (outerThis.currentGameType == "gali") {
                    outerThis.updateGameList()
                }
            }
        })
    }

    private fun updateGameList() {
        val listToShow = if (currentGameType == "gali") {
            galiDesawarArrayList
        } else {
            adapterArrayList
        }
        
        // Only update if we have data
        if (listToShow.isNotEmpty()) {
            val adaptercalling = HomeRecyclerAdapter(applicationContext, listToShow)
            recyclerView.setHasFixedSize(true)
            adaptercalling.notifyDataSetChanged()
            recyclerView.adapter = adaptercalling
        } else {
            // If list is empty, still set adapter to show empty state
            val adaptercalling = HomeRecyclerAdapter(applicationContext, listToShow)
            recyclerView.setHasFixedSize(true)
            recyclerView.adapter = adaptercalling
        }
    }

    override fun onBackPressed() {
        AlertDialog.Builder(this).setMessage("Are you sure want to close application?")
            .setCancelable(false)
            .setPositiveButton("Yes"
            ) { _, _ -> call() }.setNegativeButton("No", null).show()
    }

    fun call() {
        super.onBackPressed()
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

    private fun showUpdateDialog(checkCondition: String): AlertDialog {
        val alert = AlertDialog.Builder(this)
        val myview = layoutInflater.inflate(R.layout.custom_dialog_app_update, null)
        alert.setView(myview)
        val message = myview.findViewById<TextView>(R.id.sucessmessage)
        val cancelbut = myview.findViewById<Button>(R.id.cancelBut)
        val updateBut = myview.findViewById<Button>(R.id.updateBut)
        cancelbut.text = updateActionBtn
        message.text = updateMessage
        updateBut.text = updateLinkBtn
        if (checkCondition == "Hide") {
            cancelbut.visibility = View.GONE
        }
        val alertDialog = alert.create()

        alertDialog.setCanceledOnTouchOutside(false)
        alertDialog.setCancelable(false)
        cancelbut.setOnClickListener {
            alertDialog.dismiss()
        }
        updateBut.setOnClickListener {
            startActivity(Intent(Intent.ACTION_VIEW, Uri.parse(appLink)))
        }
        return alertDialog
    }

    override fun onNavigationItemSelected(item: MenuItem): Boolean {
        drawerLayout.closeDrawer(GravityCompat.START)
        return true
    }

    private fun showdialog(upi_type: String): AlertDialog {
        val alert = AlertDialog.Builder(this)
        val myview = layoutInflater.inflate(R.layout.custom_dialog_box, null)
        alert.setView(myview)
        val phoneEd = myview.findViewById<EditText>(R.id.txt_input)
        val cancelbut = myview.findViewById<Button>(R.id.btn_cancel)
        val addphoneBut = myview.findViewById<Button>(R.id.btn_okay)

        val alertDialog = alert.create()
        if (upi_type == "1") {
            phoneEd.setText(registernumberget_Paytm)
            upiCode = 63254
        }
        if (upi_type == "2") {
            phoneEd.setText(registernumberget_Googlepay)
            upiCode = 25468
        }
        if (upi_type == "3") {
            phoneEd.setText(registernumberget_phonepe)
            upiCode = 10235
        }

        alertDialog.setCanceledOnTouchOutside(false)
        cancelbut.setOnClickListener {
            alertDialog.dismiss()
        }

        addphoneBut.setOnClickListener {
            phonenumerget = phoneEd.text.toString()
            if (phonenumerget.isEmpty()) {
                phoneEd.error = "Can't be empty!"
            } else {
                if (phonenumerget.length < 10) {
                    phoneEd.error = "Invalid number!"
                } else {
                    val intent = Intent(this, OtpWindow::class.java)
                    intent.putExtra("calling_activity", "UserWalletPaisa")
                    this.startActivityForResult(intent, upiCode)
                    alertDialog.dismiss()
                }
            }
        }

        return alertDialog
    }

    override fun onActivityResult(requestCode: Int, resultCode: Int, data: Intent?) {
        super.onActivityResult(requestCode, resultCode, data)
        if (requestCode == 63254) {
            if (resultCode == RESULT_OK) {
                val responseStatus = data?.getStringExtra("Result").toString()
                if (responseStatus == "Success") {
                    retrofitAddnumber(phonenumerget, "1")
                } else {
                    val snak = Snackbar.make(
                        findViewById(android.R.id.content),
                        "Something went wrong! \n Request is not processed",
                        Snackbar.LENGTH_LONG
                    )
                    val view: View = snak.view
                    val params = view.layoutParams as FrameLayout.LayoutParams
                    params.gravity = Gravity.CENTER_HORIZONTAL or Gravity.TOP
                    view.layoutParams = params
                    snak.setTextColor(Color.WHITE)
                    snak.setBackgroundTint(Color.RED)
                    snak.show()
                    Handler().postDelayed({}, 200)
                }
            }
            if (resultCode == RESULT_CANCELED) {
                val snak = Snackbar.make(
                    findViewById(android.R.id.content),
                    "Something went wrong! \n Request is not processed",
                    Snackbar.LENGTH_LONG
                )
                val view: View = snak.view
                val params = view.layoutParams as FrameLayout.LayoutParams
                params.gravity = Gravity.CENTER_HORIZONTAL or Gravity.TOP
                view.layoutParams = params
                snak.setTextColor(Color.WHITE)
                snak.setBackgroundTint(Color.RED)
                snak.show()
                Handler().postDelayed({}, 200)
            }

        }

        if (requestCode == 10235) {
            if (resultCode == RESULT_OK) {
                val responseStatus = data?.getStringExtra("Result").toString()
                if (responseStatus == "Success") {
                    retrofitAddnumber(phonenumerget, "3")
                } else {

                    val snak = Snackbar.make(
                        findViewById(android.R.id.content),
                        "Something went wrong! \n Request is not processed",
                        Snackbar.LENGTH_LONG
                    )
                    val view: View = snak.view
                    val params = view.layoutParams as FrameLayout.LayoutParams
                    params.gravity = Gravity.CENTER_HORIZONTAL or Gravity.TOP
                    view.layoutParams = params
                    snak.setTextColor(Color.WHITE)
                    snak.setBackgroundTint(Color.RED)
                    snak.show()
                    Handler().postDelayed({}, 200)
                }
            }
            if (resultCode == RESULT_CANCELED) {

                val snak = Snackbar.make(
                    findViewById(android.R.id.content),
                    "Something went wrong! \n Request is not processed",
                    Snackbar.LENGTH_LONG
                )
                val view: View = snak.view
                val params = view.layoutParams as FrameLayout.LayoutParams
                params.gravity = Gravity.CENTER_HORIZONTAL or Gravity.TOP
                view.layoutParams = params
                snak.setTextColor(Color.WHITE)
                snak.setBackgroundTint(Color.RED)
                snak.show()
                Handler().postDelayed({}, 200)
            }

        }

        if (requestCode == 25468) {
            if (resultCode == RESULT_OK) {
                val responseStatus = data?.getStringExtra("Result").toString()
                if (responseStatus == "Success") {
                    retrofitAddnumber(phonenumerget, "2")
                } else {
                    val snak = Snackbar.make(
                        findViewById(android.R.id.content),
                        "Something went wrong! \n Request is not processed",
                        Snackbar.LENGTH_LONG
                    )
                    val view: View = snak.view
                    val params = view.layoutParams as FrameLayout.LayoutParams
                    params.gravity = Gravity.CENTER_HORIZONTAL or Gravity.TOP
                    view.layoutParams = params
                    snak.setTextColor(Color.WHITE)
                    snak.setBackgroundTint(Color.RED)
                    snak.show()
                    Handler().postDelayed({}, 200)
                }
            }
            if (resultCode == RESULT_CANCELED) {

                val snak = Snackbar.make(
                    findViewById(android.R.id.content),
                    "Something went wrong! \n Request is not processed",
                    Snackbar.LENGTH_LONG
                )
                val view: View = snak.view
                val params = view.layoutParams as FrameLayout.LayoutParams
                params.gravity = Gravity.CENTER_HORIZONTAL or Gravity.TOP
                view.layoutParams = params
                snak.setTextColor(Color.WHITE)
                snak.setBackgroundTint(Color.RED)
                snak.show()
                Handler().postDelayed({}, 200)
            }

        }
    }

    private fun retrofitAddnumber(phonenumerget: String, upi_type: String) {
        myHideShowProgress(true)
        val jsonvalues = JsonObject()
        jsonvalues.addProperty("app_key", AppKeyHolderClass().getAppKey())
        jsonvalues.addProperty("env_type", env_type)
        jsonvalues.addProperty("unique_token", session.getSession_userid())
        jsonvalues.addProperty("upi_type", upi_type)
        if (upi_type.equals("1")) {
            jsonvalues.addProperty("paytm_no", phonenumerget)
            jsonvalues.addProperty("google_pay_no", "")
            jsonvalues.addProperty("phon_pay_no", "")
        } else if (upi_type.equals("2")) {
            jsonvalues.addProperty("paytm_no", "")
            jsonvalues.addProperty("google_pay_no", phonenumerget)
            jsonvalues.addProperty("phon_pay_no", "")
        } else {
            jsonvalues.addProperty("paytm_no", "")
            jsonvalues.addProperty("google_pay_no", "")
            jsonvalues.addProperty("phon_pay_no", phonenumerget)
        }
        val outerThis = this
        RetrofitClient.service.AddusernumberAPI(jsonvalues).enqueue(object : Callback<JsonObject> {
            override fun onResponse(
                call: Call<JsonObject>, response: Response<JsonObject>
            ) {
                if (response.isSuccessful) {
                    val status = response.body()?.get("status").toString().replace("\"", "")
                    val msg = response.body()?.get("msg").toString().replace("\"", "")
                    if (status.equals("true")) {
                        if (upi_type.equals("1")) {
                            outerThis.registernumberget_Paytm = phonenumerget
                        } else if (upi_type.equals("2")) {
                            outerThis.registernumberget_Googlepay = phonenumerget
                        } else {
                            outerThis.registernumberget_phonepe = phonenumerget
                        }

                        Toast.makeText(
                            outerThis, msg, Toast.LENGTH_LONG
                        ).show()

                        outerThis.myHideShowProgress(false)
                    } else {
                        Toast.makeText(
                            outerThis, "Invalid User!", Toast.LENGTH_LONG
                        ).show()
                        outerThis.myHideShowProgress(false)
                    }

                }

            }

            override fun onFailure(call: Call<JsonObject>, t: Throwable) {
                Toast.makeText(
                    outerThis, "Unable to Connect to Internet", Toast.LENGTH_LONG
                ).show()
                outerThis.myHideShowProgress(false)

            }
        })
    }

    private fun retrofitCheckNumber() {
        myHideShowProgress(true)
        val jsonvalues = JsonObject()
        jsonvalues.addProperty("app_key", AppKeyHolderClass().getAppKey())
        jsonvalues.addProperty("env_type", env_type)
        jsonvalues.addProperty("unique_token", session.getSession_userid())

        val outerThis = this
        RetrofitClient.service.CheckuserUpinumberAPI(jsonvalues)
            .enqueue(object : Callback<JsonObject> {
                override fun onResponse(
                    call: Call<JsonObject>, response: Response<JsonObject>
                ) {
                    if (response.isSuccessful) {
                        val status =
                            response.body()?.get("status").toString().replace("\"", "")

                        if (status.equals("true")) {
                            val paymentdetailarray =
                                response.body()?.getAsJsonArray("payment_details")
                            val itemsjsonobject: JsonObject
                            itemsjsonobject = paymentdetailarray?.get(0) as JsonObject
                            val paytmno =
                                itemsjsonobject.get("paytm_number").toString().replace("\"", "")
                            val googleno = itemsjsonobject.get("google_pay_number").toString()
                                .replace("\"", "")
                            val phonepeno =
                                itemsjsonobject.get("phone_pay_number").toString().replace("\"", "")

                            outerThis.registernumberget_Paytm = paytmno
                            outerThis.registernumberget_Googlepay = googleno
                            outerThis.registernumberget_phonepe = phonepeno

                            outerThis.myHideShowProgress(false)
                        } else {

                            outerThis.myHideShowProgress(false)
                        }

                    }

                }

                override fun onFailure(call: Call<JsonObject>, t: Throwable) {
                    Toast.makeText(
                        outerThis, "Unable to Connect to Internet", Toast.LENGTH_LONG
                    ).show()
                    outerThis.myHideShowProgress(false)

                }
            })

    }

    private fun retrofitRefreshAmt() {
        myHideShowProgress(true)
        val jsonvalues = JsonObject()
        jsonvalues.addProperty("app_key", AppKeyHolderClass().getAppKey())
        jsonvalues.addProperty("env_type", env_type)
        jsonvalues.addProperty("unique_token", session.getSession_userid())

        val outerThis = this
        RetrofitClient.service.refreshAmtApi(jsonvalues).enqueue(object : Callback<JsonObject> {
            override fun onResponse(
                call: Call<JsonObject>, response: Response<JsonObject>
            ) {
                if (response.isSuccessful) {
                    val status = response.body()?.get("status").toString().replace("\"", "")
                    val msg = response.body()?.get("msg").toString().replace("\"", "")
                    if (status.equals("true")) {
                        response.body()?.get("wallet_amt").toString().replace("\"", "")

                        val min_transfer =
                            response.body()?.get("min_transfer").toString().replace("\"", "")
                        val max_transfer =
                            response.body()?.get("max_transfer").toString().replace("\"", "")
                        val min_Withdraw = response.body()?.get("min_withdrawal").toString()
                            .replace("\"", "")
                        val max_Withdraw = response.body()?.get("max_withdrawal").toString()
                            .replace("\"", "")
                        outerThis.minTransfer = min_transfer
                        outerThis.Max_Transfer = max_transfer
                        outerThis.Min_Withdraw = min_Withdraw
                        outerThis.maxWithdraw = max_Withdraw

                        outerThis.myHideShowProgress(false)
                    } else {
                        Toast.makeText(
                            outerThis, msg, Toast.LENGTH_LONG
                        ).show()
                        outerThis.myHideShowProgress(false)
                    }
                }

            }

            override fun onFailure(call: Call<JsonObject>, t: Throwable) {
                Toast.makeText(
                    outerThis, "Unable to Connect to Internet", Toast.LENGTH_LONG
                ).show()
                outerThis.myHideShowProgress(false)

            }
        })
    }

}