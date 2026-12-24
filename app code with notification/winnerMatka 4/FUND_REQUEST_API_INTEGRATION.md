# Fund Request API Integration

## Overview
Added new `api-fund-request-add` API endpoint integration to the FundAdd screen. This replaces the old UPI payment flow with a new payment gateway that provides a payment URL.

## Changes Made

### 1. API Interface (`Api.kt`)
**File:** `/app/src/main/java/com/ajgames/app/retrofit/Api.kt`

Added new API endpoint:
```kotlin
@POST("api-fund-request-add")
fun Addfund_request_add_Api(@Body fundRequest: JsonObject): Call<JsonObject>
```

### 2. FundAdd Activity (`FundAdd.kt`)
**File:** `/app/src/main/java/com/ajgames/app/addTranfer/FundAdd.kt`

#### Modified Proceed Button Logic
- Removed old UPI ID validation and `payUsingUpi()` call
- Now calls `callFundRequestAddApi()` when user clicks proceed

#### New Function: `callFundRequestAddApi()`
This function:
1. Validates the amount (min/max checks)
2. Calls the API with required parameters:
   - `app_key`: Application key
   - `env_type`: Environment type (live/test)
   - `unique_token`: User login token
   - `request_amount`: Amount to add

3. Handles the response:
   - Extracts `payment_url` from response
   - Opens the payment URL in device browser using `Intent.ACTION_VIEW`
   - Shows success/error messages via Snackbar

## API Request Format
```json
{
  "app_key": "YOUR_APP_KEY",
  "env_type": "live",
  "unique_token": "USER_LOGIN_TOKEN",
  "request_amount": 100
}
```
**Note:** `request_amount` is sent as an integer, not a string.

## API Response Format
```json
{
  "status": true,
  "msg": "Order Created",
  "fund_request_id": 15,
  "request_number": "4587963210",
  "payment_url": "https://merchant.upigateway.com/gateway/pay/xxxx"
}
```

## User Flow
1. User enters amount in FundAdd screen
2. User clicks "Proceed" button
3. App validates amount against min/max limits
4. App calls `api-fund-request-add` API
5. On success, app opens payment URL in browser
6. User completes payment in browser
7. User returns to app (payment confirmation handled separately)

## Notes
- The old UPI payment flow (Google Pay, PhonePe, Other UPI) has been replaced
- Payment is now handled via external payment gateway URL
- The `payUsingUpi()`, `googlepay_payment()`, and `Phonepe_payment()` functions are still present but no longer called from the proceed button
- Payment confirmation/callback handling may need to be implemented separately based on your payment gateway's requirements
