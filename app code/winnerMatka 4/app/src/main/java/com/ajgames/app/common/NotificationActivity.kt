package com.ajgames.app.common

import androidx.appcompat.app.AppCompatActivity
import android.os.Bundle
import android.view.View
import android.view.Window
import android.view.WindowManager
import android.widget.ImageView
import android.widget.RelativeLayout
import androidx.core.content.ContextCompat
import androidx.recyclerview.widget.LinearLayoutManager
import androidx.recyclerview.widget.RecyclerView
import com.ajgames.app.AdapterSare.NotificationAdapter
import com.ajgames.app.R
import com.ajgames.app.retrofit.AppKeyHolderClass
import com.ajgames.app.retrofit.RetrofitClient
import com.ajgames.app.session.MySession
import com.google.gson.JsonObject
import retrofit2.Call
import retrofit2.Callback
import retrofit2.Response

class NotificationActivity : AppCompatActivity() {
    lateinit var backButton: ImageView
    lateinit var recyclerView: RecyclerView
    lateinit var progressBar: RelativeLayout

    override fun onCreate(savedInstanceState: Bundle?) {
        requestWindowFeature(Window.FEATURE_NO_TITLE)
        supportActionBar?.hide()
        super.onCreate(savedInstanceState)
        setContentView(R.layout.activity_notification)
        
        // Set status bar color to match mainColor
        window.statusBarColor = ContextCompat.getColor(this, R.color.mainColor)
        
        initValues()
        setupRecyclerView()
        
        backButton.setOnClickListener {
            onBackPressed()
        }
    }

    private fun initValues() {
        backButton = findViewById(R.id.notification_back_button)
        recyclerView = findViewById(R.id.notification_recyclerview)
        progressBar = findViewById(R.id.progressbar2)
    }

    private fun setupRecyclerView() {
        // Implement API call
        myHideShowProgress(true)
        val jsonValues = JsonObject()
        jsonValues.addProperty("app_key", AppKeyHolderClass().getAppKey())
        jsonValues.addProperty("env_type", RetrofitClient.env_type)
        jsonValues.addProperty("unique_token", MySession(this).getSession_userid())

        RetrofitClient.service.getnotice(jsonValues).enqueue(object : Callback<JsonObject> {
            override fun onResponse(call: Call<JsonObject>, response: Response<JsonObject>) {
                if (response.isSuccessful) {
                    val status = response.body()?.get("status")?.asBoolean
                    if (status == true) {
                        val notificationArray = response.body()?.getAsJsonArray("notices")
                        val notificationList = ArrayList<NotificationItem>()

                        notificationArray?.forEach {
                            val obj = it.asJsonObject
                            val title = if (obj.has("notice_title") && !obj.get("notice_title").isJsonNull) obj.get("notice_title").asString else "Notification"
                            val msg = if (obj.has("notice_msg") && !obj.get("notice_msg").isJsonNull) obj.get("notice_msg").asString else ""
                            val date = if (obj.has("insert_date") && !obj.get("insert_date").isJsonNull) obj.get("insert_date").asString else ""
                            notificationList.add(NotificationItem(title, msg, date))
                        }

                        val layoutManager = LinearLayoutManager(this@NotificationActivity)
                        layoutManager.orientation = LinearLayoutManager.VERTICAL
                        recyclerView.layoutManager = layoutManager
                        recyclerView.adapter = NotificationAdapter(notificationList)

                        // Save the count of notifications to SharedPreferences to handle badge
                        val sharedPreferences = getSharedPreferences("NotificationPrefs", MODE_PRIVATE)
                        val editor = sharedPreferences.edit()
                        editor.putInt("last_notification_count", notificationList.size)
                        editor.apply()

                    } else {
                        // Handle empty or error state
                         android.widget.Toast.makeText(this@NotificationActivity, "No Notifications Found", android.widget.Toast.LENGTH_SHORT).show()
                    }
                    myHideShowProgress(false)
                }
            }

            override fun onFailure(call: Call<JsonObject>, t: Throwable) {
                myHideShowProgress(false)
                 android.widget.Toast.makeText(this@NotificationActivity, "Unable to connect", android.widget.Toast.LENGTH_SHORT).show()
            }
        })
    }

    private fun myHideShowProgress(check: Boolean) {
        if (check) {
            progressBar.visibility = View.VISIBLE
            window.setFlags(WindowManager.LayoutParams.FLAG_NOT_TOUCHABLE, WindowManager.LayoutParams.FLAG_NOT_TOUCHABLE)
        } else {
            progressBar.visibility = View.GONE
            window.clearFlags(WindowManager.LayoutParams.FLAG_NOT_TOUCHABLE)
        }
    }

    data class NotificationItem(
        val title: String,
        val msg: String,
        val date: String
    )
}
