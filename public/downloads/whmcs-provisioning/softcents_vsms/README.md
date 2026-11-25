# Softcents Voice SMS — WHMCS Provisioning & Billing Module (`softcents_vsms`)

Sell Voice SMS accounts, Reseller accounts, and Balance Top-Up packages directly through WHMCS with automatic order provisioning, invoice renewal credits, suspend/unsuspend/terminate, and 1-Click SSO login.

## 1. Installation in WHMCS
1. Upload the `softcents_vsms` folder into your WHMCS server modules directory:
   ```
   /path/to/whmcs/modules/servers/softcents_vsms/
   ```
2. Verify files inside `/modules/servers/softcents_vsms/`:
   - `softcents_vsms.php`
   - `whmcs.json`
   - `lib/ProvisioningClient.php`
   - `templates/overview.tpl`

## 2. Generate API Token in Voice SMS Portal
1. Log in to **https://vsms.softcents.com/superadmin** (or Reseller Portal `/sp`).
2. Open **WHMCS & API Integration** in the sidebar.
3. Add your WHMCS Server IP to **API IP Whitelist** (if IP whitelisting is enabled).
4. Click **Create WHMCS API Token** and copy the Bearer Token.

## 3. Add Server in WHMCS
1. In WHMCS Admin, go to **Configuration (Setup) > Products/Services > Servers > Add New Server**.
2. Set:
   - **Name**: `Softcents Voice SMS`
   - **Hostname**: `vsms.softcents.com`
   - **Module**: `Softcents Voice SMS (Provisioning)`
   - **Access Hash**: Paste your **API Bearer Token**
   - **Secure**: Check **Tick to use SSL Mode for Connections**
3. Click **Test Connection** to confirm connectivity, then **Save Changes**.
4. Create a **Server Group** (e.g. `Voice SMS Servers`) and add this server to it.

## 4. Create Voice SMS Products / Packages in WHMCS
1. Go to **Configuration > Products/Services > Products/Services > Create a New Product**.
   - **Product Type**: `Other`
   - **Product Name**: e.g. `Voice SMS Starter (500 BDT)` or `Voice SMS Balance Top-Up`
   - **Module**: `Softcents Voice SMS (Provisioning)`
   - **Server Group**: `Voice SMS Servers`
2. Configure **Module Settings**:
   - **Account Type**: `Customer (user)`, `Reseller (sp)`, or `Sub-Reseller (ssp)`
   - **Tariff Plan**: Select a plan from `vsms.softcents.com`
   - **Initial Balance (BDT)**: Wallet credit added when the order is paid/provisioned
   - **Renewal Balance (BDT)**: Optional credit added automatically on every recurring invoice renewal
   - **Default Caller ID / Extra Caller IDs**: Caller CLIs assigned automatically to the customer
   - **Existing Account Behavior**: `Top-Up & Link Existing Account (by Email)` (recommended so returning clients can order balance packs!)
3. *(Optional) Configurable Options for Custom Balance Orders*:
   - Create a Configurable Option named `Balance` (or `Credit` / `Amount`) with dropdown/quantity values (e.g. `500|500 BDT`, `1000|1000 BDT`, `5000|5000 BDT`).
   - Customers can choose their Voice SMS credit amount at checkout, and WHMCS will credit the exact chosen amount automatically!
