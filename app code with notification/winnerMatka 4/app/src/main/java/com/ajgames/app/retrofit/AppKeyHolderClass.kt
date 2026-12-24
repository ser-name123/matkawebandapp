package com.ajgames.app.retrofit

class AppKeyHolderClass {
    companion object {
        var appKey: String = "SgRTXsywVmWteEBLlYWecwgbDiHwlh"
    }
    fun getAppKey(): String {
        return appKey
    }
    fun setAppKey(appKey2: String) {
        appKey = appKey2
    }
}

