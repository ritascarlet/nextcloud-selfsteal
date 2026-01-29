<?php
session_start();

if (!isset($_SESSION['requesttoken'])) {
    $_SESSION['requesttoken'] = base64_encode(random_bytes(32)) . ':' . base64_encode(random_bytes(32));
}

// Handle login POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['user']) && isset($_POST['password'])) {
    if (!isset($_POST['requesttoken']) || $_POST['requesttoken'] !== $_SESSION['requesttoken']) {
        $_SESSION['loginMessages'] = [
            'errors' => ['csrfCheckFailed'],
            'messages' => []
        ];
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }

    $username = trim($_POST['user'] ?? '');
    
    // Это заглушка - любой логин/пароль будет отклонён
    $_SESSION['loginMessages'] = [
        'errors' => ['invalidpassword'],
        'messages' => []
    ];
    header('Location: ' . $_SERVER['PHP_SELF'] . '?user=' . urlencode($username));
    exit;
}

$loginMessages = $_SESSION['loginMessages'] ?? ['errors' => [], 'messages' => []];
unset($_SESSION['loginMessages']);
$user = htmlspecialchars($_GET['user'] ?? '', ENT_QUOTES, 'UTF-8');
$hasError = in_array('invalidpassword', $loginMessages['errors'] ?? []);
$csrfError = in_array('csrfCheckFailed', $loginMessages['errors'] ?? []);
$requestToken = htmlspecialchars($_SESSION['requesttoken']);
?>
<!DOCTYPE html>
<html class="ng-csp" data-placeholder-focus="false" lang="ru" data-locale="ru" translate="no"><head data-requesttoken="<?php echo $requestToken; ?>">
    <meta charset="utf-8">
    <title>
        Войти – Nextcloud		</title>
    <meta name="csp-nonce" nonce="">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0">
            <meta name="apple-itunes-app" content="app-id=1125420102">
            <meta name="theme-color" content="#00679e">
    <link rel="icon" href="core/img/favicon.ico">
    <link rel="apple-touch-icon" href="core/img/favicon-touch.png">
    <link rel="mask-icon" sizes="any" href="core/img/favicon-mask.svg" color="#00679e">
    <link rel="stylesheet" href="core/css/server.css">
    <link rel="stylesheet" href="apps/theming/css/default.css">
    <link rel="stylesheet" href="core/css/guest.css">
    <link rel="stylesheet" href="apps/theming/theme/default.css">
    <link rel="stylesheet" media="(prefers-color-scheme: light)" href="apps/theming/theme/light.css">
    <link rel="stylesheet" media="(prefers-color-scheme: dark)" href="apps/theming/theme/dark.css">
<script nonce="">
var _oc_debug=false;
var _oc_isadmin=false;
var backendAllowsPasswordConfirmation=true;
var oc_dataURL=false;
var _oc_webroot="";
var _oc_appswebroots={"activity":"/apps/activity","app_api":"/apps/app_api","bruteforcesettings":"/apps/bruteforcesettings","circles":"/apps/circles","cloud_federation_api":"/apps/cloud_federation_api","comments":"/apps/comments","contactsinteraction":"/apps/contactsinteraction","dashboard":"/apps/dashboard","dav":"/apps/dav","federatedfilesharing":"/apps/federatedfilesharing","federation":"/apps/federation","files":"/apps/files","files_downloadlimit":"/apps/files_downloadlimit","files_pdfviewer":"/apps/files_pdfviewer","files_reminders":"/apps/files_reminders","files_sharing":"/apps/files_sharing","files_trashbin":"/apps/files_trashbin","files_versions":"/apps/files_versions","firstrunwizard":"/apps/firstrunwizard","logreader":"/apps/logreader","lookup_server_connector":"/apps/lookup_server_connector","nextcloud_announcements":"/apps/nextcloud_announcements","notifications":"/apps/notifications","oauth2":"/apps/oauth2","password_policy":"/apps/password_policy","photos":"/apps/photos","privacy":"/apps/privacy","profile":"/apps/profile","provisioning_api":"/apps/provisioning_api","recommendations":"/apps/recommendations","related_resources":"/apps/related_resources","serverinfo":"/apps/serverinfo","settings":"/apps/settings","sharebymail":"/apps/sharebymail","support":"/apps/support","survey_client":"/apps/survey_client","systemtags":"/apps/systemtags","text":"/apps/text","theming":"/apps/theming","twofactor_backupcodes":"/apps/twofactor_backupcodes","updatenotification":"/apps/updatenotification","user_status":"/apps/user_status","viewer":"/apps/viewer","weather_status":"/apps/weather_status","webhook_listeners":"/apps/webhook_listeners","workflowengine":"/apps/workflowengine"};
var datepickerFormatDate="dd.MM.y";
var nc_lastLogin=0;
var nc_pageLoad=1769694127;
var dayNames=["\u0412\u043e\u0441\u043a\u0440\u0435\u0441\u0435\u043d\u044c\u0435","\u041f\u043e\u043d\u0435\u0434\u0435\u043b\u044c\u043d\u0438\u043a","\u0412\u0442\u043e\u0440\u043d\u0438\u043a","\u0421\u0440\u0435\u0434\u0430","\u0427\u0435\u0442\u0432\u0435\u0440\u0433","\u041f\u044f\u0442\u043d\u0438\u0446\u0430","\u0421\u0443\u0431\u0431\u043e\u0442\u0430"];
var dayNamesShort=["\u0412\u0441.","\u041f\u043d.","\u0412\u0442.","\u0421\u0440.","\u0427\u0442.","\u041f\u0442.","\u0421\u0431."];
var dayNamesMin=["\u0412\u0441","\u041f\u043d","\u0412\u0442","\u0421\u0440","\u0427\u0442","\u041f\u0442","\u0421\u0431"];
var monthNames=["\u042f\u043d\u0432\u0430\u0440\u044c","\u0424\u0435\u0432\u0440\u0430\u043b\u044c","\u041c\u0430\u0440\u0442","\u0410\u043f\u0440\u0435\u043b\u044c","\u041c\u0430\u0439","\u0418\u044e\u043d\u044c","\u0418\u044e\u043b\u044c","\u0410\u0432\u0433\u0443\u0441\u0442","\u0421\u0435\u043d\u0442\u044f\u0431\u0440\u044c","\u041e\u043a\u0442\u044f\u0431\u0440\u044c","\u041d\u043e\u044f\u0431\u0440\u044c","\u0414\u0435\u043a\u0430\u0431\u0440\u044c"];
var monthNamesShort=["\u042f\u043d\u0432.","\u0424\u0435\u0432.","\u041c\u0430\u0440.","\u0410\u043f\u0440.","\u041c\u0430\u0439","\u0418\u044e\u043d.","\u0418\u044e\u043b.","\u0410\u0432\u0433.","\u0421\u0435\u043d.","\u041e\u043a\u0442.","\u041d\u043e\u044f\u0431.","\u0414\u0435\u043a."];
var firstDay=1;
var _oc_config={"blacklist_files_regex":"\\.(part|filepart)$","forbidden_filename_characters":["\\","\/"],"auto_logout":false,"loglevel":2,"lost_password_link":null,"modRewriteWorking":true,"no_unsupported_browser_warning":false,"session_keepalive":true,"session_lifetime":1440,"sharing.maxAutocompleteResults":25,"sharing.minSearchStringLength":0,"version":"32.0.5.0","versionstring":"32.0.5","enable_non-accessible_features":true};
var oc_appconfig={"core":{"defaultExpireDateEnabled":false,"defaultExpireDate":null,"defaultExpireDateEnforced":null,"enforcePasswordForPublicLink":false,"enableLinkPasswordByDefault":false,"sharingDisabledForUser":false,"resharingAllowed":true,"remoteShareAllowed":true,"federatedCloudShareDoc":"https:\/\/docs.nextcloud.com\/server\/32\/go.php?to=user-sharing-federated","allowGroupSharing":true,"defaultInternalExpireDateEnabled":false,"defaultInternalExpireDate":null,"defaultInternalExpireDateEnforced":null,"defaultRemoteExpireDateEnabled":false,"defaultRemoteExpireDate":null,"defaultRemoteExpireDateEnforced":null},"files":{"max_chunk_size":104857600}};
var _theme={"entity":"Nextcloud","name":"Nextcloud","productName":"Nextcloud","title":"Nextcloud","baseUrl":"https:\/\/nextcloud.com","syncClientUrl":"https:\/\/nextcloud.com\/install\/#install-clients","docBaseUrl":"https:\/\/docs.nextcloud.com","docPlaceholderUrl":"https:\/\/docs.nextcloud.com\/server\/32\/go.php?to=PLACEHOLDER","slogan":"\u043d\u0430\u0434\u0451\u0436\u043d\u044b\u0439 \u0434\u043e\u043c \u0434\u043b\u044f \u0432\u0441\u0435\u0445 \u0432\u0430\u0448\u0438\u0445 \u0434\u0430\u043d\u043d\u044b\u0445","logoClaim":"","folder":""};

</script>
    <meta property="og:title" content="Nextcloud"><meta property="og:description" content="надёжный дом для всех ваших данных"><meta property="og:site_name" content="Nextcloud"><meta property="og:type" content="website"><meta property="og:image" content="core/img/favicon-touch.png"><meta name="referrer" content="same-origin"><meta name="color-scheme" content="light dark">	<style>/**
* SPDX-FileCopyrightText: 2019 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/**
* SPDX-FileCopyrightText: 2021 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/*
* Ensure proper alignment of the vue material icons
*/
.material-design-icon {
display: flex;
align-self: center;
justify-self: center;
align-items: center;
justify-content: center;
}

/** When having the small dialog style we override the modal styling so dialogs look more dialog like */
@media only screen and (max-width: 512px) {
.dialog__modal .modal-wrapper--small .modal-container {
width: fit-content;
height: unset;
max-height: 90%;
position: relative;
top: unset;
border-radius: var(--border-radius-element);
}
}/**
* SPDX-FileCopyrightText: 2019 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/**
* SPDX-FileCopyrightText: 2021 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/*
* Ensure proper alignment of the vue material icons
*/
.material-design-icon[data-v-ca0b8eba] {
display: flex;
align-self: center;
justify-self: center;
align-items: center;
justify-content: center;
}
.dialog[data-v-ca0b8eba] {
height: 100%;
width: 100%;
display: flex;
flex-direction: column;
justify-content: space-between;
overflow: hidden;
}
.dialog__modal[data-v-ca0b8eba] .modal-wrapper .modal-container {
display: flex !important;
padding-block: 4px 0;
padding-inline: 12px 0;
}
.dialog__modal[data-v-ca0b8eba] .modal-wrapper .modal-container__content {
display: flex;
flex-direction: column;
overflow: hidden;
}
.dialog__wrapper[data-v-ca0b8eba] {
display: flex;
flex-direction: row;
flex: 1;
min-height: 0;
overflow: hidden;
}
.dialog__wrapper--collapsed[data-v-ca0b8eba] {
flex-direction: column;
}
.dialog__navigation[data-v-ca0b8eba] {
display: flex;
flex-shrink: 0;
}
.dialog__wrapper:not(.dialog__wrapper--collapsed) .dialog__navigation[data-v-ca0b8eba] {
flex-direction: column;
overflow: hidden auto;
height: 100%;
min-width: 200px;
margin-inline-end: 20px;
}
.dialog__wrapper.dialog__wrapper--collapsed .dialog__navigation[data-v-ca0b8eba] {
flex-direction: row;
justify-content: space-between;
overflow: auto hidden;
width: 100%;
min-width: 100%;
}
.dialog__name[data-v-ca0b8eba] {
font-size: 21px;
text-align: center;
height: fit-content;
min-height: var(--default-clickable-area);
line-height: var(--default-clickable-area);
overflow-wrap: break-word;
margin-block: 0 12px;
}
.dialog__content[data-v-ca0b8eba] {
flex: 1;
min-height: 0;
overflow: auto;
padding-inline-end: 12px;
}
.dialog__text[data-v-ca0b8eba] {
padding-block-end: 6px;
}
.dialog__actions[data-v-ca0b8eba] {
display: flex;
gap: 6px;
align-content: center;
justify-content: end;
width: 100%;
max-width: 100%;
padding-inline: 0 12px;
margin-inline: 0;
margin-block: 0;
}
.dialog__actions[data-v-ca0b8eba]:not(:empty) {
margin-block: 6px 12px;
}
@media only screen and (max-width: 512px) {
.dialog__name[data-v-ca0b8eba] {
text-align: start;
margin-inline-end: var(--default-clickable-area);
}
}
/*# sourceMappingURL=data:application/json;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIndlYnBhY2s6Ly8uL25vZGVfbW9kdWxlcy9AbmV4dGNsb3VkL2RpYWxvZ3Mvbm9kZV9tb2R1bGVzL0BuZXh0Y2xvdWQvdnVlL2Rpc3QvYXNzZXRzL05jRGlhbG9nLUQzZkFYMUZzLmNzcyJdLCJuYW1lcyI6W10sIm1hcHBpbmdzIjoiQUFBQTs7O0VBR0U7QUFDRjs7O0VBR0U7QUFDRjs7Q0FFQztBQUNEO0VBQ0UsYUFBYTtFQUNiLGtCQUFrQjtFQUNsQixvQkFBb0I7RUFDcEIsbUJBQW1CO0VBQ25CLHVCQUF1QjtBQUN6Qjs7QUFFQSx1R0FBdUc7QUFDdkc7QUFDQTtJQUNJLGtCQUFrQjtJQUNsQixhQUFhO0lBQ2IsZUFBZTtJQUNmLGtCQUFrQjtJQUNsQixVQUFVO0lBQ1YsMkNBQTJDO0FBQy9DO0FBQ0EsQ0FBQzs7O0VBR0M7QUFDRjs7O0VBR0U7QUFDRjs7Q0FFQztBQUNEO0VBQ0UsYUFBYTtFQUNiLGtCQUFrQjtFQUNsQixvQkFBb0I7RUFDcEIsbUJBQW1CO0VBQ25CLHVCQUF1QjtBQUN6QjtBQUNBO0VBQ0UsWUFBWTtFQUNaLFdBQVc7RUFDWCxhQUFhO0VBQ2Isc0JBQXNCO0VBQ3RCLDhCQUE4QjtFQUM5QixnQkFBZ0I7QUFDbEI7QUFDQTtFQUNFLHdCQUF3QjtFQUN4QixvQkFBb0I7RUFDcEIsc0JBQXNCO0FBQ3hCO0FBQ0E7RUFDRSxhQUFhO0VBQ2Isc0JBQXNCO0VBQ3RCLGdCQUFnQjtBQUNsQjtBQUNBO0VBQ0UsYUFBYTtFQUNiLG1CQUFtQjtFQUNuQixPQUFPO0VBQ1AsYUFBYTtFQUNiLGdCQUFnQjtBQUNsQjtBQUNBO0VBQ0Usc0JBQXNCO0FBQ3hCO0FBQ0E7RUFDRSxhQUFhO0VBQ2IsY0FBYztBQUNoQjtBQUNBO0VBQ0Usc0JBQXNCO0VBQ3RCLHFCQUFxQjtFQUNyQixZQUFZO0VBQ1osZ0JBQWdCO0VBQ2hCLHVCQUF1QjtBQUN6QjtBQUNBO0VBQ0UsbUJBQW1CO0VBQ25CLDhCQUE4QjtFQUM5QixxQkFBcUI7RUFDckIsV0FBVztFQUNYLGVBQWU7QUFDakI7QUFDQTtFQUNFLGVBQWU7RUFDZixrQkFBa0I7RUFDbEIsbUJBQW1CO0VBQ25CLHlDQUF5QztFQUN6QywwQ0FBMEM7RUFDMUMseUJBQXlCO0VBQ3pCLG9CQUFvQjtBQUN0QjtBQUNBO0VBQ0UsT0FBTztFQUNQLGFBQWE7RUFDYixjQUFjO0VBQ2Qsd0JBQXdCO0FBQzFCO0FBQ0E7RUFDRSxzQkFBc0I7QUFDeEI7QUFDQTtFQUNFLGFBQWE7RUFDYixRQUFRO0VBQ1IscUJBQXFCO0VBQ3JCLG9CQUFvQjtFQUNwQixXQUFXO0VBQ1gsZUFBZTtFQUNmLHNCQUFzQjtFQUN0QixnQkFBZ0I7RUFDaEIsZUFBZTtBQUNqQjtBQUNBO0VBQ0Usc0JBQXNCO0FBQ3hCO0FBQ0E7QUFDQTtJQUNJLGlCQUFpQjtJQUNqQixnREFBZ0Q7QUFDcEQ7QUFDQSIsInNvdXJjZXNDb250ZW50IjpbIi8qKlxuICogU1BEWC1GaWxlQ29weXJpZ2h0VGV4dDogMjAxOSBOZXh0Y2xvdWQgR21iSCBhbmQgTmV4dGNsb3VkIGNvbnRyaWJ1dG9yc1xuICogU1BEWC1MaWNlbnNlLUlkZW50aWZpZXI6IEFHUEwtMy4wLW9yLWxhdGVyXG4gKi9cbi8qKlxuICogU1BEWC1GaWxlQ29weXJpZ2h0VGV4dDogMjAyMSBOZXh0Y2xvdWQgR21iSCBhbmQgTmV4dGNsb3VkIGNvbnRyaWJ1dG9yc1xuICogU1BEWC1MaWNlbnNlLUlkZW50aWZpZXI6IEFHUEwtMy4wLW9yLWxhdGVyXG4gKi9cbi8qXG4qIEVuc3VyZSBwcm9wZXIgYWxpZ25tZW50IG9mIHRoZSB2dWUgbWF0ZXJpYWwgaWNvbnNcbiovXG4ubWF0ZXJpYWwtZGVzaWduLWljb24ge1xuICBkaXNwbGF5OiBmbGV4O1xuICBhbGlnbi1zZWxmOiBjZW50ZXI7XG4gIGp1c3RpZnktc2VsZjogY2VudGVyO1xuICBhbGlnbi1pdGVtczogY2VudGVyO1xuICBqdXN0aWZ5LWNvbnRlbnQ6IGNlbnRlcjtcbn1cblxuLyoqIFdoZW4gaGF2aW5nIHRoZSBzbWFsbCBkaWFsb2cgc3R5bGUgd2Ugb3ZlcnJpZGUgdGhlIG1vZGFsIHN0eWxpbmcgc28gZGlhbG9ncyBsb29rIG1vcmUgZGlhbG9nIGxpa2UgKi9cbkBtZWRpYSBvbmx5IHNjcmVlbiBhbmQgKG1heC13aWR0aDogNTEycHgpIHtcbi5kaWFsb2dfX21vZGFsIC5tb2RhbC13cmFwcGVyLS1zbWFsbCAubW9kYWwtY29udGFpbmVyIHtcbiAgICB3aWR0aDogZml0LWNvbnRlbnQ7XG4gICAgaGVpZ2h0OiB1bnNldDtcbiAgICBtYXgtaGVpZ2h0OiA5MCU7XG4gICAgcG9zaXRpb246IHJlbGF0aXZlO1xuICAgIHRvcDogdW5zZXQ7XG4gICAgYm9yZGVyLXJhZGl1czogdmFyKC0tYm9yZGVyLXJhZGl1cy1lbGVtZW50KTtcbn1cbn0vKipcbiAqIFNQRFgtRmlsZUNvcHlyaWdodFRleHQ6IDIwMTkgTmV4dGNsb3VkIEdtYkggYW5kIE5leHRjbG91ZCBjb250cmlidXRvcnNcbiAqIFNQRFgtTGljZW5zZS1JZGVudGlmaWVyOiBBR1BMLTMuMC1vci1sYXRlclxuICovXG4vKipcbiAqIFNQRFgtRmlsZUNvcHlyaWdodFRleHQ6IDIwMjEgTmV4dGNsb3VkIEdtYkggYW5kIE5leHRjbG91ZCBjb250cmlidXRvcnNcbiAqIFNQRFgtTGljZW5zZS1JZGVudGlmaWVyOiBBR1BMLTMuMC1vci1sYXRlclxuICovXG4vKlxuKiBFbnN1cmUgcHJvcGVyIGFsaWdubWVudCBvZiB0aGUgdnVlIG1hdGVyaWFsIGljb25zXG4qL1xuLm1hdGVyaWFsLWRlc2lnbi1pY29uW2RhdGEtdi1jYTBiOGViYV0ge1xuICBkaXNwbGF5OiBmbGV4O1xuICBhbGlnbi1zZWxmOiBjZW50ZXI7XG4gIGp1c3RpZnktc2VsZjogY2VudGVyO1xuICBhbGlnbi1pdGVtczogY2VudGVyO1xuICBqdXN0aWZ5LWNvbnRlbnQ6IGNlbnRlcjtcbn1cbi5kaWFsb2dbZGF0YS12LWNhMGI4ZWJhXSB7XG4gIGhlaWdodDogMTAwJTtcbiAgd2lkdGg6IDEwMCU7XG4gIGRpc3BsYXk6IGZsZXg7XG4gIGZsZXgtZGlyZWN0aW9uOiBjb2x1bW47XG4gIGp1c3RpZnktY29udGVudDogc3BhY2UtYmV0d2VlbjtcbiAgb3ZlcmZsb3c6IGhpZGRlbjtcbn1cbi5kaWFsb2dfX21vZGFsW2RhdGEtdi1jYTBiOGViYV0gLm1vZGFsLXdyYXBwZXIgLm1vZGFsLWNvbnRhaW5lciB7XG4gIGRpc3BsYXk6IGZsZXggIWltcG9ydGFudDtcbiAgcGFkZGluZy1ibG9jazogNHB4IDA7XG4gIHBhZGRpbmctaW5saW5lOiAxMnB4IDA7XG59XG4uZGlhbG9nX19tb2RhbFtkYXRhLXYtY2EwYjhlYmFdIC5tb2RhbC13cmFwcGVyIC5tb2RhbC1jb250YWluZXJfX2NvbnRlbnQge1xuICBkaXNwbGF5OiBmbGV4O1xuICBmbGV4LWRpcmVjdGlvbjogY29sdW1uO1xuICBvdmVyZmxvdzogaGlkZGVuO1xufVxuLmRpYWxvZ19fd3JhcHBlcltkYXRhLXYtY2EwYjhlYmFdIHtcbiAgZGlzcGxheTogZmxleDtcbiAgZmxleC1kaXJlY3Rpb246IHJvdztcbiAgZmxleDogMTtcbiAgbWluLWhlaWdodDogMDtcbiAgb3ZlcmZsb3c6IGhpZGRlbjtcbn1cbi5kaWFsb2dfX3dyYXBwZXItLWNvbGxhcHNlZFtkYXRhLXYtY2EwYjhlYmFdIHtcbiAgZmxleC1kaXJlY3Rpb246IGNvbHVtbjtcbn1cbi5kaWFsb2dfX25hdmlnYXRpb25bZGF0YS12LWNhMGI4ZWJhXSB7XG4gIGRpc3BsYXk6IGZsZXg7XG4gIGZsZXgtc2hyaW5rOiAwO1xufVxuLmRpYWxvZ19fd3JhcHBlcjpub3QoLmRpYWxvZ19fd3JhcHBlci0tY29sbGFwc2VkKSAuZGlhbG9nX19uYXZpZ2F0aW9uW2RhdGEtdi1jYTBiOGViYV0ge1xuICBmbGV4LWRpcmVjdGlvbjogY29sdW1uO1xuICBvdmVyZmxvdzogaGlkZGVuIGF1dG87XG4gIGhlaWdodDogMTAwJTtcbiAgbWluLXdpZHRoOiAyMDBweDtcbiAgbWFyZ2luLWlubGluZS1lbmQ6IDIwcHg7XG59XG4uZGlhbG9nX193cmFwcGVyLmRpYWxvZ19fd3JhcHBlci0tY29sbGFwc2VkIC5kaWFsb2dfX25hdmlnYXRpb25bZGF0YS12LWNhMGI4ZWJhXSB7XG4gIGZsZXgtZGlyZWN0aW9uOiByb3c7XG4gIGp1c3RpZnktY29udGVudDogc3BhY2UtYmV0d2VlbjtcbiAgb3ZlcmZsb3c6IGF1dG8gaGlkZGVuO1xuICB3aWR0aDogMTAwJTtcbiAgbWluLXdpZHRoOiAxMDAlO1xufVxuLmRpYWxvZ19fbmFtZVtkYXRhLXYtY2EwYjhlYmFdIHtcbiAgZm9udC1zaXplOiAyMXB4O1xuICB0ZXh0LWFsaWduOiBjZW50ZXI7XG4gIGhlaWdodDogZml0LWNvbnRlbnQ7XG4gIG1pbi1oZWlnaHQ6IHZhcigtLWRlZmF1bHQtY2xpY2thYmxlLWFyZWEpO1xuICBsaW5lLWhlaWdodDogdmFyKC0tZGVmYXVsdC1jbGlja2FibGUtYXJlYSk7XG4gIG92ZXJmbG93LXdyYXA6IGJyZWFrLXdvcmQ7XG4gIG1hcmdpbi1ibG9jazogMCAxMnB4O1xufVxuLmRpYWxvZ19fY29udGVudFtkYXRhLXYtY2EwYjhlYmFdIHtcbiAgZmxleDogMTtcbiAgbWluLWhlaWdodDogMDtcbiAgb3ZlcmZsb3c6IGF1dG87XG4gIHBhZGRpbmctaW5saW5lLWVuZDogMTJweDtcbn1cbi5kaWFsb2dfX3RleHRbZGF0YS12LWNhMGI4ZWJhXSB7XG4gIHBhZGRpbmctYmxvY2stZW5kOiA2cHg7XG59XG4uZGlhbG9nX19hY3Rpb25zW2RhdGEtdi1jYTBiOGViYV0ge1xuICBkaXNwbGF5OiBmbGV4O1xuICBnYXA6IDZweDtcbiAgYWxpZ24tY29udGVudDogY2VudGVyO1xuICBqdXN0aWZ5LWNvbnRlbnQ6IGVuZDtcbiAgd2lkdGg6IDEwMCU7XG4gIG1heC13aWR0aDogMTAwJTtcbiAgcGFkZGluZy1pbmxpbmU6IDAgMTJweDtcbiAgbWFyZ2luLWlubGluZTogMDtcbiAgbWFyZ2luLWJsb2NrOiAwO1xufVxuLmRpYWxvZ19fYWN0aW9uc1tkYXRhLXYtY2EwYjhlYmFdOm5vdCg6ZW1wdHkpIHtcbiAgbWFyZ2luLWJsb2NrOiA2cHggMTJweDtcbn1cbkBtZWRpYSBvbmx5IHNjcmVlbiBhbmQgKG1heC13aWR0aDogNTEycHgpIHtcbi5kaWFsb2dfX25hbWVbZGF0YS12LWNhMGI4ZWJhXSB7XG4gICAgdGV4dC1hbGlnbjogc3RhcnQ7XG4gICAgbWFyZ2luLWlubGluZS1lbmQ6IHZhcigtLWRlZmF1bHQtY2xpY2thYmxlLWFyZWEpO1xufVxufSJdLCJzb3VyY2VSb290IjoiIn0= */</style><style>/**
* SPDX-FileCopyrightText: 2019 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/**
* SPDX-FileCopyrightText: 2021 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/*
* Ensure proper alignment of the vue material icons
*/
.material-design-icon[data-v-e3b1a10b] {
display: flex;
align-self: center;
justify-self: center;
align-items: center;
justify-content: center;
}
.button-vue[data-v-e3b1a10b] {
--button-size: var(--default-clickable-area);
--button-inner-size: calc(var(--button-size) - 4px);
--button-radius: var(--border-radius-element);
--button-padding-default: calc(var(--default-grid-baseline) + var(--button-radius));
--button-padding: var(--default-grid-baseline) var(--button-padding-default);
color: var(--color-primary-element-light-text);
background-color: var(--color-primary-element-light);
border: 1px solid var(--color-primary-element-light-hover);
border-bottom-width: 2px;
border-radius: var(--button-radius);
box-sizing: border-box;
position: relative;
width: fit-content;
overflow: hidden;
padding-block: 1px 0;
padding-inline: var(--button-padding);
min-height: var(--button-size);
min-width: var(--button-size);
display: flex;
align-items: center;
justify-content: center;
transition-property: color, border-color, background-color;
transition-duration: 0.1s;
transition-timing-function: linear;
cursor: pointer;
font-size: var(--default-font-size);
font-weight: bold;
}
.button-vue--size-small[data-v-e3b1a10b] {
--button-size: var(--clickable-area-small);
--button-radius: var(--border-radius-small);
}
.button-vue--size-large[data-v-e3b1a10b] {
--button-size: var(--clickable-area-large);
}
.button-vue[data-v-e3b1a10b] * {
cursor: pointer;
}
.button-vue[data-v-e3b1a10b]:focus {
outline: none;
}
.button-vue[data-v-e3b1a10b]:disabled {
filter: saturate(0.7);
opacity: 0.5;
cursor: default;
}
.button-vue[data-v-e3b1a10b]:disabled * {
cursor: default;
}
.button-vue[data-v-e3b1a10b]:hover:not(:disabled) {
background-color: var(--color-primary-element-light-hover);
}
.button-vue[data-v-e3b1a10b]:active {
background-color: var(--color-primary-element-light);
}
.button-vue__wrapper[data-v-e3b1a10b] {
display: inline-flex;
align-items: center;
justify-content: center;
width: 100%;
}
.button-vue--end .button-vue__wrapper[data-v-e3b1a10b] {
justify-content: end;
}
.button-vue--start .button-vue__wrapper[data-v-e3b1a10b] {
justify-content: start;
}
.button-vue--reverse .button-vue__wrapper[data-v-e3b1a10b] {
flex-direction: row-reverse;
}
.button-vue--reverse[data-v-e3b1a10b] {
--button-padding: var(--button-padding-default) var(--default-grid-baseline);
}
.button-vue__icon[data-v-e3b1a10b] {
--default-clickable-area: var(--button-inner-size);
height: var(--button-inner-size);
width: var(--button-inner-size);
min-height: var(--button-inner-size);
min-width: var(--button-inner-size);
display: flex;
justify-content: center;
align-items: center;
}
.button-vue__icon[data-v-e3b1a10b]:empty {
display: none;
}
.button-vue--size-small .button-vue__icon[data-v-e3b1a10b] > * {
max-height: 16px;
max-width: 16px;
}
.button-vue--size-small .button-vue__icon[data-v-e3b1a10b] svg {
height: 16px;
width: 16px;
}
.button-vue__text[data-v-e3b1a10b] {
font-weight: bold;
margin-bottom: 1px;
padding: 2px 0;
white-space: nowrap;
text-overflow: ellipsis;
overflow: hidden;
}
.button-vue__text[data-v-e3b1a10b]:empty {
display: none;
}
.button-vue[data-v-e3b1a10b]:has(.button-vue__text:empty) {
--button-padding: var(--button-radius);
line-height: 1;
width: var(--button-size) !important;
}
.button-vue[data-v-e3b1a10b]:has(.button-vue__icon:empty) {
--button-padding: var(--button-padding-default);
}
.button-vue:has(.button-vue__icon:empty) .button-vue__text[data-v-e3b1a10b] {
padding-inline: var(--default-grid-baseline);
}
.button-vue--wide[data-v-e3b1a10b] {
width: 100%;
}
.button-vue[data-v-e3b1a10b]:focus-visible {
outline: 2px solid var(--color-main-text) !important;
box-shadow: 0 0 0 4px var(--color-main-background) !important;
}
.button-vue:focus-visible.button-vue--vue-tertiary-on-primary[data-v-e3b1a10b] {
outline: 2px solid var(--color-primary-element-text);
border-radius: var(--border-radius-element);
background-color: transparent;
}
.button-vue--primary[data-v-e3b1a10b] {
background-color: var(--color-primary-element);
border-color: var(--color-primary-element-hover);
color: var(--color-primary-element-text);
}
.button-vue--primary[data-v-e3b1a10b]:hover:not(:disabled) {
background-color: var(--color-primary-element-hover);
}
.button-vue--primary[data-v-e3b1a10b]:active {
background-color: var(--color-primary-element);
}
.button-vue--secondary[data-v-e3b1a10b] {
background-color: var(--color-primary-element-light);
border-color: var(--color-primary-element-light-hover);
color: var(--color-primary-element-light-text);
}
.button-vue--secondary[data-v-e3b1a10b]:hover:not(:disabled) {
color: var(--color-primary-element-light-text);
background-color: var(--color-primary-element-light-hover);
}
.button-vue--tertiary[data-v-e3b1a10b] {
background-color: transparent;
border-color: transparent;
color: var(--color-main-text);
}
.button-vue--tertiary[data-v-e3b1a10b]:hover:not(:disabled) {
background-color: var(--color-background-hover);
}
.button-vue--tertiary-no-background[data-v-e3b1a10b]:hover:not(:disabled) {
background-color: transparent;
}
.button-vue--tertiary-on-primary[data-v-e3b1a10b] {
color: var(--color-primary-element-text);
}
.button-vue--tertiary-on-primary[data-v-e3b1a10b]:hover:not(:disabled) {
background-color: transparent;
}
.button-vue--success[data-v-e3b1a10b] {
border-color: var(--color-success-hover);
background-color: var(--color-success);
color: var(--color-success-text);
}
.button-vue--success[data-v-e3b1a10b]:hover:not(:disabled) {
background-color: var(--color-success-hover);
}
.button-vue--success[data-v-e3b1a10b]:active {
background-color: var(--color-success);
}
.button-vue--warning[data-v-e3b1a10b] {
border-color: var(--color-warning-hover);
background-color: var(--color-warning);
color: var(--color-warning-text);
}
.button-vue--warning[data-v-e3b1a10b]:hover:not(:disabled) {
background-color: var(--color-warning-hover);
}
.button-vue--warning[data-v-e3b1a10b]:active {
background-color: var(--color-warning);
}
.button-vue--error[data-v-e3b1a10b] {
border-color: var(--color-error-hover);
background-color: var(--color-error);
color: var(--color-error-text);
}
.button-vue--error[data-v-e3b1a10b]:hover:not(:disabled) {
background-color: var(--color-error-hover);
}
.button-vue--error[data-v-e3b1a10b]:active {
background-color: var(--color-error);
}
.button-vue--legacy[data-v-e3b1a10b] {
--button-inner-size: var(--button-size);
border: none;
padding-block: 0;
}
.button-vue--legacy.button-vue--error[data-v-e3b1a10b], .button-vue--legacy.button-vue--success[data-v-e3b1a10b], .button-vue--legacy.button-vue--warning[data-v-e3b1a10b] {
color: white;
}
/*# sourceMappingURL=data:application/json;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIndlYnBhY2s6Ly8uL25vZGVfbW9kdWxlcy9AbmV4dGNsb3VkL2RpYWxvZ3Mvbm9kZV9tb2R1bGVzL0BuZXh0Y2xvdWQvdnVlL2Rpc3QvYXNzZXRzL05jQnV0dG9uLS1GajRnZ2hGLmNzcyJdLCJuYW1lcyI6W10sIm1hcHBpbmdzIjoiQUFBQTs7O0VBR0U7QUFDRjs7O0VBR0U7QUFDRjs7Q0FFQztBQUNEO0VBQ0UsYUFBYTtFQUNiLGtCQUFrQjtFQUNsQixvQkFBb0I7RUFDcEIsbUJBQW1CO0VBQ25CLHVCQUF1QjtBQUN6QjtBQUNBO0VBQ0UsNENBQTRDO0VBQzVDLG1EQUFtRDtFQUNuRCw2Q0FBNkM7RUFDN0MsbUZBQW1GO0VBQ25GLDRFQUE0RTtFQUM1RSw4Q0FBOEM7RUFDOUMsb0RBQW9EO0VBQ3BELDBEQUEwRDtFQUMxRCx3QkFBd0I7RUFDeEIsbUNBQW1DO0VBQ25DLHNCQUFzQjtFQUN0QixrQkFBa0I7RUFDbEIsa0JBQWtCO0VBQ2xCLGdCQUFnQjtFQUNoQixvQkFBb0I7RUFDcEIscUNBQXFDO0VBQ3JDLDhCQUE4QjtFQUM5Qiw2QkFBNkI7RUFDN0IsYUFBYTtFQUNiLG1CQUFtQjtFQUNuQix1QkFBdUI7RUFDdkIsMERBQTBEO0VBQzFELHlCQUF5QjtFQUN6QixrQ0FBa0M7RUFDbEMsZUFBZTtFQUNmLG1DQUFtQztFQUNuQyxpQkFBaUI7QUFDbkI7QUFDQTtFQUNFLDBDQUEwQztFQUMxQywyQ0FBMkM7QUFDN0M7QUFDQTtFQUNFLDBDQUEwQztBQUM1QztBQUNBO0VBQ0UsZUFBZTtBQUNqQjtBQUNBO0VBQ0UsYUFBYTtBQUNmO0FBQ0E7RUFDRSxxQkFBcUI7RUFDckIsWUFBWTtFQUNaLGVBQWU7QUFDakI7QUFDQTtFQUNFLGVBQWU7QUFDakI7QUFDQTtFQUNFLDBEQUEwRDtBQUM1RDtBQUNBO0VBQ0Usb0RBQW9EO0FBQ3REO0FBQ0E7RUFDRSxvQkFBb0I7RUFDcEIsbUJBQW1CO0VBQ25CLHVCQUF1QjtFQUN2QixXQUFXO0FBQ2I7QUFDQTtFQUNFLG9CQUFvQjtBQUN0QjtBQUNBO0VBQ0Usc0JBQXNCO0FBQ3hCO0FBQ0E7RUFDRSwyQkFBMkI7QUFDN0I7QUFDQTtFQUNFLDRFQUE0RTtBQUM5RTtBQUNBO0VBQ0Usa0RBQWtEO0VBQ2xELGdDQUFnQztFQUNoQywrQkFBK0I7RUFDL0Isb0NBQW9DO0VBQ3BDLG1DQUFtQztFQUNuQyxhQUFhO0VBQ2IsdUJBQXVCO0VBQ3ZCLG1CQUFtQjtBQUNyQjtBQUNBO0VBQ0UsYUFBYTtBQUNmO0FBQ0E7RUFDRSxnQkFBZ0I7RUFDaEIsZUFBZTtBQUNqQjtBQUNBO0VBQ0UsWUFBWTtFQUNaLFdBQVc7QUFDYjtBQUNBO0VBQ0UsaUJBQWlCO0VBQ2pCLGtCQUFrQjtFQUNsQixjQUFjO0VBQ2QsbUJBQW1CO0VBQ25CLHVCQUF1QjtFQUN2QixnQkFBZ0I7QUFDbEI7QUFDQTtFQUNFLGFBQWE7QUFDZjtBQUNBO0VBQ0Usc0NBQXNDO0VBQ3RDLGNBQWM7RUFDZCxvQ0FBb0M7QUFDdEM7QUFDQTtFQUNFLCtDQUErQztBQUNqRDtBQUNBO0VBQ0UsNENBQTRDO0FBQzlDO0FBQ0E7RUFDRSxXQUFXO0FBQ2I7QUFDQTtFQUNFLG9EQUFvRDtFQUNwRCw2REFBNkQ7QUFDL0Q7QUFDQTtFQUNFLG9EQUFvRDtFQUNwRCwyQ0FBMkM7RUFDM0MsNkJBQTZCO0FBQy9CO0FBQ0E7RUFDRSw4Q0FBOEM7RUFDOUMsZ0RBQWdEO0VBQ2hELHdDQUF3QztBQUMxQztBQUNBO0VBQ0Usb0RBQW9EO0FBQ3REO0FBQ0E7RUFDRSw4Q0FBOEM7QUFDaEQ7QUFDQTtFQUNFLG9EQUFvRDtFQUNwRCxzREFBc0Q7RUFDdEQsOENBQThDO0FBQ2hEO0FBQ0E7RUFDRSw4Q0FBOEM7RUFDOUMsMERBQTBEO0FBQzVEO0FBQ0E7RUFDRSw2QkFBNkI7RUFDN0IseUJBQXlCO0VBQ3pCLDZCQUE2QjtBQUMvQjtBQUNBO0VBQ0UsK0NBQStDO0FBQ2pEO0FBQ0E7RUFDRSw2QkFBNkI7QUFDL0I7QUFDQTtFQUNFLHdDQUF3QztBQUMxQztBQUNBO0VBQ0UsNkJBQTZCO0FBQy9CO0FBQ0E7RUFDRSx3Q0FBd0M7RUFDeEMsc0NBQXNDO0VBQ3RDLGdDQUFnQztBQUNsQztBQUNBO0VBQ0UsNENBQTRDO0FBQzlDO0FBQ0E7RUFDRSxzQ0FBc0M7QUFDeEM7QUFDQTtFQUNFLHdDQUF3QztFQUN4QyxzQ0FBc0M7RUFDdEMsZ0NBQWdDO0FBQ2xDO0FBQ0E7RUFDRSw0Q0FBNEM7QUFDOUM7QUFDQTtFQUNFLHNDQUFzQztBQUN4QztBQUNBO0VBQ0Usc0NBQXNDO0VBQ3RDLG9DQUFvQztFQUNwQyw4QkFBOEI7QUFDaEM7QUFDQTtFQUNFLDBDQUEwQztBQUM1QztBQUNBO0VBQ0Usb0NBQW9DO0FBQ3RDO0FBQ0E7RUFDRSx1Q0FBdUM7RUFDdkMsWUFBWTtFQUNaLGdCQUFnQjtBQUNsQjtBQUNBO0VBQ0UsWUFBWTtBQUNkIiwic291cmNlc0NvbnRlbnQiOlsiLyoqXG4gKiBTUERYLUZpbGVDb3B5cmlnaHRUZXh0OiAyMDE5IE5leHRjbG91ZCBHbWJIIGFuZCBOZXh0Y2xvdWQgY29udHJpYnV0b3JzXG4gKiBTUERYLUxpY2Vuc2UtSWRlbnRpZmllcjogQUdQTC0zLjAtb3ItbGF0ZXJcbiAqL1xuLyoqXG4gKiBTUERYLUZpbGVDb3B5cmlnaHRUZXh0OiAyMDIxIE5leHRjbG91ZCBHbWJIIGFuZCBOZXh0Y2xvdWQgY29udHJpYnV0b3JzXG4gKiBTUERYLUxpY2Vuc2UtSWRlbnRpZmllcjogQUdQTC0zLjAtb3ItbGF0ZXJcbiAqL1xuLypcbiogRW5zdXJlIHByb3BlciBhbGlnbm1lbnQgb2YgdGhlIHZ1ZSBtYXRlcmlhbCBpY29uc1xuKi9cbi5tYXRlcmlhbC1kZXNpZ24taWNvbltkYXRhLXYtZTNiMWExMGJdIHtcbiAgZGlzcGxheTogZmxleDtcbiAgYWxpZ24tc2VsZjogY2VudGVyO1xuICBqdXN0aWZ5LXNlbGY6IGNlbnRlcjtcbiAgYWxpZ24taXRlbXM6IGNlbnRlcjtcbiAganVzdGlmeS1jb250ZW50OiBjZW50ZXI7XG59XG4uYnV0dG9uLXZ1ZVtkYXRhLXYtZTNiMWExMGJdIHtcbiAgLS1idXR0b24tc2l6ZTogdmFyKC0tZGVmYXVsdC1jbGlja2FibGUtYXJlYSk7XG4gIC0tYnV0dG9uLWlubmVyLXNpemU6IGNhbGModmFyKC0tYnV0dG9uLXNpemUpIC0gNHB4KTtcbiAgLS1idXR0b24tcmFkaXVzOiB2YXIoLS1ib3JkZXItcmFkaXVzLWVsZW1lbnQpO1xuICAtLWJ1dHRvbi1wYWRkaW5nLWRlZmF1bHQ6IGNhbGModmFyKC0tZGVmYXVsdC1ncmlkLWJhc2VsaW5lKSArIHZhcigtLWJ1dHRvbi1yYWRpdXMpKTtcbiAgLS1idXR0b24tcGFkZGluZzogdmFyKC0tZGVmYXVsdC1ncmlkLWJhc2VsaW5lKSB2YXIoLS1idXR0b24tcGFkZGluZy1kZWZhdWx0KTtcbiAgY29sb3I6IHZhcigtLWNvbG9yLXByaW1hcnktZWxlbWVudC1saWdodC10ZXh0KTtcbiAgYmFja2dyb3VuZC1jb2xvcjogdmFyKC0tY29sb3ItcHJpbWFyeS1lbGVtZW50LWxpZ2h0KTtcbiAgYm9yZGVyOiAxcHggc29saWQgdmFyKC0tY29sb3ItcHJpbWFyeS1lbGVtZW50LWxpZ2h0LWhvdmVyKTtcbiAgYm9yZGVyLWJvdHRvbS13aWR0aDogMnB4O1xuICBib3JkZXItcmFkaXVzOiB2YXIoLS1idXR0b24tcmFkaXVzKTtcbiAgYm94LXNpemluZzogYm9yZGVyLWJveDtcbiAgcG9zaXRpb246IHJlbGF0aXZlO1xuICB3aWR0aDogZml0LWNvbnRlbnQ7XG4gIG92ZXJmbG93OiBoaWRkZW47XG4gIHBhZGRpbmctYmxvY2s6IDFweCAwO1xuICBwYWRkaW5nLWlubGluZTogdmFyKC0tYnV0dG9uLXBhZGRpbmcpO1xuICBtaW4taGVpZ2h0OiB2YXIoLS1idXR0b24tc2l6ZSk7XG4gIG1pbi13aWR0aDogdmFyKC0tYnV0dG9uLXNpemUpO1xuICBkaXNwbGF5OiBmbGV4O1xuICBhbGlnbi1pdGVtczogY2VudGVyO1xuICBqdXN0aWZ5LWNvbnRlbnQ6IGNlbnRlcjtcbiAgdHJhbnNpdGlvbi1wcm9wZXJ0eTogY29sb3IsIGJvcmRlci1jb2xvciwgYmFja2dyb3VuZC1jb2xvcjtcbiAgdHJhbnNpdGlvbi1kdXJhdGlvbjogMC4xcztcbiAgdHJhbnNpdGlvbi10aW1pbmctZnVuY3Rpb246IGxpbmVhcjtcbiAgY3Vyc29yOiBwb2ludGVyO1xuICBmb250LXNpemU6IHZhcigtLWRlZmF1bHQtZm9udC1zaXplKTtcbiAgZm9udC13ZWlnaHQ6IGJvbGQ7XG59XG4uYnV0dG9uLXZ1ZS0tc2l6ZS1zbWFsbFtkYXRhLXYtZTNiMWExMGJdIHtcbiAgLS1idXR0b24tc2l6ZTogdmFyKC0tY2xpY2thYmxlLWFyZWEtc21hbGwpO1xuICAtLWJ1dHRvbi1yYWRpdXM6IHZhcigtLWJvcmRlci1yYWRpdXMtc21hbGwpO1xufVxuLmJ1dHRvbi12dWUtLXNpemUtbGFyZ2VbZGF0YS12LWUzYjFhMTBiXSB7XG4gIC0tYnV0dG9uLXNpemU6IHZhcigtLWNsaWNrYWJsZS1hcmVhLWxhcmdlKTtcbn1cbi5idXR0b24tdnVlW2RhdGEtdi1lM2IxYTEwYl0gKiB7XG4gIGN1cnNvcjogcG9pbnRlcjtcbn1cbi5idXR0b24tdnVlW2RhdGEtdi1lM2IxYTEwYl06Zm9jdXMge1xuICBvdXRsaW5lOiBub25lO1xufVxuLmJ1dHRvbi12dWVbZGF0YS12LWUzYjFhMTBiXTpkaXNhYmxlZCB7XG4gIGZpbHRlcjogc2F0dXJhdGUoMC43KTtcbiAgb3BhY2l0eTogMC41O1xuICBjdXJzb3I6IGRlZmF1bHQ7XG59XG4uYnV0dG9uLXZ1ZVtkYXRhLXYtZTNiMWExMGJdOmRpc2FibGVkICoge1xuICBjdXJzb3I6IGRlZmF1bHQ7XG59XG4uYnV0dG9uLXZ1ZVtkYXRhLXYtZTNiMWExMGJdOmhvdmVyOm5vdCg6ZGlzYWJsZWQpIHtcbiAgYmFja2dyb3VuZC1jb2xvcjogdmFyKC0tY29sb3ItcHJpbWFyeS1lbGVtZW50LWxpZ2h0LWhvdmVyKTtcbn1cbi5idXR0b24tdnVlW2RhdGEtdi1lM2IxYTEwYl06YWN0aXZlIHtcbiAgYmFja2dyb3VuZC1jb2xvcjogdmFyKC0tY29sb3ItcHJpbWFyeS1lbGVtZW50LWxpZ2h0KTtcbn1cbi5idXR0b24tdnVlX193cmFwcGVyW2RhdGEtdi1lM2IxYTEwYl0ge1xuICBkaXNwbGF5OiBpbmxpbmUtZmxleDtcbiAgYWxpZ24taXRlbXM6IGNlbnRlcjtcbiAganVzdGlmeS1jb250ZW50OiBjZW50ZXI7XG4gIHdpZHRoOiAxMDAlO1xufVxuLmJ1dHRvbi12dWUtLWVuZCAuYnV0dG9uLXZ1ZV9fd3JhcHBlcltkYXRhLXYtZTNiMWExMGJdIHtcbiAganVzdGlmeS1jb250ZW50OiBlbmQ7XG59XG4uYnV0dG9uLXZ1ZS0tc3RhcnQgLmJ1dHRvbi12dWVfX3dyYXBwZXJbZGF0YS12LWUzYjFhMTBiXSB7XG4gIGp1c3RpZnktY29udGVudDogc3RhcnQ7XG59XG4uYnV0dG9uLXZ1ZS0tcmV2ZXJzZSAuYnV0dG9uLXZ1ZV9fd3JhcHBlcltkYXRhLXYtZTNiMWExMGJdIHtcbiAgZmxleC1kaXJlY3Rpb246IHJvdy1yZXZlcnNlO1xufVxuLmJ1dHRvbi12dWUtLXJldmVyc2VbZGF0YS12LWUzYjFhMTBiXSB7XG4gIC0tYnV0dG9uLXBhZGRpbmc6IHZhcigtLWJ1dHRvbi1wYWRkaW5nLWRlZmF1bHQpIHZhcigtLWRlZmF1bHQtZ3JpZC1iYXNlbGluZSk7XG59XG4uYnV0dG9uLXZ1ZV9faWNvbltkYXRhLXYtZTNiMWExMGJdIHtcbiAgLS1kZWZhdWx0LWNsaWNrYWJsZS1hcmVhOiB2YXIoLS1idXR0b24taW5uZXItc2l6ZSk7XG4gIGhlaWdodDogdmFyKC0tYnV0dG9uLWlubmVyLXNpemUpO1xuICB3aWR0aDogdmFyKC0tYnV0dG9uLWlubmVyLXNpemUpO1xuICBtaW4taGVpZ2h0OiB2YXIoLS1idXR0b24taW5uZXItc2l6ZSk7XG4gIG1pbi13aWR0aDogdmFyKC0tYnV0dG9uLWlubmVyLXNpemUpO1xuICBkaXNwbGF5OiBmbGV4O1xuICBqdXN0aWZ5LWNvbnRlbnQ6IGNlbnRlcjtcbiAgYWxpZ24taXRlbXM6IGNlbnRlcjtcbn1cbi5idXR0b24tdnVlX19pY29uW2RhdGEtdi1lM2IxYTEwYl06ZW1wdHkge1xuICBkaXNwbGF5OiBub25lO1xufVxuLmJ1dHRvbi12dWUtLXNpemUtc21hbGwgLmJ1dHRvbi12dWVfX2ljb25bZGF0YS12LWUzYjFhMTBiXSA+ICoge1xuICBtYXgtaGVpZ2h0OiAxNnB4O1xuICBtYXgtd2lkdGg6IDE2cHg7XG59XG4uYnV0dG9uLXZ1ZS0tc2l6ZS1zbWFsbCAuYnV0dG9uLXZ1ZV9faWNvbltkYXRhLXYtZTNiMWExMGJdIHN2ZyB7XG4gIGhlaWdodDogMTZweDtcbiAgd2lkdGg6IDE2cHg7XG59XG4uYnV0dG9uLXZ1ZV9fdGV4dFtkYXRhLXYtZTNiMWExMGJdIHtcbiAgZm9udC13ZWlnaHQ6IGJvbGQ7XG4gIG1hcmdpbi1ib3R0b206IDFweDtcbiAgcGFkZGluZzogMnB4IDA7XG4gIHdoaXRlLXNwYWNlOiBub3dyYXA7XG4gIHRleHQtb3ZlcmZsb3c6IGVsbGlwc2lzO1xuICBvdmVyZmxvdzogaGlkZGVuO1xufVxuLmJ1dHRvbi12dWVfX3RleHRbZGF0YS12LWUzYjFhMTBiXTplbXB0eSB7XG4gIGRpc3BsYXk6IG5vbmU7XG59XG4uYnV0dG9uLXZ1ZVtkYXRhLXYtZTNiMWExMGJdOmhhcyguYnV0dG9uLXZ1ZV9fdGV4dDplbXB0eSkge1xuICAtLWJ1dHRvbi1wYWRkaW5nOiB2YXIoLS1idXR0b24tcmFkaXVzKTtcbiAgbGluZS1oZWlnaHQ6IDE7XG4gIHdpZHRoOiB2YXIoLS1idXR0b24tc2l6ZSkgIWltcG9ydGFudDtcbn1cbi5idXR0b24tdnVlW2RhdGEtdi1lM2IxYTEwYl06aGFzKC5idXR0b24tdnVlX19pY29uOmVtcHR5KSB7XG4gIC0tYnV0dG9uLXBhZGRpbmc6IHZhcigtLWJ1dHRvbi1wYWRkaW5nLWRlZmF1bHQpO1xufVxuLmJ1dHRvbi12dWU6aGFzKC5idXR0b24tdnVlX19pY29uOmVtcHR5KSAuYnV0dG9uLXZ1ZV9fdGV4dFtkYXRhLXYtZTNiMWExMGJdIHtcbiAgcGFkZGluZy1pbmxpbmU6IHZhcigtLWRlZmF1bHQtZ3JpZC1iYXNlbGluZSk7XG59XG4uYnV0dG9uLXZ1ZS0td2lkZVtkYXRhLXYtZTNiMWExMGJdIHtcbiAgd2lkdGg6IDEwMCU7XG59XG4uYnV0dG9uLXZ1ZVtkYXRhLXYtZTNiMWExMGJdOmZvY3VzLXZpc2libGUge1xuICBvdXRsaW5lOiAycHggc29saWQgdmFyKC0tY29sb3ItbWFpbi10ZXh0KSAhaW1wb3J0YW50O1xuICBib3gtc2hhZG93OiAwIDAgMCA0cHggdmFyKC0tY29sb3ItbWFpbi1iYWNrZ3JvdW5kKSAhaW1wb3J0YW50O1xufVxuLmJ1dHRvbi12dWU6Zm9jdXMtdmlzaWJsZS5idXR0b24tdnVlLS12dWUtdGVydGlhcnktb24tcHJpbWFyeVtkYXRhLXYtZTNiMWExMGJdIHtcbiAgb3V0bGluZTogMnB4IHNvbGlkIHZhcigtLWNvbG9yLXByaW1hcnktZWxlbWVudC10ZXh0KTtcbiAgYm9yZGVyLXJhZGl1czogdmFyKC0tYm9yZGVyLXJhZGl1cy1lbGVtZW50KTtcbiAgYmFja2dyb3VuZC1jb2xvcjogdHJhbnNwYXJlbnQ7XG59XG4uYnV0dG9uLXZ1ZS0tcHJpbWFyeVtkYXRhLXYtZTNiMWExMGJdIHtcbiAgYmFja2dyb3VuZC1jb2xvcjogdmFyKC0tY29sb3ItcHJpbWFyeS1lbGVtZW50KTtcbiAgYm9yZGVyLWNvbG9yOiB2YXIoLS1jb2xvci1wcmltYXJ5LWVsZW1lbnQtaG92ZXIpO1xuICBjb2xvcjogdmFyKC0tY29sb3ItcHJpbWFyeS1lbGVtZW50LXRleHQpO1xufVxuLmJ1dHRvbi12dWUtLXByaW1hcnlbZGF0YS12LWUzYjFhMTBiXTpob3Zlcjpub3QoOmRpc2FibGVkKSB7XG4gIGJhY2tncm91bmQtY29sb3I6IHZhcigtLWNvbG9yLXByaW1hcnktZWxlbWVudC1ob3Zlcik7XG59XG4uYnV0dG9uLXZ1ZS0tcHJpbWFyeVtkYXRhLXYtZTNiMWExMGJdOmFjdGl2ZSB7XG4gIGJhY2tncm91bmQtY29sb3I6IHZhcigtLWNvbG9yLXByaW1hcnktZWxlbWVudCk7XG59XG4uYnV0dG9uLXZ1ZS0tc2Vjb25kYXJ5W2RhdGEtdi1lM2IxYTEwYl0ge1xuICBiYWNrZ3JvdW5kLWNvbG9yOiB2YXIoLS1jb2xvci1wcmltYXJ5LWVsZW1lbnQtbGlnaHQpO1xuICBib3JkZXItY29sb3I6IHZhcigtLWNvbG9yLXByaW1hcnktZWxlbWVudC1saWdodC1ob3Zlcik7XG4gIGNvbG9yOiB2YXIoLS1jb2xvci1wcmltYXJ5LWVsZW1lbnQtbGlnaHQtdGV4dCk7XG59XG4uYnV0dG9uLXZ1ZS0tc2Vjb25kYXJ5W2RhdGEtdi1lM2IxYTEwYl06aG92ZXI6bm90KDpkaXNhYmxlZCkge1xuICBjb2xvcjogdmFyKC0tY29sb3ItcHJpbWFyeS1lbGVtZW50LWxpZ2h0LXRleHQpO1xuICBiYWNrZ3JvdW5kLWNvbG9yOiB2YXIoLS1jb2xvci1wcmltYXJ5LWVsZW1lbnQtbGlnaHQtaG92ZXIpO1xufVxuLmJ1dHRvbi12dWUtLXRlcnRpYXJ5W2RhdGEtdi1lM2IxYTEwYl0ge1xuICBiYWNrZ3JvdW5kLWNvbG9yOiB0cmFuc3BhcmVudDtcbiAgYm9yZGVyLWNvbG9yOiB0cmFuc3BhcmVudDtcbiAgY29sb3I6IHZhcigtLWNvbG9yLW1haW4tdGV4dCk7XG59XG4uYnV0dG9uLXZ1ZS0tdGVydGlhcnlbZGF0YS12LWUzYjFhMTBiXTpob3Zlcjpub3QoOmRpc2FibGVkKSB7XG4gIGJhY2tncm91bmQtY29sb3I6IHZhcigtLWNvbG9yLWJhY2tncm91bmQtaG92ZXIpO1xufVxuLmJ1dHRvbi12dWUtLXRlcnRpYXJ5LW5vLWJhY2tncm91bmRbZGF0YS12LWUzYjFhMTBiXTpob3Zlcjpub3QoOmRpc2FibGVkKSB7XG4gIGJhY2tncm91bmQtY29sb3I6IHRyYW5zcGFyZW50O1xufVxuLmJ1dHRvbi12dWUtLXRlcnRpYXJ5LW9uLXByaW1hcnlbZGF0YS12LWUzYjFhMTBiXSB7XG4gIGNvbG9yOiB2YXIoLS1jb2xvci1wcmltYXJ5LWVsZW1lbnQtdGV4dCk7XG59XG4uYnV0dG9uLXZ1ZS0tdGVydGlhcnktb24tcHJpbWFyeVtkYXRhLXYtZTNiMWExMGJdOmhvdmVyOm5vdCg6ZGlzYWJsZWQpIHtcbiAgYmFja2dyb3VuZC1jb2xvcjogdHJhbnNwYXJlbnQ7XG59XG4uYnV0dG9uLXZ1ZS0tc3VjY2Vzc1tkYXRhLXYtZTNiMWExMGJdIHtcbiAgYm9yZGVyLWNvbG9yOiB2YXIoLS1jb2xvci1zdWNjZXNzLWhvdmVyKTtcbiAgYmFja2dyb3VuZC1jb2xvcjogdmFyKC0tY29sb3Itc3VjY2Vzcyk7XG4gIGNvbG9yOiB2YXIoLS1jb2xvci1zdWNjZXNzLXRleHQpO1xufVxuLmJ1dHRvbi12dWUtLXN1Y2Nlc3NbZGF0YS12LWUzYjFhMTBiXTpob3Zlcjpub3QoOmRpc2FibGVkKSB7XG4gIGJhY2tncm91bmQtY29sb3I6IHZhcigtLWNvbG9yLXN1Y2Nlc3MtaG92ZXIpO1xufVxuLmJ1dHRvbi12dWUtLXN1Y2Nlc3NbZGF0YS12LWUzYjFhMTBiXTphY3RpdmUge1xuICBiYWNrZ3JvdW5kLWNvbG9yOiB2YXIoLS1jb2xvci1zdWNjZXNzKTtcbn1cbi5idXR0b24tdnVlLS13YXJuaW5nW2RhdGEtdi1lM2IxYTEwYl0ge1xuICBib3JkZXItY29sb3I6IHZhcigtLWNvbG9yLXdhcm5pbmctaG92ZXIpO1xuICBiYWNrZ3JvdW5kLWNvbG9yOiB2YXIoLS1jb2xvci13YXJuaW5nKTtcbiAgY29sb3I6IHZhcigtLWNvbG9yLXdhcm5pbmctdGV4dCk7XG59XG4uYnV0dG9uLXZ1ZS0td2FybmluZ1tkYXRhLXYtZTNiMWExMGJdOmhvdmVyOm5vdCg6ZGlzYWJsZWQpIHtcbiAgYmFja2dyb3VuZC1jb2xvcjogdmFyKC0tY29sb3Itd2FybmluZy1ob3Zlcik7XG59XG4uYnV0dG9uLXZ1ZS0td2FybmluZ1tkYXRhLXYtZTNiMWExMGJdOmFjdGl2ZSB7XG4gIGJhY2tncm91bmQtY29sb3I6IHZhcigtLWNvbG9yLXdhcm5pbmcpO1xufVxuLmJ1dHRvbi12dWUtLWVycm9yW2RhdGEtdi1lM2IxYTEwYl0ge1xuICBib3JkZXItY29sb3I6IHZhcigtLWNvbG9yLWVycm9yLWhvdmVyKTtcbiAgYmFja2dyb3VuZC1jb2xvcjogdmFyKC0tY29sb3ItZXJyb3IpO1xuICBjb2xvcjogdmFyKC0tY29sb3ItZXJyb3ItdGV4dCk7XG59XG4uYnV0dG9uLXZ1ZS0tZXJyb3JbZGF0YS12LWUzYjFhMTBiXTpob3Zlcjpub3QoOmRpc2FibGVkKSB7XG4gIGJhY2tncm91bmQtY29sb3I6IHZhcigtLWNvbG9yLWVycm9yLWhvdmVyKTtcbn1cbi5idXR0b24tdnVlLS1lcnJvcltkYXRhLXYtZTNiMWExMGJdOmFjdGl2ZSB7XG4gIGJhY2tncm91bmQtY29sb3I6IHZhcigtLWNvbG9yLWVycm9yKTtcbn1cbi5idXR0b24tdnVlLS1sZWdhY3lbZGF0YS12LWUzYjFhMTBiXSB7XG4gIC0tYnV0dG9uLWlubmVyLXNpemU6IHZhcigtLWJ1dHRvbi1zaXplKTtcbiAgYm9yZGVyOiBub25lO1xuICBwYWRkaW5nLWJsb2NrOiAwO1xufVxuLmJ1dHRvbi12dWUtLWxlZ2FjeS5idXR0b24tdnVlLS1lcnJvcltkYXRhLXYtZTNiMWExMGJdLCAuYnV0dG9uLXZ1ZS0tbGVnYWN5LmJ1dHRvbi12dWUtLXN1Y2Nlc3NbZGF0YS12LWUzYjFhMTBiXSwgLmJ1dHRvbi12dWUtLWxlZ2FjeS5idXR0b24tdnVlLS13YXJuaW5nW2RhdGEtdi1lM2IxYTEwYl0ge1xuICBjb2xvcjogd2hpdGU7XG59Il0sInNvdXJjZVJvb3QiOiIifQ== */</style><style>/**
* SPDX-FileCopyrightText: 2019 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/**
* SPDX-FileCopyrightText: 2021 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/*
* Ensure proper alignment of the vue material icons
*/
.material-design-icon[data-v-aaedb1c3] {
display: flex;
align-self: center;
justify-self: center;
align-items: center;
justify-content: center;
}
.icon-vue[data-v-aaedb1c3] {
display: flex;
justify-content: center;
align-items: center;
min-width: var(--default-clickable-area);
min-height: var(--default-clickable-area);
opacity: 1;
}
.icon-vue.icon-vue--inline[data-v-aaedb1c3] {
display: inline-flex !important;
min-width: fit-content;
min-height: fit-content;
vertical-align: text-bottom;
}
.icon-vue span[data-v-aaedb1c3] {
line-height: 0;
}
.icon-vue[data-v-aaedb1c3] svg {
fill: currentColor;
width: var(--fb515064);
height: var(--fb515064);
max-width: var(--fb515064);
max-height: var(--fb515064);
}
.icon-vue--directional[data-v-aaedb1c3] svg:dir(rtl) {
transform: scaleX(-1);
}
/*# sourceMappingURL=data:application/json;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIndlYnBhY2s6Ly8uL25vZGVfbW9kdWxlcy9AbmV4dGNsb3VkL2RpYWxvZ3Mvbm9kZV9tb2R1bGVzL0BuZXh0Y2xvdWQvdnVlL2Rpc3QvYXNzZXRzL05jSWNvblN2Z1dyYXBwZXItTjNPd1NOOU8uY3NzIl0sIm5hbWVzIjpbXSwibWFwcGluZ3MiOiJBQUFBOzs7RUFHRTtBQUNGOzs7RUFHRTtBQUNGOztDQUVDO0FBQ0Q7RUFDRSxhQUFhO0VBQ2Isa0JBQWtCO0VBQ2xCLG9CQUFvQjtFQUNwQixtQkFBbUI7RUFDbkIsdUJBQXVCO0FBQ3pCO0FBQ0E7RUFDRSxhQUFhO0VBQ2IsdUJBQXVCO0VBQ3ZCLG1CQUFtQjtFQUNuQix3Q0FBd0M7RUFDeEMseUNBQXlDO0VBQ3pDLFVBQVU7QUFDWjtBQUNBO0VBQ0UsK0JBQStCO0VBQy9CLHNCQUFzQjtFQUN0Qix1QkFBdUI7RUFDdkIsMkJBQTJCO0FBQzdCO0FBQ0E7RUFDRSxjQUFjO0FBQ2hCO0FBQ0E7RUFDRSxrQkFBa0I7RUFDbEIsc0JBQXNCO0VBQ3RCLHVCQUF1QjtFQUN2QiwwQkFBMEI7RUFDMUIsMkJBQTJCO0FBQzdCO0FBQ0E7RUFDRSxxQkFBcUI7QUFDdkIiLCJzb3VyY2VzQ29udGVudCI6WyIvKipcbiAqIFNQRFgtRmlsZUNvcHlyaWdodFRleHQ6IDIwMTkgTmV4dGNsb3VkIEdtYkggYW5kIE5leHRjbG91ZCBjb250cmlidXRvcnNcbiAqIFNQRFgtTGljZW5zZS1JZGVudGlmaWVyOiBBR1BMLTMuMC1vci1sYXRlclxuICovXG4vKipcbiAqIFNQRFgtRmlsZUNvcHlyaWdodFRleHQ6IDIwMjEgTmV4dGNsb3VkIEdtYkggYW5kIE5leHRjbG91ZCBjb250cmlidXRvcnNcbiAqIFNQRFgtTGljZW5zZS1JZGVudGlmaWVyOiBBR1BMLTMuMC1vci1sYXRlclxuICovXG4vKlxuKiBFbnN1cmUgcHJvcGVyIGFsaWdubWVudCBvZiB0aGUgdnVlIG1hdGVyaWFsIGljb25zXG4qL1xuLm1hdGVyaWFsLWRlc2lnbi1pY29uW2RhdGEtdi1hYWVkYjFjM10ge1xuICBkaXNwbGF5OiBmbGV4O1xuICBhbGlnbi1zZWxmOiBjZW50ZXI7XG4gIGp1c3RpZnktc2VsZjogY2VudGVyO1xuICBhbGlnbi1pdGVtczogY2VudGVyO1xuICBqdXN0aWZ5LWNvbnRlbnQ6IGNlbnRlcjtcbn1cbi5pY29uLXZ1ZVtkYXRhLXYtYWFlZGIxYzNdIHtcbiAgZGlzcGxheTogZmxleDtcbiAganVzdGlmeS1jb250ZW50OiBjZW50ZXI7XG4gIGFsaWduLWl0ZW1zOiBjZW50ZXI7XG4gIG1pbi13aWR0aDogdmFyKC0tZGVmYXVsdC1jbGlja2FibGUtYXJlYSk7XG4gIG1pbi1oZWlnaHQ6IHZhcigtLWRlZmF1bHQtY2xpY2thYmxlLWFyZWEpO1xuICBvcGFjaXR5OiAxO1xufVxuLmljb24tdnVlLmljb24tdnVlLS1pbmxpbmVbZGF0YS12LWFhZWRiMWMzXSB7XG4gIGRpc3BsYXk6IGlubGluZS1mbGV4ICFpbXBvcnRhbnQ7XG4gIG1pbi13aWR0aDogZml0LWNvbnRlbnQ7XG4gIG1pbi1oZWlnaHQ6IGZpdC1jb250ZW50O1xuICB2ZXJ0aWNhbC1hbGlnbjogdGV4dC1ib3R0b207XG59XG4uaWNvbi12dWUgc3BhbltkYXRhLXYtYWFlZGIxYzNdIHtcbiAgbGluZS1oZWlnaHQ6IDA7XG59XG4uaWNvbi12dWVbZGF0YS12LWFhZWRiMWMzXSBzdmcge1xuICBmaWxsOiBjdXJyZW50Q29sb3I7XG4gIHdpZHRoOiB2YXIoLS1mYjUxNTA2NCk7XG4gIGhlaWdodDogdmFyKC0tZmI1MTUwNjQpO1xuICBtYXgtd2lkdGg6IHZhcigtLWZiNTE1MDY0KTtcbiAgbWF4LWhlaWdodDogdmFyKC0tZmI1MTUwNjQpO1xufVxuLmljb24tdnVlLS1kaXJlY3Rpb25hbFtkYXRhLXYtYWFlZGIxYzNdIHN2ZzpkaXIocnRsKSB7XG4gIHRyYW5zZm9ybTogc2NhbGVYKC0xKTtcbn0iXSwic291cmNlUm9vdCI6IiJ9 */</style><style>/**
* SPDX-FileCopyrightText: 2019 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/**
* SPDX-FileCopyrightText: 2021 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/*
* Ensure proper alignment of the vue material icons
*/
.material-design-icon[data-v-cf399190] {
display: flex;
align-self: center;
justify-self: center;
align-items: center;
justify-content: center;
}
.loading-icon[data-v-cf399190] {
overflow: hidden;
}
.loading-icon svg[data-v-cf399190] {
animation: rotate var(--animation-duration, 0.8s) linear infinite;
}
/*# sourceMappingURL=data:application/json;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIndlYnBhY2s6Ly8uL25vZGVfbW9kdWxlcy9AbmV4dGNsb3VkL2RpYWxvZ3Mvbm9kZV9tb2R1bGVzL0BuZXh0Y2xvdWQvdnVlL2Rpc3QvYXNzZXRzL05jTG9hZGluZ0ljb24tQ1dVbG80WFkuY3NzIl0sIm5hbWVzIjpbXSwibWFwcGluZ3MiOiJBQUFBOzs7RUFHRTtBQUNGOzs7RUFHRTtBQUNGOztDQUVDO0FBQ0Q7RUFDRSxhQUFhO0VBQ2Isa0JBQWtCO0VBQ2xCLG9CQUFvQjtFQUNwQixtQkFBbUI7RUFDbkIsdUJBQXVCO0FBQ3pCO0FBQ0E7RUFDRSxnQkFBZ0I7QUFDbEI7QUFDQTtFQUNFLGlFQUFpRTtBQUNuRSIsInNvdXJjZXNDb250ZW50IjpbIi8qKlxuICogU1BEWC1GaWxlQ29weXJpZ2h0VGV4dDogMjAxOSBOZXh0Y2xvdWQgR21iSCBhbmQgTmV4dGNsb3VkIGNvbnRyaWJ1dG9yc1xuICogU1BEWC1MaWNlbnNlLUlkZW50aWZpZXI6IEFHUEwtMy4wLW9yLWxhdGVyXG4gKi9cbi8qKlxuICogU1BEWC1GaWxlQ29weXJpZ2h0VGV4dDogMjAyMSBOZXh0Y2xvdWQgR21iSCBhbmQgTmV4dGNsb3VkIGNvbnRyaWJ1dG9yc1xuICogU1BEWC1MaWNlbnNlLUlkZW50aWZpZXI6IEFHUEwtMy4wLW9yLWxhdGVyXG4gKi9cbi8qXG4qIEVuc3VyZSBwcm9wZXIgYWxpZ25tZW50IG9mIHRoZSB2dWUgbWF0ZXJpYWwgaWNvbnNcbiovXG4ubWF0ZXJpYWwtZGVzaWduLWljb25bZGF0YS12LWNmMzk5MTkwXSB7XG4gIGRpc3BsYXk6IGZsZXg7XG4gIGFsaWduLXNlbGY6IGNlbnRlcjtcbiAganVzdGlmeS1zZWxmOiBjZW50ZXI7XG4gIGFsaWduLWl0ZW1zOiBjZW50ZXI7XG4gIGp1c3RpZnktY29udGVudDogY2VudGVyO1xufVxuLmxvYWRpbmctaWNvbltkYXRhLXYtY2YzOTkxOTBdIHtcbiAgb3ZlcmZsb3c6IGhpZGRlbjtcbn1cbi5sb2FkaW5nLWljb24gc3ZnW2RhdGEtdi1jZjM5OTE5MF0ge1xuICBhbmltYXRpb246IHJvdGF0ZSB2YXIoLS1hbmltYXRpb24tZHVyYXRpb24sIDAuOHMpIGxpbmVhciBpbmZpbml0ZTtcbn0iXSwic291cmNlUm9vdCI6IiJ9 */</style><style>/**
* SPDX-FileCopyrightText: 2019 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/**
* SPDX-FileCopyrightText: 2021 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/*
* Ensure proper alignment of the vue material icons
*/
.material-design-icon[data-v-1639aad0] {
display: flex;
align-self: center;
justify-self: center;
align-items: center;
justify-content: center;
}
.modal-mask[data-v-1639aad0] {
position: fixed;
z-index: 9998;
top: 0;
inset-inline-start: 0;
display: block;
width: 100%;
height: 100%;
--backdrop-color: 0, 0, 0;
background-color: rgba(var(--backdrop-color), 0.5);
}
.modal-mask[data-v-1639aad0], .modal-mask[data-v-1639aad0] * {
box-sizing: border-box;
}
.modal-mask--opaque[data-v-1639aad0] {
background-color: rgba(var(--backdrop-color), 0.92);
}
.modal-mask--light[data-v-1639aad0] {
--backdrop-color: 255, 255, 255;
}
.modal-header[data-v-1639aad0] {
position: absolute;
z-index: 10001;
top: 0;
inset-inline: 0 0;
display: flex !important;
align-items: center;
justify-content: center;
width: 100%;
height: var(--header-height);
overflow: hidden;
transition: opacity 250ms, visibility 250ms;
}
.modal-header__name[data-v-1639aad0] {
overflow-x: hidden;
width: 100%;
padding: 0 calc(var(--default-clickable-area) * 3) 0 12px;
transition: padding ease 100ms;
white-space: nowrap;
text-overflow: ellipsis;
font-size: 16px;
margin-block: 0;
}
@media only screen and (min-width: 1024px) {
.modal-header__name[data-v-1639aad0] {
padding-inline-start: calc(var(--default-clickable-area) * 3);
text-align: center;
}
}
.modal-header .icons-menu[data-v-1639aad0] {
position: absolute;
inset-inline-end: 0;
display: flex;
align-items: center;
justify-content: flex-end;
}
.modal-header .icons-menu .header-close[data-v-1639aad0] {
display: flex;
align-items: center;
justify-content: center;
margin: calc((var(--header-height) - var(--default-clickable-area)) / 2);
padding: 0;
}
.modal-header .icons-menu .play-pause-icons[data-v-1639aad0] {
position: relative;
width: var(--header-height);
height: var(--header-height);
margin: 0;
padding: 0;
cursor: pointer;
border: none;
background-color: transparent;
}
.modal-header .icons-menu .play-pause-icons:hover .play-pause-icons__icon[data-v-1639aad0], .modal-header .icons-menu .play-pause-icons:focus .play-pause-icons__icon[data-v-1639aad0] {
opacity: 1;
border-radius: calc(var(--default-clickable-area) / 2);
background-color: rgba(127, 127, 127, 0.25);
}
.modal-header .icons-menu .play-pause-icons__icon[data-v-1639aad0] {
width: var(--default-clickable-area);
height: var(--default-clickable-area);
margin: calc((var(--header-height) - var(--default-clickable-area)) / 2);
cursor: pointer;
opacity: 0.7;
}
.modal-header .icons-menu[data-v-1639aad0]  .action-item {
margin: calc((var(--header-height) - var(--default-clickable-area)) / 2);
}
.modal-header .icons-menu[data-v-1639aad0]  .action-item--single {
width: var(--default-clickable-area);
height: var(--default-clickable-area);
cursor: pointer;
background-position: center;
background-size: 22px;
}
.modal-header .icons-menu .header-actions[data-v-1639aad0] button:focus-visible {
box-shadow: none !important;
outline: 2px solid #fff !important;
}
.modal-wrapper[data-v-1639aad0] {
display: flex;
align-items: center;
justify-content: center;
width: 100%;
height: 100%;
/* Navigation buttons */
}
.modal-wrapper .prev[data-v-1639aad0],
.modal-wrapper .next[data-v-1639aad0] {
z-index: 10000;
height: 35vh;
min-height: 300px;
position: absolute;
transition: opacity 250ms;
color: white;
}
.modal-wrapper .prev[data-v-1639aad0]:focus-visible,
.modal-wrapper .next[data-v-1639aad0]:focus-visible {
box-shadow: 0 0 0 2px var(--color-primary-element-text);
background-color: var(--color-box-shadow);
}
.modal-wrapper .prev[data-v-1639aad0] {
inset-inline-start: 2px;
}
.modal-wrapper .next[data-v-1639aad0] {
inset-inline-end: 2px;
}
.modal-wrapper[data-v-1639aad0] {
/* Content */
}
.modal-wrapper .modal-container[data-v-1639aad0] {
position: relative;
display: flex;
padding: 0;
transition: transform 300ms ease;
border-radius: var(--border-radius-container);
background-color: var(--color-main-background);
color: var(--color-main-text);
box-shadow: 0 0 40px rgba(0, 0, 0, 0.2);
overflow: auto;
}
.modal-wrapper .modal-container__close[data-v-1639aad0] {
z-index: 1;
position: absolute;
top: 4px;
inset-inline-end: var(--default-grid-baseline);
}
.modal-wrapper .modal-container__content[data-v-1639aad0] {
width: 100%;
min-height: 52px;
overflow: auto;
}
.modal-wrapper--small > .modal-container[data-v-1639aad0] {
width: 400px;
max-width: 90%;
max-height: min(90%, 100% - 2 * var(--header-height));
}
.modal-wrapper--normal > .modal-container[data-v-1639aad0] {
max-width: 90%;
width: 600px;
max-height: min(90%, 100% - 2 * var(--header-height));
}
.modal-wrapper--large > .modal-container[data-v-1639aad0] {
max-width: 90%;
width: 900px;
max-height: min(90%, 100% - 2 * var(--header-height));
}
.modal-wrapper--full > .modal-container[data-v-1639aad0] {
width: 100%;
height: calc(100% - var(--header-height));
position: absolute;
top: var(--header-height);
border-radius: 0;
}
@media only screen and ((max-width: 512px) or (max-height: 400px)) {
.modal-wrapper .modal-container[data-v-1639aad0] {
max-width: initial;
width: 100%;
max-height: initial;
height: calc(100% - var(--header-height));
position: absolute;
top: var(--header-height);
border-radius: 0;
}
}

/* TRANSITIONS */
.fade-enter-active[data-v-1639aad0],
.fade-leave-active[data-v-1639aad0] {
transition: opacity 250ms;
}
.fade-enter-from[data-v-1639aad0],
.fade-leave-to[data-v-1639aad0] {
opacity: 0;
}
.fade-visibility-enter-from[data-v-1639aad0],
.fade-visibility-leave-to[data-v-1639aad0] {
visibility: hidden;
opacity: 0;
}
.modal-in-enter-active[data-v-1639aad0],
.modal-in-leave-active[data-v-1639aad0],
.modal-out-enter-active[data-v-1639aad0],
.modal-out-leave-active[data-v-1639aad0] {
transition: opacity 250ms;
}
.modal-in-enter-from[data-v-1639aad0],
.modal-in-leave-to[data-v-1639aad0],
.modal-out-enter-from[data-v-1639aad0],
.modal-out-leave-to[data-v-1639aad0] {
opacity: 0;
}
.modal-in-enter .modal-container[data-v-1639aad0],
.modal-in-leave-to .modal-container[data-v-1639aad0] {
transform: scale(0.9);
}
.modal-out-enter .modal-container[data-v-1639aad0],
.modal-out-leave-to .modal-container[data-v-1639aad0] {
transform: scale(1.1);
}
.modal-mask .play-pause-icons .progress-ring[data-v-1639aad0] {
position: absolute;
top: 0;
inset-inline-start: 0;
transform: rotate(-90deg);
}
.modal-mask .play-pause-icons .progress-ring .progress-ring__circle[data-v-1639aad0] {
transition: 100ms stroke-dashoffset;
transform-origin: 50% 50%;
animation: progressring-1639aad0 linear var(--3caa6a4b) infinite;
stroke-linecap: round;
stroke-dashoffset: 94.2477796077;
stroke-dasharray: 94.2477796077;
}
.modal-mask .play-pause-icons--paused .play-pause-icons__icon[data-v-1639aad0] {
animation: breath-1639aad0 2s cubic-bezier(0.4, 0, 0.2, 1) infinite;
}
.modal-mask .play-pause-icons--paused .progress-ring__circle[data-v-1639aad0] {
animation-play-state: paused !important;
}
@keyframes progressring-1639aad0 {
from {
stroke-dashoffset: 94.2477796077;
}
to {
stroke-dashoffset: 0;
}
}
@keyframes breath-1639aad0 {
0% {
opacity: 1;
}
50% {
opacity: 0;
}
100% {
opacity: 1;
}
}
/*# sourceMappingURL=data:application/json;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIndlYnBhY2s6Ly8uL25vZGVfbW9kdWxlcy9AbmV4dGNsb3VkL2RpYWxvZ3Mvbm9kZV9tb2R1bGVzL0BuZXh0Y2xvdWQvdnVlL2Rpc3QvYXNzZXRzL05jTW9kYWwtRExXdlE4RUEuY3NzIl0sIm5hbWVzIjpbXSwibWFwcGluZ3MiOiJBQUFBOzs7RUFHRTtBQUNGOzs7RUFHRTtBQUNGOztDQUVDO0FBQ0Q7RUFDRSxhQUFhO0VBQ2Isa0JBQWtCO0VBQ2xCLG9CQUFvQjtFQUNwQixtQkFBbUI7RUFDbkIsdUJBQXVCO0FBQ3pCO0FBQ0E7RUFDRSxlQUFlO0VBQ2YsYUFBYTtFQUNiLE1BQU07RUFDTixxQkFBcUI7RUFDckIsY0FBYztFQUNkLFdBQVc7RUFDWCxZQUFZO0VBQ1oseUJBQXlCO0VBQ3pCLGtEQUFrRDtBQUNwRDtBQUNBO0VBQ0Usc0JBQXNCO0FBQ3hCO0FBQ0E7RUFDRSxtREFBbUQ7QUFDckQ7QUFDQTtFQUNFLCtCQUErQjtBQUNqQztBQUNBO0VBQ0Usa0JBQWtCO0VBQ2xCLGNBQWM7RUFDZCxNQUFNO0VBQ04saUJBQWlCO0VBQ2pCLHdCQUF3QjtFQUN4QixtQkFBbUI7RUFDbkIsdUJBQXVCO0VBQ3ZCLFdBQVc7RUFDWCw0QkFBNEI7RUFDNUIsZ0JBQWdCO0VBQ2hCLDJDQUEyQztBQUM3QztBQUNBO0VBQ0Usa0JBQWtCO0VBQ2xCLFdBQVc7RUFDWCx5REFBeUQ7RUFDekQsOEJBQThCO0VBQzlCLG1CQUFtQjtFQUNuQix1QkFBdUI7RUFDdkIsZUFBZTtFQUNmLGVBQWU7QUFDakI7QUFDQTtBQUNBO0lBQ0ksNkRBQTZEO0lBQzdELGtCQUFrQjtBQUN0QjtBQUNBO0FBQ0E7RUFDRSxrQkFBa0I7RUFDbEIsbUJBQW1CO0VBQ25CLGFBQWE7RUFDYixtQkFBbUI7RUFDbkIseUJBQXlCO0FBQzNCO0FBQ0E7RUFDRSxhQUFhO0VBQ2IsbUJBQW1CO0VBQ25CLHVCQUF1QjtFQUN2Qix3RUFBd0U7RUFDeEUsVUFBVTtBQUNaO0FBQ0E7RUFDRSxrQkFBa0I7RUFDbEIsMkJBQTJCO0VBQzNCLDRCQUE0QjtFQUM1QixTQUFTO0VBQ1QsVUFBVTtFQUNWLGVBQWU7RUFDZixZQUFZO0VBQ1osNkJBQTZCO0FBQy9CO0FBQ0E7RUFDRSxVQUFVO0VBQ1Ysc0RBQXNEO0VBQ3RELDJDQUEyQztBQUM3QztBQUNBO0VBQ0Usb0NBQW9DO0VBQ3BDLHFDQUFxQztFQUNyQyx3RUFBd0U7RUFDeEUsZUFBZTtFQUNmLFlBQVk7QUFDZDtBQUNBO0VBQ0Usd0VBQXdFO0FBQzFFO0FBQ0E7RUFDRSxvQ0FBb0M7RUFDcEMscUNBQXFDO0VBQ3JDLGVBQWU7RUFDZiwyQkFBMkI7RUFDM0IscUJBQXFCO0FBQ3ZCO0FBQ0E7RUFDRSwyQkFBMkI7RUFDM0Isa0NBQWtDO0FBQ3BDO0FBQ0E7RUFDRSxhQUFhO0VBQ2IsbUJBQW1CO0VBQ25CLHVCQUF1QjtFQUN2QixXQUFXO0VBQ1gsWUFBWTtFQUNaLHVCQUF1QjtBQUN6QjtBQUNBOztFQUVFLGNBQWM7RUFDZCxZQUFZO0VBQ1osaUJBQWlCO0VBQ2pCLGtCQUFrQjtFQUNsQix5QkFBeUI7RUFDekIsWUFBWTtBQUNkO0FBQ0E7O0VBRUUsdURBQXVEO0VBQ3ZELHlDQUF5QztBQUMzQztBQUNBO0VBQ0UsdUJBQXVCO0FBQ3pCO0FBQ0E7RUFDRSxxQkFBcUI7QUFDdkI7QUFDQTtFQUNFLFlBQVk7QUFDZDtBQUNBO0VBQ0Usa0JBQWtCO0VBQ2xCLGFBQWE7RUFDYixVQUFVO0VBQ1YsZ0NBQWdDO0VBQ2hDLDZDQUE2QztFQUM3Qyw4Q0FBOEM7RUFDOUMsNkJBQTZCO0VBQzdCLHVDQUF1QztFQUN2QyxjQUFjO0FBQ2hCO0FBQ0E7RUFDRSxVQUFVO0VBQ1Ysa0JBQWtCO0VBQ2xCLFFBQVE7RUFDUiw4Q0FBOEM7QUFDaEQ7QUFDQTtFQUNFLFdBQVc7RUFDWCxnQkFBZ0I7RUFDaEIsY0FBYztBQUNoQjtBQUNBO0VBQ0UsWUFBWTtFQUNaLGNBQWM7RUFDZCxxREFBcUQ7QUFDdkQ7QUFDQTtFQUNFLGNBQWM7RUFDZCxZQUFZO0VBQ1oscURBQXFEO0FBQ3ZEO0FBQ0E7RUFDRSxjQUFjO0VBQ2QsWUFBWTtFQUNaLHFEQUFxRDtBQUN2RDtBQUNBO0VBQ0UsV0FBVztFQUNYLHlDQUF5QztFQUN6QyxrQkFBa0I7RUFDbEIseUJBQXlCO0VBQ3pCLGdCQUFnQjtBQUNsQjtBQUNBO0FBQ0E7SUFDSSxrQkFBa0I7SUFDbEIsV0FBVztJQUNYLG1CQUFtQjtJQUNuQix5Q0FBeUM7SUFDekMsa0JBQWtCO0lBQ2xCLHlCQUF5QjtJQUN6QixnQkFBZ0I7QUFDcEI7QUFDQTs7QUFFQSxnQkFBZ0I7QUFDaEI7O0VBRUUseUJBQXlCO0FBQzNCO0FBQ0E7O0VBRUUsVUFBVTtBQUNaO0FBQ0E7O0VBRUUsa0JBQWtCO0VBQ2xCLFVBQVU7QUFDWjtBQUNBOzs7O0VBSUUseUJBQXlCO0FBQzNCO0FBQ0E7Ozs7RUFJRSxVQUFVO0FBQ1o7QUFDQTs7RUFFRSxxQkFBcUI7QUFDdkI7QUFDQTs7RUFFRSxxQkFBcUI7QUFDdkI7QUFDQTtFQUNFLGtCQUFrQjtFQUNsQixNQUFNO0VBQ04scUJBQXFCO0VBQ3JCLHlCQUF5QjtBQUMzQjtBQUNBO0VBQ0UsbUNBQW1DO0VBQ25DLHlCQUF5QjtFQUN6QixnRUFBZ0U7RUFDaEUscUJBQXFCO0VBQ3JCLGdDQUFnQztFQUNoQywrQkFBK0I7QUFDakM7QUFDQTtFQUNFLG1FQUFtRTtBQUNyRTtBQUNBO0VBQ0UsdUNBQXVDO0FBQ3pDO0FBQ0E7QUFDQTtJQUNJLGdDQUFnQztBQUNwQztBQUNBO0lBQ0ksb0JBQW9CO0FBQ3hCO0FBQ0E7QUFDQTtBQUNBO0lBQ0ksVUFBVTtBQUNkO0FBQ0E7SUFDSSxVQUFVO0FBQ2Q7QUFDQTtJQUNJLFVBQVU7QUFDZDtBQUNBIiwic291cmNlc0NvbnRlbnQiOlsiLyoqXG4gKiBTUERYLUZpbGVDb3B5cmlnaHRUZXh0OiAyMDE5IE5leHRjbG91ZCBHbWJIIGFuZCBOZXh0Y2xvdWQgY29udHJpYnV0b3JzXG4gKiBTUERYLUxpY2Vuc2UtSWRlbnRpZmllcjogQUdQTC0zLjAtb3ItbGF0ZXJcbiAqL1xuLyoqXG4gKiBTUERYLUZpbGVDb3B5cmlnaHRUZXh0OiAyMDIxIE5leHRjbG91ZCBHbWJIIGFuZCBOZXh0Y2xvdWQgY29udHJpYnV0b3JzXG4gKiBTUERYLUxpY2Vuc2UtSWRlbnRpZmllcjogQUdQTC0zLjAtb3ItbGF0ZXJcbiAqL1xuLypcbiogRW5zdXJlIHByb3BlciBhbGlnbm1lbnQgb2YgdGhlIHZ1ZSBtYXRlcmlhbCBpY29uc1xuKi9cbi5tYXRlcmlhbC1kZXNpZ24taWNvbltkYXRhLXYtMTYzOWFhZDBdIHtcbiAgZGlzcGxheTogZmxleDtcbiAgYWxpZ24tc2VsZjogY2VudGVyO1xuICBqdXN0aWZ5LXNlbGY6IGNlbnRlcjtcbiAgYWxpZ24taXRlbXM6IGNlbnRlcjtcbiAganVzdGlmeS1jb250ZW50OiBjZW50ZXI7XG59XG4ubW9kYWwtbWFza1tkYXRhLXYtMTYzOWFhZDBdIHtcbiAgcG9zaXRpb246IGZpeGVkO1xuICB6LWluZGV4OiA5OTk4O1xuICB0b3A6IDA7XG4gIGluc2V0LWlubGluZS1zdGFydDogMDtcbiAgZGlzcGxheTogYmxvY2s7XG4gIHdpZHRoOiAxMDAlO1xuICBoZWlnaHQ6IDEwMCU7XG4gIC0tYmFja2Ryb3AtY29sb3I6IDAsIDAsIDA7XG4gIGJhY2tncm91bmQtY29sb3I6IHJnYmEodmFyKC0tYmFja2Ryb3AtY29sb3IpLCAwLjUpO1xufVxuLm1vZGFsLW1hc2tbZGF0YS12LTE2MzlhYWQwXSwgLm1vZGFsLW1hc2tbZGF0YS12LTE2MzlhYWQwXSAqIHtcbiAgYm94LXNpemluZzogYm9yZGVyLWJveDtcbn1cbi5tb2RhbC1tYXNrLS1vcGFxdWVbZGF0YS12LTE2MzlhYWQwXSB7XG4gIGJhY2tncm91bmQtY29sb3I6IHJnYmEodmFyKC0tYmFja2Ryb3AtY29sb3IpLCAwLjkyKTtcbn1cbi5tb2RhbC1tYXNrLS1saWdodFtkYXRhLXYtMTYzOWFhZDBdIHtcbiAgLS1iYWNrZHJvcC1jb2xvcjogMjU1LCAyNTUsIDI1NTtcbn1cbi5tb2RhbC1oZWFkZXJbZGF0YS12LTE2MzlhYWQwXSB7XG4gIHBvc2l0aW9uOiBhYnNvbHV0ZTtcbiAgei1pbmRleDogMTAwMDE7XG4gIHRvcDogMDtcbiAgaW5zZXQtaW5saW5lOiAwIDA7XG4gIGRpc3BsYXk6IGZsZXggIWltcG9ydGFudDtcbiAgYWxpZ24taXRlbXM6IGNlbnRlcjtcbiAganVzdGlmeS1jb250ZW50OiBjZW50ZXI7XG4gIHdpZHRoOiAxMDAlO1xuICBoZWlnaHQ6IHZhcigtLWhlYWRlci1oZWlnaHQpO1xuICBvdmVyZmxvdzogaGlkZGVuO1xuICB0cmFuc2l0aW9uOiBvcGFjaXR5IDI1MG1zLCB2aXNpYmlsaXR5IDI1MG1zO1xufVxuLm1vZGFsLWhlYWRlcl9fbmFtZVtkYXRhLXYtMTYzOWFhZDBdIHtcbiAgb3ZlcmZsb3cteDogaGlkZGVuO1xuICB3aWR0aDogMTAwJTtcbiAgcGFkZGluZzogMCBjYWxjKHZhcigtLWRlZmF1bHQtY2xpY2thYmxlLWFyZWEpICogMykgMCAxMnB4O1xuICB0cmFuc2l0aW9uOiBwYWRkaW5nIGVhc2UgMTAwbXM7XG4gIHdoaXRlLXNwYWNlOiBub3dyYXA7XG4gIHRleHQtb3ZlcmZsb3c6IGVsbGlwc2lzO1xuICBmb250LXNpemU6IDE2cHg7XG4gIG1hcmdpbi1ibG9jazogMDtcbn1cbkBtZWRpYSBvbmx5IHNjcmVlbiBhbmQgKG1pbi13aWR0aDogMTAyNHB4KSB7XG4ubW9kYWwtaGVhZGVyX19uYW1lW2RhdGEtdi0xNjM5YWFkMF0ge1xuICAgIHBhZGRpbmctaW5saW5lLXN0YXJ0OiBjYWxjKHZhcigtLWRlZmF1bHQtY2xpY2thYmxlLWFyZWEpICogMyk7XG4gICAgdGV4dC1hbGlnbjogY2VudGVyO1xufVxufVxuLm1vZGFsLWhlYWRlciAuaWNvbnMtbWVudVtkYXRhLXYtMTYzOWFhZDBdIHtcbiAgcG9zaXRpb246IGFic29sdXRlO1xuICBpbnNldC1pbmxpbmUtZW5kOiAwO1xuICBkaXNwbGF5OiBmbGV4O1xuICBhbGlnbi1pdGVtczogY2VudGVyO1xuICBqdXN0aWZ5LWNvbnRlbnQ6IGZsZXgtZW5kO1xufVxuLm1vZGFsLWhlYWRlciAuaWNvbnMtbWVudSAuaGVhZGVyLWNsb3NlW2RhdGEtdi0xNjM5YWFkMF0ge1xuICBkaXNwbGF5OiBmbGV4O1xuICBhbGlnbi1pdGVtczogY2VudGVyO1xuICBqdXN0aWZ5LWNvbnRlbnQ6IGNlbnRlcjtcbiAgbWFyZ2luOiBjYWxjKCh2YXIoLS1oZWFkZXItaGVpZ2h0KSAtIHZhcigtLWRlZmF1bHQtY2xpY2thYmxlLWFyZWEpKSAvIDIpO1xuICBwYWRkaW5nOiAwO1xufVxuLm1vZGFsLWhlYWRlciAuaWNvbnMtbWVudSAucGxheS1wYXVzZS1pY29uc1tkYXRhLXYtMTYzOWFhZDBdIHtcbiAgcG9zaXRpb246IHJlbGF0aXZlO1xuICB3aWR0aDogdmFyKC0taGVhZGVyLWhlaWdodCk7XG4gIGhlaWdodDogdmFyKC0taGVhZGVyLWhlaWdodCk7XG4gIG1hcmdpbjogMDtcbiAgcGFkZGluZzogMDtcbiAgY3Vyc29yOiBwb2ludGVyO1xuICBib3JkZXI6IG5vbmU7XG4gIGJhY2tncm91bmQtY29sb3I6IHRyYW5zcGFyZW50O1xufVxuLm1vZGFsLWhlYWRlciAuaWNvbnMtbWVudSAucGxheS1wYXVzZS1pY29uczpob3ZlciAucGxheS1wYXVzZS1pY29uc19faWNvbltkYXRhLXYtMTYzOWFhZDBdLCAubW9kYWwtaGVhZGVyIC5pY29ucy1tZW51IC5wbGF5LXBhdXNlLWljb25zOmZvY3VzIC5wbGF5LXBhdXNlLWljb25zX19pY29uW2RhdGEtdi0xNjM5YWFkMF0ge1xuICBvcGFjaXR5OiAxO1xuICBib3JkZXItcmFkaXVzOiBjYWxjKHZhcigtLWRlZmF1bHQtY2xpY2thYmxlLWFyZWEpIC8gMik7XG4gIGJhY2tncm91bmQtY29sb3I6IHJnYmEoMTI3LCAxMjcsIDEyNywgMC4yNSk7XG59XG4ubW9kYWwtaGVhZGVyIC5pY29ucy1tZW51IC5wbGF5LXBhdXNlLWljb25zX19pY29uW2RhdGEtdi0xNjM5YWFkMF0ge1xuICB3aWR0aDogdmFyKC0tZGVmYXVsdC1jbGlja2FibGUtYXJlYSk7XG4gIGhlaWdodDogdmFyKC0tZGVmYXVsdC1jbGlja2FibGUtYXJlYSk7XG4gIG1hcmdpbjogY2FsYygodmFyKC0taGVhZGVyLWhlaWdodCkgLSB2YXIoLS1kZWZhdWx0LWNsaWNrYWJsZS1hcmVhKSkgLyAyKTtcbiAgY3Vyc29yOiBwb2ludGVyO1xuICBvcGFjaXR5OiAwLjc7XG59XG4ubW9kYWwtaGVhZGVyIC5pY29ucy1tZW51W2RhdGEtdi0xNjM5YWFkMF0gIC5hY3Rpb24taXRlbSB7XG4gIG1hcmdpbjogY2FsYygodmFyKC0taGVhZGVyLWhlaWdodCkgLSB2YXIoLS1kZWZhdWx0LWNsaWNrYWJsZS1hcmVhKSkgLyAyKTtcbn1cbi5tb2RhbC1oZWFkZXIgLmljb25zLW1lbnVbZGF0YS12LTE2MzlhYWQwXSAgLmFjdGlvbi1pdGVtLS1zaW5nbGUge1xuICB3aWR0aDogdmFyKC0tZGVmYXVsdC1jbGlja2FibGUtYXJlYSk7XG4gIGhlaWdodDogdmFyKC0tZGVmYXVsdC1jbGlja2FibGUtYXJlYSk7XG4gIGN1cnNvcjogcG9pbnRlcjtcbiAgYmFja2dyb3VuZC1wb3NpdGlvbjogY2VudGVyO1xuICBiYWNrZ3JvdW5kLXNpemU6IDIycHg7XG59XG4ubW9kYWwtaGVhZGVyIC5pY29ucy1tZW51IC5oZWFkZXItYWN0aW9uc1tkYXRhLXYtMTYzOWFhZDBdIGJ1dHRvbjpmb2N1cy12aXNpYmxlIHtcbiAgYm94LXNoYWRvdzogbm9uZSAhaW1wb3J0YW50O1xuICBvdXRsaW5lOiAycHggc29saWQgI2ZmZiAhaW1wb3J0YW50O1xufVxuLm1vZGFsLXdyYXBwZXJbZGF0YS12LTE2MzlhYWQwXSB7XG4gIGRpc3BsYXk6IGZsZXg7XG4gIGFsaWduLWl0ZW1zOiBjZW50ZXI7XG4gIGp1c3RpZnktY29udGVudDogY2VudGVyO1xuICB3aWR0aDogMTAwJTtcbiAgaGVpZ2h0OiAxMDAlO1xuICAvKiBOYXZpZ2F0aW9uIGJ1dHRvbnMgKi9cbn1cbi5tb2RhbC13cmFwcGVyIC5wcmV2W2RhdGEtdi0xNjM5YWFkMF0sXG4ubW9kYWwtd3JhcHBlciAubmV4dFtkYXRhLXYtMTYzOWFhZDBdIHtcbiAgei1pbmRleDogMTAwMDA7XG4gIGhlaWdodDogMzV2aDtcbiAgbWluLWhlaWdodDogMzAwcHg7XG4gIHBvc2l0aW9uOiBhYnNvbHV0ZTtcbiAgdHJhbnNpdGlvbjogb3BhY2l0eSAyNTBtcztcbiAgY29sb3I6IHdoaXRlO1xufVxuLm1vZGFsLXdyYXBwZXIgLnByZXZbZGF0YS12LTE2MzlhYWQwXTpmb2N1cy12aXNpYmxlLFxuLm1vZGFsLXdyYXBwZXIgLm5leHRbZGF0YS12LTE2MzlhYWQwXTpmb2N1cy12aXNpYmxlIHtcbiAgYm94LXNoYWRvdzogMCAwIDAgMnB4IHZhcigtLWNvbG9yLXByaW1hcnktZWxlbWVudC10ZXh0KTtcbiAgYmFja2dyb3VuZC1jb2xvcjogdmFyKC0tY29sb3ItYm94LXNoYWRvdyk7XG59XG4ubW9kYWwtd3JhcHBlciAucHJldltkYXRhLXYtMTYzOWFhZDBdIHtcbiAgaW5zZXQtaW5saW5lLXN0YXJ0OiAycHg7XG59XG4ubW9kYWwtd3JhcHBlciAubmV4dFtkYXRhLXYtMTYzOWFhZDBdIHtcbiAgaW5zZXQtaW5saW5lLWVuZDogMnB4O1xufVxuLm1vZGFsLXdyYXBwZXJbZGF0YS12LTE2MzlhYWQwXSB7XG4gIC8qIENvbnRlbnQgKi9cbn1cbi5tb2RhbC13cmFwcGVyIC5tb2RhbC1jb250YWluZXJbZGF0YS12LTE2MzlhYWQwXSB7XG4gIHBvc2l0aW9uOiByZWxhdGl2ZTtcbiAgZGlzcGxheTogZmxleDtcbiAgcGFkZGluZzogMDtcbiAgdHJhbnNpdGlvbjogdHJhbnNmb3JtIDMwMG1zIGVhc2U7XG4gIGJvcmRlci1yYWRpdXM6IHZhcigtLWJvcmRlci1yYWRpdXMtY29udGFpbmVyKTtcbiAgYmFja2dyb3VuZC1jb2xvcjogdmFyKC0tY29sb3ItbWFpbi1iYWNrZ3JvdW5kKTtcbiAgY29sb3I6IHZhcigtLWNvbG9yLW1haW4tdGV4dCk7XG4gIGJveC1zaGFkb3c6IDAgMCA0MHB4IHJnYmEoMCwgMCwgMCwgMC4yKTtcbiAgb3ZlcmZsb3c6IGF1dG87XG59XG4ubW9kYWwtd3JhcHBlciAubW9kYWwtY29udGFpbmVyX19jbG9zZVtkYXRhLXYtMTYzOWFhZDBdIHtcbiAgei1pbmRleDogMTtcbiAgcG9zaXRpb246IGFic29sdXRlO1xuICB0b3A6IDRweDtcbiAgaW5zZXQtaW5saW5lLWVuZDogdmFyKC0tZGVmYXVsdC1ncmlkLWJhc2VsaW5lKTtcbn1cbi5tb2RhbC13cmFwcGVyIC5tb2RhbC1jb250YWluZXJfX2NvbnRlbnRbZGF0YS12LTE2MzlhYWQwXSB7XG4gIHdpZHRoOiAxMDAlO1xuICBtaW4taGVpZ2h0OiA1MnB4O1xuICBvdmVyZmxvdzogYXV0bztcbn1cbi5tb2RhbC13cmFwcGVyLS1zbWFsbCA+IC5tb2RhbC1jb250YWluZXJbZGF0YS12LTE2MzlhYWQwXSB7XG4gIHdpZHRoOiA0MDBweDtcbiAgbWF4LXdpZHRoOiA5MCU7XG4gIG1heC1oZWlnaHQ6IG1pbig5MCUsIDEwMCUgLSAyICogdmFyKC0taGVhZGVyLWhlaWdodCkpO1xufVxuLm1vZGFsLXdyYXBwZXItLW5vcm1hbCA+IC5tb2RhbC1jb250YWluZXJbZGF0YS12LTE2MzlhYWQwXSB7XG4gIG1heC13aWR0aDogOTAlO1xuICB3aWR0aDogNjAwcHg7XG4gIG1heC1oZWlnaHQ6IG1pbig5MCUsIDEwMCUgLSAyICogdmFyKC0taGVhZGVyLWhlaWdodCkpO1xufVxuLm1vZGFsLXdyYXBwZXItLWxhcmdlID4gLm1vZGFsLWNvbnRhaW5lcltkYXRhLXYtMTYzOWFhZDBdIHtcbiAgbWF4LXdpZHRoOiA5MCU7XG4gIHdpZHRoOiA5MDBweDtcbiAgbWF4LWhlaWdodDogbWluKDkwJSwgMTAwJSAtIDIgKiB2YXIoLS1oZWFkZXItaGVpZ2h0KSk7XG59XG4ubW9kYWwtd3JhcHBlci0tZnVsbCA+IC5tb2RhbC1jb250YWluZXJbZGF0YS12LTE2MzlhYWQwXSB7XG4gIHdpZHRoOiAxMDAlO1xuICBoZWlnaHQ6IGNhbGMoMTAwJSAtIHZhcigtLWhlYWRlci1oZWlnaHQpKTtcbiAgcG9zaXRpb246IGFic29sdXRlO1xuICB0b3A6IHZhcigtLWhlYWRlci1oZWlnaHQpO1xuICBib3JkZXItcmFkaXVzOiAwO1xufVxuQG1lZGlhIG9ubHkgc2NyZWVuIGFuZCAoKG1heC13aWR0aDogNTEycHgpIG9yIChtYXgtaGVpZ2h0OiA0MDBweCkpIHtcbi5tb2RhbC13cmFwcGVyIC5tb2RhbC1jb250YWluZXJbZGF0YS12LTE2MzlhYWQwXSB7XG4gICAgbWF4LXdpZHRoOiBpbml0aWFsO1xuICAgIHdpZHRoOiAxMDAlO1xuICAgIG1heC1oZWlnaHQ6IGluaXRpYWw7XG4gICAgaGVpZ2h0OiBjYWxjKDEwMCUgLSB2YXIoLS1oZWFkZXItaGVpZ2h0KSk7XG4gICAgcG9zaXRpb246IGFic29sdXRlO1xuICAgIHRvcDogdmFyKC0taGVhZGVyLWhlaWdodCk7XG4gICAgYm9yZGVyLXJhZGl1czogMDtcbn1cbn1cblxuLyogVFJBTlNJVElPTlMgKi9cbi5mYWRlLWVudGVyLWFjdGl2ZVtkYXRhLXYtMTYzOWFhZDBdLFxuLmZhZGUtbGVhdmUtYWN0aXZlW2RhdGEtdi0xNjM5YWFkMF0ge1xuICB0cmFuc2l0aW9uOiBvcGFjaXR5IDI1MG1zO1xufVxuLmZhZGUtZW50ZXItZnJvbVtkYXRhLXYtMTYzOWFhZDBdLFxuLmZhZGUtbGVhdmUtdG9bZGF0YS12LTE2MzlhYWQwXSB7XG4gIG9wYWNpdHk6IDA7XG59XG4uZmFkZS12aXNpYmlsaXR5LWVudGVyLWZyb21bZGF0YS12LTE2MzlhYWQwXSxcbi5mYWRlLXZpc2liaWxpdHktbGVhdmUtdG9bZGF0YS12LTE2MzlhYWQwXSB7XG4gIHZpc2liaWxpdHk6IGhpZGRlbjtcbiAgb3BhY2l0eTogMDtcbn1cbi5tb2RhbC1pbi1lbnRlci1hY3RpdmVbZGF0YS12LTE2MzlhYWQwXSxcbi5tb2RhbC1pbi1sZWF2ZS1hY3RpdmVbZGF0YS12LTE2MzlhYWQwXSxcbi5tb2RhbC1vdXQtZW50ZXItYWN0aXZlW2RhdGEtdi0xNjM5YWFkMF0sXG4ubW9kYWwtb3V0LWxlYXZlLWFjdGl2ZVtkYXRhLXYtMTYzOWFhZDBdIHtcbiAgdHJhbnNpdGlvbjogb3BhY2l0eSAyNTBtcztcbn1cbi5tb2RhbC1pbi1lbnRlci1mcm9tW2RhdGEtdi0xNjM5YWFkMF0sXG4ubW9kYWwtaW4tbGVhdmUtdG9bZGF0YS12LTE2MzlhYWQwXSxcbi5tb2RhbC1vdXQtZW50ZXItZnJvbVtkYXRhLXYtMTYzOWFhZDBdLFxuLm1vZGFsLW91dC1sZWF2ZS10b1tkYXRhLXYtMTYzOWFhZDBdIHtcbiAgb3BhY2l0eTogMDtcbn1cbi5tb2RhbC1pbi1lbnRlciAubW9kYWwtY29udGFpbmVyW2RhdGEtdi0xNjM5YWFkMF0sXG4ubW9kYWwtaW4tbGVhdmUtdG8gLm1vZGFsLWNvbnRhaW5lcltkYXRhLXYtMTYzOWFhZDBdIHtcbiAgdHJhbnNmb3JtOiBzY2FsZSgwLjkpO1xufVxuLm1vZGFsLW91dC1lbnRlciAubW9kYWwtY29udGFpbmVyW2RhdGEtdi0xNjM5YWFkMF0sXG4ubW9kYWwtb3V0LWxlYXZlLXRvIC5tb2RhbC1jb250YWluZXJbZGF0YS12LTE2MzlhYWQwXSB7XG4gIHRyYW5zZm9ybTogc2NhbGUoMS4xKTtcbn1cbi5tb2RhbC1tYXNrIC5wbGF5LXBhdXNlLWljb25zIC5wcm9ncmVzcy1yaW5nW2RhdGEtdi0xNjM5YWFkMF0ge1xuICBwb3NpdGlvbjogYWJzb2x1dGU7XG4gIHRvcDogMDtcbiAgaW5zZXQtaW5saW5lLXN0YXJ0OiAwO1xuICB0cmFuc2Zvcm06IHJvdGF0ZSgtOTBkZWcpO1xufVxuLm1vZGFsLW1hc2sgLnBsYXktcGF1c2UtaWNvbnMgLnByb2dyZXNzLXJpbmcgLnByb2dyZXNzLXJpbmdfX2NpcmNsZVtkYXRhLXYtMTYzOWFhZDBdIHtcbiAgdHJhbnNpdGlvbjogMTAwbXMgc3Ryb2tlLWRhc2hvZmZzZXQ7XG4gIHRyYW5zZm9ybS1vcmlnaW46IDUwJSA1MCU7XG4gIGFuaW1hdGlvbjogcHJvZ3Jlc3NyaW5nLTE2MzlhYWQwIGxpbmVhciB2YXIoLS0zY2FhNmE0YikgaW5maW5pdGU7XG4gIHN0cm9rZS1saW5lY2FwOiByb3VuZDtcbiAgc3Ryb2tlLWRhc2hvZmZzZXQ6IDk0LjI0Nzc3OTYwNzc7XG4gIHN0cm9rZS1kYXNoYXJyYXk6IDk0LjI0Nzc3OTYwNzc7XG59XG4ubW9kYWwtbWFzayAucGxheS1wYXVzZS1pY29ucy0tcGF1c2VkIC5wbGF5LXBhdXNlLWljb25zX19pY29uW2RhdGEtdi0xNjM5YWFkMF0ge1xuICBhbmltYXRpb246IGJyZWF0aC0xNjM5YWFkMCAycyBjdWJpYy1iZXppZXIoMC40LCAwLCAwLjIsIDEpIGluZmluaXRlO1xufVxuLm1vZGFsLW1hc2sgLnBsYXktcGF1c2UtaWNvbnMtLXBhdXNlZCAucHJvZ3Jlc3MtcmluZ19fY2lyY2xlW2RhdGEtdi0xNjM5YWFkMF0ge1xuICBhbmltYXRpb24tcGxheS1zdGF0ZTogcGF1c2VkICFpbXBvcnRhbnQ7XG59XG5Aa2V5ZnJhbWVzIHByb2dyZXNzcmluZy0xNjM5YWFkMCB7XG5mcm9tIHtcbiAgICBzdHJva2UtZGFzaG9mZnNldDogOTQuMjQ3Nzc5NjA3Nztcbn1cbnRvIHtcbiAgICBzdHJva2UtZGFzaG9mZnNldDogMDtcbn1cbn1cbkBrZXlmcmFtZXMgYnJlYXRoLTE2MzlhYWQwIHtcbjAlIHtcbiAgICBvcGFjaXR5OiAxO1xufVxuNTAlIHtcbiAgICBvcGFjaXR5OiAwO1xufVxuMTAwJSB7XG4gICAgb3BhY2l0eTogMTtcbn1cbn0iXSwic291cmNlUm9vdCI6IiJ9 */</style><style>/**
* SPDX-FileCopyrightText: 2019 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/**
* SPDX-FileCopyrightText: 2021 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/*
* Ensure proper alignment of the vue material icons
*/
.material-design-icon[data-v-5f7eed6b] {
display: flex;
align-self: center;
justify-self: center;
align-items: center;
justify-content: center;
}
.action-items[data-v-5f7eed6b] {
display: flex;
align-items: center;
gap: calc((var(--default-clickable-area) - 16px) / 2 / 2);
}
.action-item[data-v-5f7eed6b] {
--open-background-color: var(--color-background-hover, $action-background-hover);
position: relative;
display: inline-block;
}
.action-item.action-item--primary[data-v-5f7eed6b] {
--open-background-color: var(--color-primary-element-hover);
}
.action-item.action-item--secondary[data-v-5f7eed6b] {
--open-background-color: var(--color-primary-element-light-hover);
}
.action-item.action-item--error[data-v-5f7eed6b] {
--open-background-color: var(--color-error-hover);
}
.action-item.action-item--warning[data-v-5f7eed6b] {
--open-background-color: var(--color-warning-hover);
}
.action-item.action-item--success[data-v-5f7eed6b] {
--open-background-color: var(--color-success-hover);
}
.action-item.action-item--tertiary-no-background[data-v-5f7eed6b] {
--open-background-color: transparent;
}
.action-item.action-item--open .action-item__menutoggle[data-v-5f7eed6b] {
background-color: var(--open-background-color);
}
.action-item__menutoggle__icon[data-v-5f7eed6b] {
width: 20px;
height: 20px;
object-fit: contain;
}/**
* SPDX-FileCopyrightText: 2019 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/**
* SPDX-FileCopyrightText: 2021 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/*
* Ensure proper alignment of the vue material icons
*/
.material-design-icon {
display: flex;
align-self: center;
justify-self: center;
align-items: center;
justify-content: center;
}
.v-popper--theme-nc-popover-9.v-popper__popper.action-item__popper .v-popper__wrapper {
border-radius: var(--border-radius-element);
}
.v-popper--theme-nc-popover-9.v-popper__popper.action-item__popper .v-popper__wrapper .v-popper__inner {
border-radius: var(--border-radius-element);
padding: 4px;
max-height: calc(100vh - var(--header-height));
overflow: auto;
}
/*# sourceMappingURL=data:application/json;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIndlYnBhY2s6Ly8uL25vZGVfbW9kdWxlcy9AbmV4dGNsb3VkL2RpYWxvZ3Mvbm9kZV9tb2R1bGVzL0BuZXh0Y2xvdWQvdnVlL2Rpc3QvYXNzZXRzL05jQWN0aW9ucy1ET0k3clJhMC5jc3MiXSwibmFtZXMiOltdLCJtYXBwaW5ncyI6IkFBQUE7OztFQUdFO0FBQ0Y7OztFQUdFO0FBQ0Y7O0NBRUM7QUFDRDtFQUNFLGFBQWE7RUFDYixrQkFBa0I7RUFDbEIsb0JBQW9CO0VBQ3BCLG1CQUFtQjtFQUNuQix1QkFBdUI7QUFDekI7QUFDQTtFQUNFLGFBQWE7RUFDYixtQkFBbUI7RUFDbkIseURBQXlEO0FBQzNEO0FBQ0E7RUFDRSxnRkFBZ0Y7RUFDaEYsa0JBQWtCO0VBQ2xCLHFCQUFxQjtBQUN2QjtBQUNBO0VBQ0UsMkRBQTJEO0FBQzdEO0FBQ0E7RUFDRSxpRUFBaUU7QUFDbkU7QUFDQTtFQUNFLGlEQUFpRDtBQUNuRDtBQUNBO0VBQ0UsbURBQW1EO0FBQ3JEO0FBQ0E7RUFDRSxtREFBbUQ7QUFDckQ7QUFDQTtFQUNFLG9DQUFvQztBQUN0QztBQUNBO0VBQ0UsOENBQThDO0FBQ2hEO0FBQ0E7RUFDRSxXQUFXO0VBQ1gsWUFBWTtFQUNaLG1CQUFtQjtBQUNyQixDQUFDOzs7RUFHQztBQUNGOzs7RUFHRTtBQUNGOztDQUVDO0FBQ0Q7RUFDRSxhQUFhO0VBQ2Isa0JBQWtCO0VBQ2xCLG9CQUFvQjtFQUNwQixtQkFBbUI7RUFDbkIsdUJBQXVCO0FBQ3pCO0FBQ0E7RUFDRSwyQ0FBMkM7QUFDN0M7QUFDQTtFQUNFLDJDQUEyQztFQUMzQyxZQUFZO0VBQ1osOENBQThDO0VBQzlDLGNBQWM7QUFDaEIiLCJzb3VyY2VzQ29udGVudCI6WyIvKipcbiAqIFNQRFgtRmlsZUNvcHlyaWdodFRleHQ6IDIwMTkgTmV4dGNsb3VkIEdtYkggYW5kIE5leHRjbG91ZCBjb250cmlidXRvcnNcbiAqIFNQRFgtTGljZW5zZS1JZGVudGlmaWVyOiBBR1BMLTMuMC1vci1sYXRlclxuICovXG4vKipcbiAqIFNQRFgtRmlsZUNvcHlyaWdodFRleHQ6IDIwMjEgTmV4dGNsb3VkIEdtYkggYW5kIE5leHRjbG91ZCBjb250cmlidXRvcnNcbiAqIFNQRFgtTGljZW5zZS1JZGVudGlmaWVyOiBBR1BMLTMuMC1vci1sYXRlclxuICovXG4vKlxuKiBFbnN1cmUgcHJvcGVyIGFsaWdubWVudCBvZiB0aGUgdnVlIG1hdGVyaWFsIGljb25zXG4qL1xuLm1hdGVyaWFsLWRlc2lnbi1pY29uW2RhdGEtdi01ZjdlZWQ2Yl0ge1xuICBkaXNwbGF5OiBmbGV4O1xuICBhbGlnbi1zZWxmOiBjZW50ZXI7XG4gIGp1c3RpZnktc2VsZjogY2VudGVyO1xuICBhbGlnbi1pdGVtczogY2VudGVyO1xuICBqdXN0aWZ5LWNvbnRlbnQ6IGNlbnRlcjtcbn1cbi5hY3Rpb24taXRlbXNbZGF0YS12LTVmN2VlZDZiXSB7XG4gIGRpc3BsYXk6IGZsZXg7XG4gIGFsaWduLWl0ZW1zOiBjZW50ZXI7XG4gIGdhcDogY2FsYygodmFyKC0tZGVmYXVsdC1jbGlja2FibGUtYXJlYSkgLSAxNnB4KSAvIDIgLyAyKTtcbn1cbi5hY3Rpb24taXRlbVtkYXRhLXYtNWY3ZWVkNmJdIHtcbiAgLS1vcGVuLWJhY2tncm91bmQtY29sb3I6IHZhcigtLWNvbG9yLWJhY2tncm91bmQtaG92ZXIsICRhY3Rpb24tYmFja2dyb3VuZC1ob3Zlcik7XG4gIHBvc2l0aW9uOiByZWxhdGl2ZTtcbiAgZGlzcGxheTogaW5saW5lLWJsb2NrO1xufVxuLmFjdGlvbi1pdGVtLmFjdGlvbi1pdGVtLS1wcmltYXJ5W2RhdGEtdi01ZjdlZWQ2Yl0ge1xuICAtLW9wZW4tYmFja2dyb3VuZC1jb2xvcjogdmFyKC0tY29sb3ItcHJpbWFyeS1lbGVtZW50LWhvdmVyKTtcbn1cbi5hY3Rpb24taXRlbS5hY3Rpb24taXRlbS0tc2Vjb25kYXJ5W2RhdGEtdi01ZjdlZWQ2Yl0ge1xuICAtLW9wZW4tYmFja2dyb3VuZC1jb2xvcjogdmFyKC0tY29sb3ItcHJpbWFyeS1lbGVtZW50LWxpZ2h0LWhvdmVyKTtcbn1cbi5hY3Rpb24taXRlbS5hY3Rpb24taXRlbS0tZXJyb3JbZGF0YS12LTVmN2VlZDZiXSB7XG4gIC0tb3Blbi1iYWNrZ3JvdW5kLWNvbG9yOiB2YXIoLS1jb2xvci1lcnJvci1ob3Zlcik7XG59XG4uYWN0aW9uLWl0ZW0uYWN0aW9uLWl0ZW0tLXdhcm5pbmdbZGF0YS12LTVmN2VlZDZiXSB7XG4gIC0tb3Blbi1iYWNrZ3JvdW5kLWNvbG9yOiB2YXIoLS1jb2xvci13YXJuaW5nLWhvdmVyKTtcbn1cbi5hY3Rpb24taXRlbS5hY3Rpb24taXRlbS0tc3VjY2Vzc1tkYXRhLXYtNWY3ZWVkNmJdIHtcbiAgLS1vcGVuLWJhY2tncm91bmQtY29sb3I6IHZhcigtLWNvbG9yLXN1Y2Nlc3MtaG92ZXIpO1xufVxuLmFjdGlvbi1pdGVtLmFjdGlvbi1pdGVtLS10ZXJ0aWFyeS1uby1iYWNrZ3JvdW5kW2RhdGEtdi01ZjdlZWQ2Yl0ge1xuICAtLW9wZW4tYmFja2dyb3VuZC1jb2xvcjogdHJhbnNwYXJlbnQ7XG59XG4uYWN0aW9uLWl0ZW0uYWN0aW9uLWl0ZW0tLW9wZW4gLmFjdGlvbi1pdGVtX19tZW51dG9nZ2xlW2RhdGEtdi01ZjdlZWQ2Yl0ge1xuICBiYWNrZ3JvdW5kLWNvbG9yOiB2YXIoLS1vcGVuLWJhY2tncm91bmQtY29sb3IpO1xufVxuLmFjdGlvbi1pdGVtX19tZW51dG9nZ2xlX19pY29uW2RhdGEtdi01ZjdlZWQ2Yl0ge1xuICB3aWR0aDogMjBweDtcbiAgaGVpZ2h0OiAyMHB4O1xuICBvYmplY3QtZml0OiBjb250YWluO1xufS8qKlxuICogU1BEWC1GaWxlQ29weXJpZ2h0VGV4dDogMjAxOSBOZXh0Y2xvdWQgR21iSCBhbmQgTmV4dGNsb3VkIGNvbnRyaWJ1dG9yc1xuICogU1BEWC1MaWNlbnNlLUlkZW50aWZpZXI6IEFHUEwtMy4wLW9yLWxhdGVyXG4gKi9cbi8qKlxuICogU1BEWC1GaWxlQ29weXJpZ2h0VGV4dDogMjAyMSBOZXh0Y2xvdWQgR21iSCBhbmQgTmV4dGNsb3VkIGNvbnRyaWJ1dG9yc1xuICogU1BEWC1MaWNlbnNlLUlkZW50aWZpZXI6IEFHUEwtMy4wLW9yLWxhdGVyXG4gKi9cbi8qXG4qIEVuc3VyZSBwcm9wZXIgYWxpZ25tZW50IG9mIHRoZSB2dWUgbWF0ZXJpYWwgaWNvbnNcbiovXG4ubWF0ZXJpYWwtZGVzaWduLWljb24ge1xuICBkaXNwbGF5OiBmbGV4O1xuICBhbGlnbi1zZWxmOiBjZW50ZXI7XG4gIGp1c3RpZnktc2VsZjogY2VudGVyO1xuICBhbGlnbi1pdGVtczogY2VudGVyO1xuICBqdXN0aWZ5LWNvbnRlbnQ6IGNlbnRlcjtcbn1cbi52LXBvcHBlci0tdGhlbWUtbmMtcG9wb3Zlci05LnYtcG9wcGVyX19wb3BwZXIuYWN0aW9uLWl0ZW1fX3BvcHBlciAudi1wb3BwZXJfX3dyYXBwZXIge1xuICBib3JkZXItcmFkaXVzOiB2YXIoLS1ib3JkZXItcmFkaXVzLWVsZW1lbnQpO1xufVxuLnYtcG9wcGVyLS10aGVtZS1uYy1wb3BvdmVyLTkudi1wb3BwZXJfX3BvcHBlci5hY3Rpb24taXRlbV9fcG9wcGVyIC52LXBvcHBlcl9fd3JhcHBlciAudi1wb3BwZXJfX2lubmVyIHtcbiAgYm9yZGVyLXJhZGl1czogdmFyKC0tYm9yZGVyLXJhZGl1cy1lbGVtZW50KTtcbiAgcGFkZGluZzogNHB4O1xuICBtYXgtaGVpZ2h0OiBjYWxjKDEwMHZoIC0gdmFyKC0taGVhZGVyLWhlaWdodCkpO1xuICBvdmVyZmxvdzogYXV0bztcbn0iXSwic291cmNlUm9vdCI6IiJ9 */</style><style>/**
* SPDX-FileCopyrightText: 2019 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/**
* SPDX-FileCopyrightText: 2021 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/*
* Ensure proper alignment of the vue material icons
*/
._material-design-icon_wpltc_12 {
display: flex;
align-self: center;
justify-self: center;
align-items: center;
justify-content: center;
}
._ncPopover_wpltc_20.v-popper--theme-nc-popover-9, ._ncPopover_wpltc_20.v-popper--theme-nc-popover-9 * {
box-sizing: border-box;
}
._ncPopover_wpltc_20.v-popper--theme-nc-popover-9 .resize-observer {
position: absolute;
top: 0;
/* stylelint-disable-next-line csstools/use-logical */ /* upstream logic */
left: 0;
z-index: -1;
width: 100%;
height: 100%;
border: none;
background-color: transparent;
pointer-events: none;
display: block;
overflow: hidden;
opacity: 0;
}
._ncPopover_wpltc_20.v-popper--theme-nc-popover-9 .resize-observer object {
display: block;
position: absolute;
top: 0;
/* stylelint-disable-next-line csstools/use-logical */ /* upstream logic */
left: 0;
height: 100%;
width: 100%;
overflow: hidden;
pointer-events: none;
z-index: -1;
}
._ncPopover_wpltc_20.v-popper--theme-nc-popover-9.v-popper__popper {
z-index: 100000;
top: 0;
/* stylelint-disable-next-line csstools/use-logical */ /* upstream logic */
left: 0;
display: block !important;
}
._ncPopover_wpltc_20.v-popper--theme-nc-popover-9.v-popper__popper .v-popper__wrapper {
/*
* In theory, "filter: drop-shadow" would look better here with arrow shadow.
* In fact, in results in a blurry popover in Chromium on scaling.
* The hypothesis is that "filter" creates a new composition layer,
* and with GPU acceleration requires the previous layers content to be rasterized.
* In combination with translate3d from floating-vue, it makes Chromium to first render and rasterize the popover
* and then apply scaling, which results in a blurry popover.
*/
box-shadow: 0 1px 10px var(--color-box-shadow);
border-radius: var(--border-radius-element);
}
._ncPopover_wpltc_20.v-popper--theme-nc-popover-9.v-popper__popper .v-popper__inner {
padding: 0;
color: var(--color-main-text);
border-radius: var(--border-radius-element);
overflow: hidden;
background: var(--color-main-background);
}
._ncPopover_wpltc_20.v-popper--theme-nc-popover-9.v-popper__popper .v-popper__arrow-container {
position: absolute;
z-index: 1;
width: 0;
height: 0;
border-style: solid;
border-color: transparent;
border-width: 10px;
}
._ncPopover_wpltc_20.v-popper--theme-nc-popover-9.v-popper__popper[data-popper-placement^=top] .v-popper__arrow-container {
bottom: -9px;
/* stylelint-disable-next-line csstools/use-logical */ /* upstream logic */
border-bottom-width: 0;
/* stylelint-disable-next-line csstools/use-logical */ /* upstream logic */
border-top-color: var(--color-main-background);
}
._ncPopover_wpltc_20.v-popper--theme-nc-popover-9.v-popper__popper[data-popper-placement^=bottom] .v-popper__arrow-container {
top: -9px;
/* stylelint-disable-next-line csstools/use-logical */ /* upstream logic */
border-top-width: 0;
/* stylelint-disable-next-line csstools/use-logical */ /* upstream logic */
border-bottom-color: var(--color-main-background);
}
._ncPopover_wpltc_20.v-popper--theme-nc-popover-9.v-popper__popper[data-popper-placement^=right] .v-popper__arrow-container {
/* stylelint-disable-next-line csstools/use-logical */ /* upstream logic */
left: -9px;
/* stylelint-disable-next-line csstools/use-logical */ /* upstream logic */
border-left-width: 0;
/* stylelint-disable-next-line csstools/use-logical */ /* upstream logic */
border-right-color: var(--color-main-background);
}
._ncPopover_wpltc_20.v-popper--theme-nc-popover-9.v-popper__popper[data-popper-placement^=left] .v-popper__arrow-container {
/* stylelint-disable-next-line csstools/use-logical */ /* upstream logic */
right: -9px;
/* stylelint-disable-next-line csstools/use-logical */ /* upstream logic */
border-right-width: 0;
/* stylelint-disable-next-line csstools/use-logical */ /* upstream logic */
border-left-color: var(--color-main-background);
}
._ncPopover_wpltc_20.v-popper--theme-nc-popover-9.v-popper__popper[aria-hidden=true] {
visibility: hidden;
transition: opacity var(--animation-quick), visibility var(--animation-quick);
opacity: 0;
}
._ncPopover_wpltc_20.v-popper--theme-nc-popover-9.v-popper__popper[aria-hidden=false] {
visibility: visible;
transition: opacity var(--animation-quick);
opacity: 1;
}
/*# sourceMappingURL=data:application/json;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIndlYnBhY2s6Ly8uL25vZGVfbW9kdWxlcy9AbmV4dGNsb3VkL2RpYWxvZ3Mvbm9kZV9tb2R1bGVzL0BuZXh0Y2xvdWQvdnVlL2Rpc3QvYXNzZXRzL05jUG9wb3Zlci1DWjNwTVU2WS5jc3MiXSwibmFtZXMiOltdLCJtYXBwaW5ncyI6IkFBQUE7OztFQUdFO0FBQ0Y7OztFQUdFO0FBQ0Y7O0NBRUM7QUFDRDtFQUNFLGFBQWE7RUFDYixrQkFBa0I7RUFDbEIsb0JBQW9CO0VBQ3BCLG1CQUFtQjtFQUNuQix1QkFBdUI7QUFDekI7QUFDQTtFQUNFLHNCQUFzQjtBQUN4QjtBQUNBO0VBQ0Usa0JBQWtCO0VBQ2xCLE1BQU07RUFDTixxREFBcUQsRUFBRSxtQkFBbUI7RUFDMUUsT0FBTztFQUNQLFdBQVc7RUFDWCxXQUFXO0VBQ1gsWUFBWTtFQUNaLFlBQVk7RUFDWiw2QkFBNkI7RUFDN0Isb0JBQW9CO0VBQ3BCLGNBQWM7RUFDZCxnQkFBZ0I7RUFDaEIsVUFBVTtBQUNaO0FBQ0E7RUFDRSxjQUFjO0VBQ2Qsa0JBQWtCO0VBQ2xCLE1BQU07RUFDTixxREFBcUQsRUFBRSxtQkFBbUI7RUFDMUUsT0FBTztFQUNQLFlBQVk7RUFDWixXQUFXO0VBQ1gsZ0JBQWdCO0VBQ2hCLG9CQUFvQjtFQUNwQixXQUFXO0FBQ2I7QUFDQTtFQUNFLGVBQWU7RUFDZixNQUFNO0VBQ04scURBQXFELEVBQUUsbUJBQW1CO0VBQzFFLE9BQU87RUFDUCx5QkFBeUI7QUFDM0I7QUFDQTtFQUNFOzs7Ozs7O0lBT0U7RUFDRiw4Q0FBOEM7RUFDOUMsMkNBQTJDO0FBQzdDO0FBQ0E7RUFDRSxVQUFVO0VBQ1YsNkJBQTZCO0VBQzdCLDJDQUEyQztFQUMzQyxnQkFBZ0I7RUFDaEIsd0NBQXdDO0FBQzFDO0FBQ0E7RUFDRSxrQkFBa0I7RUFDbEIsVUFBVTtFQUNWLFFBQVE7RUFDUixTQUFTO0VBQ1QsbUJBQW1CO0VBQ25CLHlCQUF5QjtFQUN6QixrQkFBa0I7QUFDcEI7QUFDQTtFQUNFLFlBQVk7RUFDWixxREFBcUQsRUFBRSxtQkFBbUI7RUFDMUUsc0JBQXNCO0VBQ3RCLHFEQUFxRCxFQUFFLG1CQUFtQjtFQUMxRSw4Q0FBOEM7QUFDaEQ7QUFDQTtFQUNFLFNBQVM7RUFDVCxxREFBcUQsRUFBRSxtQkFBbUI7RUFDMUUsbUJBQW1CO0VBQ25CLHFEQUFxRCxFQUFFLG1CQUFtQjtFQUMxRSxpREFBaUQ7QUFDbkQ7QUFDQTtFQUNFLHFEQUFxRCxFQUFFLG1CQUFtQjtFQUMxRSxVQUFVO0VBQ1YscURBQXFELEVBQUUsbUJBQW1CO0VBQzFFLG9CQUFvQjtFQUNwQixxREFBcUQsRUFBRSxtQkFBbUI7RUFDMUUsZ0RBQWdEO0FBQ2xEO0FBQ0E7RUFDRSxxREFBcUQsRUFBRSxtQkFBbUI7RUFDMUUsV0FBVztFQUNYLHFEQUFxRCxFQUFFLG1CQUFtQjtFQUMxRSxxQkFBcUI7RUFDckIscURBQXFELEVBQUUsbUJBQW1CO0VBQzFFLCtDQUErQztBQUNqRDtBQUNBO0VBQ0Usa0JBQWtCO0VBQ2xCLDZFQUE2RTtFQUM3RSxVQUFVO0FBQ1o7QUFDQTtFQUNFLG1CQUFtQjtFQUNuQiwwQ0FBMEM7RUFDMUMsVUFBVTtBQUNaIiwic291cmNlc0NvbnRlbnQiOlsiLyoqXG4gKiBTUERYLUZpbGVDb3B5cmlnaHRUZXh0OiAyMDE5IE5leHRjbG91ZCBHbWJIIGFuZCBOZXh0Y2xvdWQgY29udHJpYnV0b3JzXG4gKiBTUERYLUxpY2Vuc2UtSWRlbnRpZmllcjogQUdQTC0zLjAtb3ItbGF0ZXJcbiAqL1xuLyoqXG4gKiBTUERYLUZpbGVDb3B5cmlnaHRUZXh0OiAyMDIxIE5leHRjbG91ZCBHbWJIIGFuZCBOZXh0Y2xvdWQgY29udHJpYnV0b3JzXG4gKiBTUERYLUxpY2Vuc2UtSWRlbnRpZmllcjogQUdQTC0zLjAtb3ItbGF0ZXJcbiAqL1xuLypcbiogRW5zdXJlIHByb3BlciBhbGlnbm1lbnQgb2YgdGhlIHZ1ZSBtYXRlcmlhbCBpY29uc1xuKi9cbi5fbWF0ZXJpYWwtZGVzaWduLWljb25fd3BsdGNfMTIge1xuICBkaXNwbGF5OiBmbGV4O1xuICBhbGlnbi1zZWxmOiBjZW50ZXI7XG4gIGp1c3RpZnktc2VsZjogY2VudGVyO1xuICBhbGlnbi1pdGVtczogY2VudGVyO1xuICBqdXN0aWZ5LWNvbnRlbnQ6IGNlbnRlcjtcbn1cbi5fbmNQb3BvdmVyX3dwbHRjXzIwLnYtcG9wcGVyLS10aGVtZS1uYy1wb3BvdmVyLTksIC5fbmNQb3BvdmVyX3dwbHRjXzIwLnYtcG9wcGVyLS10aGVtZS1uYy1wb3BvdmVyLTkgKiB7XG4gIGJveC1zaXppbmc6IGJvcmRlci1ib3g7XG59XG4uX25jUG9wb3Zlcl93cGx0Y18yMC52LXBvcHBlci0tdGhlbWUtbmMtcG9wb3Zlci05IC5yZXNpemUtb2JzZXJ2ZXIge1xuICBwb3NpdGlvbjogYWJzb2x1dGU7XG4gIHRvcDogMDtcbiAgLyogc3R5bGVsaW50LWRpc2FibGUtbmV4dC1saW5lIGNzc3Rvb2xzL3VzZS1sb2dpY2FsICovIC8qIHVwc3RyZWFtIGxvZ2ljICovXG4gIGxlZnQ6IDA7XG4gIHotaW5kZXg6IC0xO1xuICB3aWR0aDogMTAwJTtcbiAgaGVpZ2h0OiAxMDAlO1xuICBib3JkZXI6IG5vbmU7XG4gIGJhY2tncm91bmQtY29sb3I6IHRyYW5zcGFyZW50O1xuICBwb2ludGVyLWV2ZW50czogbm9uZTtcbiAgZGlzcGxheTogYmxvY2s7XG4gIG92ZXJmbG93OiBoaWRkZW47XG4gIG9wYWNpdHk6IDA7XG59XG4uX25jUG9wb3Zlcl93cGx0Y18yMC52LXBvcHBlci0tdGhlbWUtbmMtcG9wb3Zlci05IC5yZXNpemUtb2JzZXJ2ZXIgb2JqZWN0IHtcbiAgZGlzcGxheTogYmxvY2s7XG4gIHBvc2l0aW9uOiBhYnNvbHV0ZTtcbiAgdG9wOiAwO1xuICAvKiBzdHlsZWxpbnQtZGlzYWJsZS1uZXh0LWxpbmUgY3NzdG9vbHMvdXNlLWxvZ2ljYWwgKi8gLyogdXBzdHJlYW0gbG9naWMgKi9cbiAgbGVmdDogMDtcbiAgaGVpZ2h0OiAxMDAlO1xuICB3aWR0aDogMTAwJTtcbiAgb3ZlcmZsb3c6IGhpZGRlbjtcbiAgcG9pbnRlci1ldmVudHM6IG5vbmU7XG4gIHotaW5kZXg6IC0xO1xufVxuLl9uY1BvcG92ZXJfd3BsdGNfMjAudi1wb3BwZXItLXRoZW1lLW5jLXBvcG92ZXItOS52LXBvcHBlcl9fcG9wcGVyIHtcbiAgei1pbmRleDogMTAwMDAwO1xuICB0b3A6IDA7XG4gIC8qIHN0eWxlbGludC1kaXNhYmxlLW5leHQtbGluZSBjc3N0b29scy91c2UtbG9naWNhbCAqLyAvKiB1cHN0cmVhbSBsb2dpYyAqL1xuICBsZWZ0OiAwO1xuICBkaXNwbGF5OiBibG9jayAhaW1wb3J0YW50O1xufVxuLl9uY1BvcG92ZXJfd3BsdGNfMjAudi1wb3BwZXItLXRoZW1lLW5jLXBvcG92ZXItOS52LXBvcHBlcl9fcG9wcGVyIC52LXBvcHBlcl9fd3JhcHBlciB7XG4gIC8qXG4gICAqIEluIHRoZW9yeSwgXCJmaWx0ZXI6IGRyb3Atc2hhZG93XCIgd291bGQgbG9vayBiZXR0ZXIgaGVyZSB3aXRoIGFycm93IHNoYWRvdy5cbiAgICogSW4gZmFjdCwgaW4gcmVzdWx0cyBpbiBhIGJsdXJyeSBwb3BvdmVyIGluIENocm9taXVtIG9uIHNjYWxpbmcuXG4gICAqIFRoZSBoeXBvdGhlc2lzIGlzIHRoYXQgXCJmaWx0ZXJcIiBjcmVhdGVzIGEgbmV3IGNvbXBvc2l0aW9uIGxheWVyLFxuICAgKiBhbmQgd2l0aCBHUFUgYWNjZWxlcmF0aW9uIHJlcXVpcmVzIHRoZSBwcmV2aW91cyBsYXllcnMgY29udGVudCB0byBiZSByYXN0ZXJpemVkLlxuICAgKiBJbiBjb21iaW5hdGlvbiB3aXRoIHRyYW5zbGF0ZTNkIGZyb20gZmxvYXRpbmctdnVlLCBpdCBtYWtlcyBDaHJvbWl1bSB0byBmaXJzdCByZW5kZXIgYW5kIHJhc3Rlcml6ZSB0aGUgcG9wb3ZlclxuICAgKiBhbmQgdGhlbiBhcHBseSBzY2FsaW5nLCB3aGljaCByZXN1bHRzIGluIGEgYmx1cnJ5IHBvcG92ZXIuXG4gICAqL1xuICBib3gtc2hhZG93OiAwIDFweCAxMHB4IHZhcigtLWNvbG9yLWJveC1zaGFkb3cpO1xuICBib3JkZXItcmFkaXVzOiB2YXIoLS1ib3JkZXItcmFkaXVzLWVsZW1lbnQpO1xufVxuLl9uY1BvcG92ZXJfd3BsdGNfMjAudi1wb3BwZXItLXRoZW1lLW5jLXBvcG92ZXItOS52LXBvcHBlcl9fcG9wcGVyIC52LXBvcHBlcl9faW5uZXIge1xuICBwYWRkaW5nOiAwO1xuICBjb2xvcjogdmFyKC0tY29sb3ItbWFpbi10ZXh0KTtcbiAgYm9yZGVyLXJhZGl1czogdmFyKC0tYm9yZGVyLXJhZGl1cy1lbGVtZW50KTtcbiAgb3ZlcmZsb3c6IGhpZGRlbjtcbiAgYmFja2dyb3VuZDogdmFyKC0tY29sb3ItbWFpbi1iYWNrZ3JvdW5kKTtcbn1cbi5fbmNQb3BvdmVyX3dwbHRjXzIwLnYtcG9wcGVyLS10aGVtZS1uYy1wb3BvdmVyLTkudi1wb3BwZXJfX3BvcHBlciAudi1wb3BwZXJfX2Fycm93LWNvbnRhaW5lciB7XG4gIHBvc2l0aW9uOiBhYnNvbHV0ZTtcbiAgei1pbmRleDogMTtcbiAgd2lkdGg6IDA7XG4gIGhlaWdodDogMDtcbiAgYm9yZGVyLXN0eWxlOiBzb2xpZDtcbiAgYm9yZGVyLWNvbG9yOiB0cmFuc3BhcmVudDtcbiAgYm9yZGVyLXdpZHRoOiAxMHB4O1xufVxuLl9uY1BvcG92ZXJfd3BsdGNfMjAudi1wb3BwZXItLXRoZW1lLW5jLXBvcG92ZXItOS52LXBvcHBlcl9fcG9wcGVyW2RhdGEtcG9wcGVyLXBsYWNlbWVudF49dG9wXSAudi1wb3BwZXJfX2Fycm93LWNvbnRhaW5lciB7XG4gIGJvdHRvbTogLTlweDtcbiAgLyogc3R5bGVsaW50LWRpc2FibGUtbmV4dC1saW5lIGNzc3Rvb2xzL3VzZS1sb2dpY2FsICovIC8qIHVwc3RyZWFtIGxvZ2ljICovXG4gIGJvcmRlci1ib3R0b20td2lkdGg6IDA7XG4gIC8qIHN0eWxlbGludC1kaXNhYmxlLW5leHQtbGluZSBjc3N0b29scy91c2UtbG9naWNhbCAqLyAvKiB1cHN0cmVhbSBsb2dpYyAqL1xuICBib3JkZXItdG9wLWNvbG9yOiB2YXIoLS1jb2xvci1tYWluLWJhY2tncm91bmQpO1xufVxuLl9uY1BvcG92ZXJfd3BsdGNfMjAudi1wb3BwZXItLXRoZW1lLW5jLXBvcG92ZXItOS52LXBvcHBlcl9fcG9wcGVyW2RhdGEtcG9wcGVyLXBsYWNlbWVudF49Ym90dG9tXSAudi1wb3BwZXJfX2Fycm93LWNvbnRhaW5lciB7XG4gIHRvcDogLTlweDtcbiAgLyogc3R5bGVsaW50LWRpc2FibGUtbmV4dC1saW5lIGNzc3Rvb2xzL3VzZS1sb2dpY2FsICovIC8qIHVwc3RyZWFtIGxvZ2ljICovXG4gIGJvcmRlci10b3Atd2lkdGg6IDA7XG4gIC8qIHN0eWxlbGludC1kaXNhYmxlLW5leHQtbGluZSBjc3N0b29scy91c2UtbG9naWNhbCAqLyAvKiB1cHN0cmVhbSBsb2dpYyAqL1xuICBib3JkZXItYm90dG9tLWNvbG9yOiB2YXIoLS1jb2xvci1tYWluLWJhY2tncm91bmQpO1xufVxuLl9uY1BvcG92ZXJfd3BsdGNfMjAudi1wb3BwZXItLXRoZW1lLW5jLXBvcG92ZXItOS52LXBvcHBlcl9fcG9wcGVyW2RhdGEtcG9wcGVyLXBsYWNlbWVudF49cmlnaHRdIC52LXBvcHBlcl9fYXJyb3ctY29udGFpbmVyIHtcbiAgLyogc3R5bGVsaW50LWRpc2FibGUtbmV4dC1saW5lIGNzc3Rvb2xzL3VzZS1sb2dpY2FsICovIC8qIHVwc3RyZWFtIGxvZ2ljICovXG4gIGxlZnQ6IC05cHg7XG4gIC8qIHN0eWxlbGludC1kaXNhYmxlLW5leHQtbGluZSBjc3N0b29scy91c2UtbG9naWNhbCAqLyAvKiB1cHN0cmVhbSBsb2dpYyAqL1xuICBib3JkZXItbGVmdC13aWR0aDogMDtcbiAgLyogc3R5bGVsaW50LWRpc2FibGUtbmV4dC1saW5lIGNzc3Rvb2xzL3VzZS1sb2dpY2FsICovIC8qIHVwc3RyZWFtIGxvZ2ljICovXG4gIGJvcmRlci1yaWdodC1jb2xvcjogdmFyKC0tY29sb3ItbWFpbi1iYWNrZ3JvdW5kKTtcbn1cbi5fbmNQb3BvdmVyX3dwbHRjXzIwLnYtcG9wcGVyLS10aGVtZS1uYy1wb3BvdmVyLTkudi1wb3BwZXJfX3BvcHBlcltkYXRhLXBvcHBlci1wbGFjZW1lbnRePWxlZnRdIC52LXBvcHBlcl9fYXJyb3ctY29udGFpbmVyIHtcbiAgLyogc3R5bGVsaW50LWRpc2FibGUtbmV4dC1saW5lIGNzc3Rvb2xzL3VzZS1sb2dpY2FsICovIC8qIHVwc3RyZWFtIGxvZ2ljICovXG4gIHJpZ2h0OiAtOXB4O1xuICAvKiBzdHlsZWxpbnQtZGlzYWJsZS1uZXh0LWxpbmUgY3NzdG9vbHMvdXNlLWxvZ2ljYWwgKi8gLyogdXBzdHJlYW0gbG9naWMgKi9cbiAgYm9yZGVyLXJpZ2h0LXdpZHRoOiAwO1xuICAvKiBzdHlsZWxpbnQtZGlzYWJsZS1uZXh0LWxpbmUgY3NzdG9vbHMvdXNlLWxvZ2ljYWwgKi8gLyogdXBzdHJlYW0gbG9naWMgKi9cbiAgYm9yZGVyLWxlZnQtY29sb3I6IHZhcigtLWNvbG9yLW1haW4tYmFja2dyb3VuZCk7XG59XG4uX25jUG9wb3Zlcl93cGx0Y18yMC52LXBvcHBlci0tdGhlbWUtbmMtcG9wb3Zlci05LnYtcG9wcGVyX19wb3BwZXJbYXJpYS1oaWRkZW49dHJ1ZV0ge1xuICB2aXNpYmlsaXR5OiBoaWRkZW47XG4gIHRyYW5zaXRpb246IG9wYWNpdHkgdmFyKC0tYW5pbWF0aW9uLXF1aWNrKSwgdmlzaWJpbGl0eSB2YXIoLS1hbmltYXRpb24tcXVpY2spO1xuICBvcGFjaXR5OiAwO1xufVxuLl9uY1BvcG92ZXJfd3BsdGNfMjAudi1wb3BwZXItLXRoZW1lLW5jLXBvcG92ZXItOS52LXBvcHBlcl9fcG9wcGVyW2FyaWEtaGlkZGVuPWZhbHNlXSB7XG4gIHZpc2liaWxpdHk6IHZpc2libGU7XG4gIHRyYW5zaXRpb246IG9wYWNpdHkgdmFyKC0tYW5pbWF0aW9uLXF1aWNrKTtcbiAgb3BhY2l0eTogMTtcbn0iXSwic291cmNlUm9vdCI6IiJ9 */</style><style>/**
* SPDX-FileCopyrightText: 2019 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/**
* SPDX-FileCopyrightText: 2021 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/*
* Ensure proper alignment of the vue material icons
*/
.material-design-icon[data-v-7e4656f9] {
display: flex;
align-self: center;
justify-self: center;
align-items: center;
justify-content: center;
}
.notecard[data-v-7e4656f9] {
--note-card-icon-size: 20px;
--note-card-padding: calc(2 * var(--default-grid-baseline));
color: var(--color-main-text) !important;
background-color: var(--note-background) !important;
border-inline-start: var(--default-grid-baseline) solid var(--note-theme);
border-radius: var(--border-radius-small);
margin: 1rem 0;
padding: var(--note-card-padding);
display: flex;
flex-direction: row;
gap: var(--note-card-padding);
}
.notecard__heading[data-v-7e4656f9] {
font-size: var(--note-card-icon-size);
font-weight: 600;
}
.notecard__icon[data-v-7e4656f9] {
color: var(--note-theme);
}
.notecard__icon--heading[data-v-7e4656f9] {
font-size: var(--note-card-icon-size);
margin-block: calc((1lh - 1em) / 2) auto;
}
.notecard--success[data-v-7e4656f9] {
--note-background: var(--color-success);
--note-theme: var(--color-success-text);
}
.notecard--info[data-v-7e4656f9] {
--note-background: var(--color-info);
--note-theme: var(--color-info-text);
}
.notecard--error[data-v-7e4656f9] {
--note-background: var(--color-error);
--note-theme: var(--color-error-text);
}
.notecard--warning[data-v-7e4656f9] {
--note-background: var(--color-warning);
--note-theme: var(--color-warning-text);
}
.notecard--legacy[data-v-7e4656f9] {
background-color: color-mix(in srgb, var(--note-background), var(--color-main-background) 80%) !important;
color: var(--color-main-text) !important;
}
/*# sourceMappingURL=data:application/json;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIndlYnBhY2s6Ly8uL25vZGVfbW9kdWxlcy9AbmV4dGNsb3VkL2RpYWxvZ3Mvbm9kZV9tb2R1bGVzL0BuZXh0Y2xvdWQvdnVlL2Rpc3QvYXNzZXRzL05jTm90ZUNhcmQtRFpTdVlYNC0uY3NzIl0sIm5hbWVzIjpbXSwibWFwcGluZ3MiOiJBQUFBOzs7RUFHRTtBQUNGOzs7RUFHRTtBQUNGOztDQUVDO0FBQ0Q7RUFDRSxhQUFhO0VBQ2Isa0JBQWtCO0VBQ2xCLG9CQUFvQjtFQUNwQixtQkFBbUI7RUFDbkIsdUJBQXVCO0FBQ3pCO0FBQ0E7RUFDRSwyQkFBMkI7RUFDM0IsMkRBQTJEO0VBQzNELHdDQUF3QztFQUN4QyxtREFBbUQ7RUFDbkQseUVBQXlFO0VBQ3pFLHlDQUF5QztFQUN6QyxjQUFjO0VBQ2QsaUNBQWlDO0VBQ2pDLGFBQWE7RUFDYixtQkFBbUI7RUFDbkIsNkJBQTZCO0FBQy9CO0FBQ0E7RUFDRSxxQ0FBcUM7RUFDckMsZ0JBQWdCO0FBQ2xCO0FBQ0E7RUFDRSx3QkFBd0I7QUFDMUI7QUFDQTtFQUNFLHFDQUFxQztFQUNyQyx3Q0FBd0M7QUFDMUM7QUFDQTtFQUNFLHVDQUF1QztFQUN2Qyx1Q0FBdUM7QUFDekM7QUFDQTtFQUNFLG9DQUFvQztFQUNwQyxvQ0FBb0M7QUFDdEM7QUFDQTtFQUNFLHFDQUFxQztFQUNyQyxxQ0FBcUM7QUFDdkM7QUFDQTtFQUNFLHVDQUF1QztFQUN2Qyx1Q0FBdUM7QUFDekM7QUFDQTtFQUNFLHlHQUF5RztFQUN6Ryx3Q0FBd0M7QUFDMUMiLCJzb3VyY2VzQ29udGVudCI6WyIvKipcbiAqIFNQRFgtRmlsZUNvcHlyaWdodFRleHQ6IDIwMTkgTmV4dGNsb3VkIEdtYkggYW5kIE5leHRjbG91ZCBjb250cmlidXRvcnNcbiAqIFNQRFgtTGljZW5zZS1JZGVudGlmaWVyOiBBR1BMLTMuMC1vci1sYXRlclxuICovXG4vKipcbiAqIFNQRFgtRmlsZUNvcHlyaWdodFRleHQ6IDIwMjEgTmV4dGNsb3VkIEdtYkggYW5kIE5leHRjbG91ZCBjb250cmlidXRvcnNcbiAqIFNQRFgtTGljZW5zZS1JZGVudGlmaWVyOiBBR1BMLTMuMC1vci1sYXRlclxuICovXG4vKlxuKiBFbnN1cmUgcHJvcGVyIGFsaWdubWVudCBvZiB0aGUgdnVlIG1hdGVyaWFsIGljb25zXG4qL1xuLm1hdGVyaWFsLWRlc2lnbi1pY29uW2RhdGEtdi03ZTQ2NTZmOV0ge1xuICBkaXNwbGF5OiBmbGV4O1xuICBhbGlnbi1zZWxmOiBjZW50ZXI7XG4gIGp1c3RpZnktc2VsZjogY2VudGVyO1xuICBhbGlnbi1pdGVtczogY2VudGVyO1xuICBqdXN0aWZ5LWNvbnRlbnQ6IGNlbnRlcjtcbn1cbi5ub3RlY2FyZFtkYXRhLXYtN2U0NjU2ZjldIHtcbiAgLS1ub3RlLWNhcmQtaWNvbi1zaXplOiAyMHB4O1xuICAtLW5vdGUtY2FyZC1wYWRkaW5nOiBjYWxjKDIgKiB2YXIoLS1kZWZhdWx0LWdyaWQtYmFzZWxpbmUpKTtcbiAgY29sb3I6IHZhcigtLWNvbG9yLW1haW4tdGV4dCkgIWltcG9ydGFudDtcbiAgYmFja2dyb3VuZC1jb2xvcjogdmFyKC0tbm90ZS1iYWNrZ3JvdW5kKSAhaW1wb3J0YW50O1xuICBib3JkZXItaW5saW5lLXN0YXJ0OiB2YXIoLS1kZWZhdWx0LWdyaWQtYmFzZWxpbmUpIHNvbGlkIHZhcigtLW5vdGUtdGhlbWUpO1xuICBib3JkZXItcmFkaXVzOiB2YXIoLS1ib3JkZXItcmFkaXVzLXNtYWxsKTtcbiAgbWFyZ2luOiAxcmVtIDA7XG4gIHBhZGRpbmc6IHZhcigtLW5vdGUtY2FyZC1wYWRkaW5nKTtcbiAgZGlzcGxheTogZmxleDtcbiAgZmxleC1kaXJlY3Rpb246IHJvdztcbiAgZ2FwOiB2YXIoLS1ub3RlLWNhcmQtcGFkZGluZyk7XG59XG4ubm90ZWNhcmRfX2hlYWRpbmdbZGF0YS12LTdlNDY1NmY5XSB7XG4gIGZvbnQtc2l6ZTogdmFyKC0tbm90ZS1jYXJkLWljb24tc2l6ZSk7XG4gIGZvbnQtd2VpZ2h0OiA2MDA7XG59XG4ubm90ZWNhcmRfX2ljb25bZGF0YS12LTdlNDY1NmY5XSB7XG4gIGNvbG9yOiB2YXIoLS1ub3RlLXRoZW1lKTtcbn1cbi5ub3RlY2FyZF9faWNvbi0taGVhZGluZ1tkYXRhLXYtN2U0NjU2ZjldIHtcbiAgZm9udC1zaXplOiB2YXIoLS1ub3RlLWNhcmQtaWNvbi1zaXplKTtcbiAgbWFyZ2luLWJsb2NrOiBjYWxjKCgxbGggLSAxZW0pIC8gMikgYXV0bztcbn1cbi5ub3RlY2FyZC0tc3VjY2Vzc1tkYXRhLXYtN2U0NjU2ZjldIHtcbiAgLS1ub3RlLWJhY2tncm91bmQ6IHZhcigtLWNvbG9yLXN1Y2Nlc3MpO1xuICAtLW5vdGUtdGhlbWU6IHZhcigtLWNvbG9yLXN1Y2Nlc3MtdGV4dCk7XG59XG4ubm90ZWNhcmQtLWluZm9bZGF0YS12LTdlNDY1NmY5XSB7XG4gIC0tbm90ZS1iYWNrZ3JvdW5kOiB2YXIoLS1jb2xvci1pbmZvKTtcbiAgLS1ub3RlLXRoZW1lOiB2YXIoLS1jb2xvci1pbmZvLXRleHQpO1xufVxuLm5vdGVjYXJkLS1lcnJvcltkYXRhLXYtN2U0NjU2ZjldIHtcbiAgLS1ub3RlLWJhY2tncm91bmQ6IHZhcigtLWNvbG9yLWVycm9yKTtcbiAgLS1ub3RlLXRoZW1lOiB2YXIoLS1jb2xvci1lcnJvci10ZXh0KTtcbn1cbi5ub3RlY2FyZC0td2FybmluZ1tkYXRhLXYtN2U0NjU2ZjldIHtcbiAgLS1ub3RlLWJhY2tncm91bmQ6IHZhcigtLWNvbG9yLXdhcm5pbmcpO1xuICAtLW5vdGUtdGhlbWU6IHZhcigtLWNvbG9yLXdhcm5pbmctdGV4dCk7XG59XG4ubm90ZWNhcmQtLWxlZ2FjeVtkYXRhLXYtN2U0NjU2ZjldIHtcbiAgYmFja2dyb3VuZC1jb2xvcjogY29sb3ItbWl4KGluIHNyZ2IsIHZhcigtLW5vdGUtYmFja2dyb3VuZCksIHZhcigtLWNvbG9yLW1haW4tYmFja2dyb3VuZCkgODAlKSAhaW1wb3J0YW50O1xuICBjb2xvcjogdmFyKC0tY29sb3ItbWFpbi10ZXh0KSAhaW1wb3J0YW50O1xufSJdLCJzb3VyY2VSb290IjoiIn0= */</style><style>/**
* SPDX-FileCopyrightText: 2019 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/**
* SPDX-FileCopyrightText: 2021 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/*
* Ensure proper alignment of the vue material icons
*/
.material-design-icon {
display: flex;
align-self: center;
justify-self: center;
align-items: center;
justify-content: center;
}

/** When having the small dialog style we override the modal styling so dialogs look more dialog like */
@media only screen and (max-width: 512px) {
.dialog__modal .modal-wrapper--small .modal-container {
width: fit-content;
height: unset;
max-height: 90%;
position: relative;
top: unset;
border-radius: var(--border-radius-large);
}
}/**
* SPDX-FileCopyrightText: 2019 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/**
* SPDX-FileCopyrightText: 2021 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/*
* Ensure proper alignment of the vue material icons
*/
.material-design-icon[data-v-66c29e13] {
display: flex;
align-self: center;
justify-self: center;
align-items: center;
justify-content: center;
}
.dialog[data-v-66c29e13] {
height: 100%;
width: 100%;
display: flex;
flex-direction: column;
justify-content: space-between;
overflow: hidden;
}
.dialog__modal[data-v-66c29e13] .modal-wrapper .modal-container {
display: flex !important;
padding-block: 4px 0;
padding-inline: 12px 0;
}
.dialog__modal[data-v-66c29e13] .modal-wrapper .modal-container__content {
display: flex;
flex-direction: column;
overflow: hidden;
}
.dialog__wrapper[data-v-66c29e13] {
display: flex;
flex-direction: row;
flex: 1;
min-height: 0;
overflow: hidden;
}
.dialog__wrapper--collapsed[data-v-66c29e13] {
flex-direction: column;
}
.dialog__navigation[data-v-66c29e13] {
display: flex;
flex-shrink: 0;
}
.dialog__wrapper:not(.dialog__wrapper--collapsed) .dialog__navigation[data-v-66c29e13] {
flex-direction: column;
overflow: hidden auto;
height: 100%;
min-width: 200px;
margin-inline-end: 20px;
}
.dialog__wrapper.dialog__wrapper--collapsed .dialog__navigation[data-v-66c29e13] {
flex-direction: row;
justify-content: space-between;
overflow: auto hidden;
width: 100%;
min-width: 100%;
}
.dialog__name[data-v-66c29e13] {
font-size: 21px;
text-align: center;
height: fit-content;
min-height: var(--default-clickable-area);
line-height: var(--default-clickable-area);
overflow-wrap: break-word;
margin-block: 0 12px;
}
.dialog__content[data-v-66c29e13] {
flex: 1;
min-height: 0;
overflow: auto;
padding-inline-end: 12px;
}
.dialog__text[data-v-66c29e13] {
padding-block-end: 6px;
}
.dialog__actions[data-v-66c29e13] {
box-sizing: border-box;
display: flex;
gap: 6px;
align-content: center;
justify-content: end;
width: 100%;
max-width: 100%;
padding-inline: 0 12px;
margin-inline: 0;
margin-block: 0;
}
.dialog__actions[data-v-66c29e13]:not(:empty) {
margin-block: 6px 12px;
}
@media only screen and (max-width: 512px) {
.dialog__name[data-v-66c29e13] {
text-align: start;
margin-inline-end: var(--default-clickable-area);
}
}
/*# sourceMappingURL=data:application/json;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIndlYnBhY2s6Ly8uL25vZGVfbW9kdWxlcy9AbmV4dGNsb3VkL3Z1ZS9kaXN0L2Fzc2V0cy9OY0RpYWxvZy1DT3VGYjQ3ay5jc3MiXSwibmFtZXMiOltdLCJtYXBwaW5ncyI6IkFBQUE7OztFQUdFO0FBQ0Y7OztFQUdFO0FBQ0Y7O0NBRUM7QUFDRDtFQUNFLGFBQWE7RUFDYixrQkFBa0I7RUFDbEIsb0JBQW9CO0VBQ3BCLG1CQUFtQjtFQUNuQix1QkFBdUI7QUFDekI7O0FBRUEsdUdBQXVHO0FBQ3ZHO0FBQ0E7SUFDSSxrQkFBa0I7SUFDbEIsYUFBYTtJQUNiLGVBQWU7SUFDZixrQkFBa0I7SUFDbEIsVUFBVTtJQUNWLHlDQUF5QztBQUM3QztBQUNBLENBQUM7OztFQUdDO0FBQ0Y7OztFQUdFO0FBQ0Y7O0NBRUM7QUFDRDtFQUNFLGFBQWE7RUFDYixrQkFBa0I7RUFDbEIsb0JBQW9CO0VBQ3BCLG1CQUFtQjtFQUNuQix1QkFBdUI7QUFDekI7QUFDQTtFQUNFLFlBQVk7RUFDWixXQUFXO0VBQ1gsYUFBYTtFQUNiLHNCQUFzQjtFQUN0Qiw4QkFBOEI7RUFDOUIsZ0JBQWdCO0FBQ2xCO0FBQ0E7RUFDRSx3QkFBd0I7RUFDeEIsb0JBQW9CO0VBQ3BCLHNCQUFzQjtBQUN4QjtBQUNBO0VBQ0UsYUFBYTtFQUNiLHNCQUFzQjtFQUN0QixnQkFBZ0I7QUFDbEI7QUFDQTtFQUNFLGFBQWE7RUFDYixtQkFBbUI7RUFDbkIsT0FBTztFQUNQLGFBQWE7RUFDYixnQkFBZ0I7QUFDbEI7QUFDQTtFQUNFLHNCQUFzQjtBQUN4QjtBQUNBO0VBQ0UsYUFBYTtFQUNiLGNBQWM7QUFDaEI7QUFDQTtFQUNFLHNCQUFzQjtFQUN0QixxQkFBcUI7RUFDckIsWUFBWTtFQUNaLGdCQUFnQjtFQUNoQix1QkFBdUI7QUFDekI7QUFDQTtFQUNFLG1CQUFtQjtFQUNuQiw4QkFBOEI7RUFDOUIscUJBQXFCO0VBQ3JCLFdBQVc7RUFDWCxlQUFlO0FBQ2pCO0FBQ0E7RUFDRSxlQUFlO0VBQ2Ysa0JBQWtCO0VBQ2xCLG1CQUFtQjtFQUNuQix5Q0FBeUM7RUFDekMsMENBQTBDO0VBQzFDLHlCQUF5QjtFQUN6QixvQkFBb0I7QUFDdEI7QUFDQTtFQUNFLE9BQU87RUFDUCxhQUFhO0VBQ2IsY0FBYztFQUNkLHdCQUF3QjtBQUMxQjtBQUNBO0VBQ0Usc0JBQXNCO0FBQ3hCO0FBQ0E7RUFDRSxzQkFBc0I7RUFDdEIsYUFBYTtFQUNiLFFBQVE7RUFDUixxQkFBcUI7RUFDckIsb0JBQW9CO0VBQ3BCLFdBQVc7RUFDWCxlQUFlO0VBQ2Ysc0JBQXNCO0VBQ3RCLGdCQUFnQjtFQUNoQixlQUFlO0FBQ2pCO0FBQ0E7RUFDRSxzQkFBc0I7QUFDeEI7QUFDQTtBQUNBO0lBQ0ksaUJBQWlCO0lBQ2pCLGdEQUFnRDtBQUNwRDtBQUNBIiwic291cmNlc0NvbnRlbnQiOlsiLyoqXG4gKiBTUERYLUZpbGVDb3B5cmlnaHRUZXh0OiAyMDE5IE5leHRjbG91ZCBHbWJIIGFuZCBOZXh0Y2xvdWQgY29udHJpYnV0b3JzXG4gKiBTUERYLUxpY2Vuc2UtSWRlbnRpZmllcjogQUdQTC0zLjAtb3ItbGF0ZXJcbiAqL1xuLyoqXG4gKiBTUERYLUZpbGVDb3B5cmlnaHRUZXh0OiAyMDIxIE5leHRjbG91ZCBHbWJIIGFuZCBOZXh0Y2xvdWQgY29udHJpYnV0b3JzXG4gKiBTUERYLUxpY2Vuc2UtSWRlbnRpZmllcjogQUdQTC0zLjAtb3ItbGF0ZXJcbiAqL1xuLypcbiogRW5zdXJlIHByb3BlciBhbGlnbm1lbnQgb2YgdGhlIHZ1ZSBtYXRlcmlhbCBpY29uc1xuKi9cbi5tYXRlcmlhbC1kZXNpZ24taWNvbiB7XG4gIGRpc3BsYXk6IGZsZXg7XG4gIGFsaWduLXNlbGY6IGNlbnRlcjtcbiAganVzdGlmeS1zZWxmOiBjZW50ZXI7XG4gIGFsaWduLWl0ZW1zOiBjZW50ZXI7XG4gIGp1c3RpZnktY29udGVudDogY2VudGVyO1xufVxuXG4vKiogV2hlbiBoYXZpbmcgdGhlIHNtYWxsIGRpYWxvZyBzdHlsZSB3ZSBvdmVycmlkZSB0aGUgbW9kYWwgc3R5bGluZyBzbyBkaWFsb2dzIGxvb2sgbW9yZSBkaWFsb2cgbGlrZSAqL1xuQG1lZGlhIG9ubHkgc2NyZWVuIGFuZCAobWF4LXdpZHRoOiA1MTJweCkge1xuLmRpYWxvZ19fbW9kYWwgLm1vZGFsLXdyYXBwZXItLXNtYWxsIC5tb2RhbC1jb250YWluZXIge1xuICAgIHdpZHRoOiBmaXQtY29udGVudDtcbiAgICBoZWlnaHQ6IHVuc2V0O1xuICAgIG1heC1oZWlnaHQ6IDkwJTtcbiAgICBwb3NpdGlvbjogcmVsYXRpdmU7XG4gICAgdG9wOiB1bnNldDtcbiAgICBib3JkZXItcmFkaXVzOiB2YXIoLS1ib3JkZXItcmFkaXVzLWxhcmdlKTtcbn1cbn0vKipcbiAqIFNQRFgtRmlsZUNvcHlyaWdodFRleHQ6IDIwMTkgTmV4dGNsb3VkIEdtYkggYW5kIE5leHRjbG91ZCBjb250cmlidXRvcnNcbiAqIFNQRFgtTGljZW5zZS1JZGVudGlmaWVyOiBBR1BMLTMuMC1vci1sYXRlclxuICovXG4vKipcbiAqIFNQRFgtRmlsZUNvcHlyaWdodFRleHQ6IDIwMjEgTmV4dGNsb3VkIEdtYkggYW5kIE5leHRjbG91ZCBjb250cmlidXRvcnNcbiAqIFNQRFgtTGljZW5zZS1JZGVudGlmaWVyOiBBR1BMLTMuMC1vci1sYXRlclxuICovXG4vKlxuKiBFbnN1cmUgcHJvcGVyIGFsaWdubWVudCBvZiB0aGUgdnVlIG1hdGVyaWFsIGljb25zXG4qL1xuLm1hdGVyaWFsLWRlc2lnbi1pY29uW2RhdGEtdi02NmMyOWUxM10ge1xuICBkaXNwbGF5OiBmbGV4O1xuICBhbGlnbi1zZWxmOiBjZW50ZXI7XG4gIGp1c3RpZnktc2VsZjogY2VudGVyO1xuICBhbGlnbi1pdGVtczogY2VudGVyO1xuICBqdXN0aWZ5LWNvbnRlbnQ6IGNlbnRlcjtcbn1cbi5kaWFsb2dbZGF0YS12LTY2YzI5ZTEzXSB7XG4gIGhlaWdodDogMTAwJTtcbiAgd2lkdGg6IDEwMCU7XG4gIGRpc3BsYXk6IGZsZXg7XG4gIGZsZXgtZGlyZWN0aW9uOiBjb2x1bW47XG4gIGp1c3RpZnktY29udGVudDogc3BhY2UtYmV0d2VlbjtcbiAgb3ZlcmZsb3c6IGhpZGRlbjtcbn1cbi5kaWFsb2dfX21vZGFsW2RhdGEtdi02NmMyOWUxM10gLm1vZGFsLXdyYXBwZXIgLm1vZGFsLWNvbnRhaW5lciB7XG4gIGRpc3BsYXk6IGZsZXggIWltcG9ydGFudDtcbiAgcGFkZGluZy1ibG9jazogNHB4IDA7XG4gIHBhZGRpbmctaW5saW5lOiAxMnB4IDA7XG59XG4uZGlhbG9nX19tb2RhbFtkYXRhLXYtNjZjMjllMTNdIC5tb2RhbC13cmFwcGVyIC5tb2RhbC1jb250YWluZXJfX2NvbnRlbnQge1xuICBkaXNwbGF5OiBmbGV4O1xuICBmbGV4LWRpcmVjdGlvbjogY29sdW1uO1xuICBvdmVyZmxvdzogaGlkZGVuO1xufVxuLmRpYWxvZ19fd3JhcHBlcltkYXRhLXYtNjZjMjllMTNdIHtcbiAgZGlzcGxheTogZmxleDtcbiAgZmxleC1kaXJlY3Rpb246IHJvdztcbiAgZmxleDogMTtcbiAgbWluLWhlaWdodDogMDtcbiAgb3ZlcmZsb3c6IGhpZGRlbjtcbn1cbi5kaWFsb2dfX3dyYXBwZXItLWNvbGxhcHNlZFtkYXRhLXYtNjZjMjllMTNdIHtcbiAgZmxleC1kaXJlY3Rpb246IGNvbHVtbjtcbn1cbi5kaWFsb2dfX25hdmlnYXRpb25bZGF0YS12LTY2YzI5ZTEzXSB7XG4gIGRpc3BsYXk6IGZsZXg7XG4gIGZsZXgtc2hyaW5rOiAwO1xufVxuLmRpYWxvZ19fd3JhcHBlcjpub3QoLmRpYWxvZ19fd3JhcHBlci0tY29sbGFwc2VkKSAuZGlhbG9nX19uYXZpZ2F0aW9uW2RhdGEtdi02NmMyOWUxM10ge1xuICBmbGV4LWRpcmVjdGlvbjogY29sdW1uO1xuICBvdmVyZmxvdzogaGlkZGVuIGF1dG87XG4gIGhlaWdodDogMTAwJTtcbiAgbWluLXdpZHRoOiAyMDBweDtcbiAgbWFyZ2luLWlubGluZS1lbmQ6IDIwcHg7XG59XG4uZGlhbG9nX193cmFwcGVyLmRpYWxvZ19fd3JhcHBlci0tY29sbGFwc2VkIC5kaWFsb2dfX25hdmlnYXRpb25bZGF0YS12LTY2YzI5ZTEzXSB7XG4gIGZsZXgtZGlyZWN0aW9uOiByb3c7XG4gIGp1c3RpZnktY29udGVudDogc3BhY2UtYmV0d2VlbjtcbiAgb3ZlcmZsb3c6IGF1dG8gaGlkZGVuO1xuICB3aWR0aDogMTAwJTtcbiAgbWluLXdpZHRoOiAxMDAlO1xufVxuLmRpYWxvZ19fbmFtZVtkYXRhLXYtNjZjMjllMTNdIHtcbiAgZm9udC1zaXplOiAyMXB4O1xuICB0ZXh0LWFsaWduOiBjZW50ZXI7XG4gIGhlaWdodDogZml0LWNvbnRlbnQ7XG4gIG1pbi1oZWlnaHQ6IHZhcigtLWRlZmF1bHQtY2xpY2thYmxlLWFyZWEpO1xuICBsaW5lLWhlaWdodDogdmFyKC0tZGVmYXVsdC1jbGlja2FibGUtYXJlYSk7XG4gIG92ZXJmbG93LXdyYXA6IGJyZWFrLXdvcmQ7XG4gIG1hcmdpbi1ibG9jazogMCAxMnB4O1xufVxuLmRpYWxvZ19fY29udGVudFtkYXRhLXYtNjZjMjllMTNdIHtcbiAgZmxleDogMTtcbiAgbWluLWhlaWdodDogMDtcbiAgb3ZlcmZsb3c6IGF1dG87XG4gIHBhZGRpbmctaW5saW5lLWVuZDogMTJweDtcbn1cbi5kaWFsb2dfX3RleHRbZGF0YS12LTY2YzI5ZTEzXSB7XG4gIHBhZGRpbmctYmxvY2stZW5kOiA2cHg7XG59XG4uZGlhbG9nX19hY3Rpb25zW2RhdGEtdi02NmMyOWUxM10ge1xuICBib3gtc2l6aW5nOiBib3JkZXItYm94O1xuICBkaXNwbGF5OiBmbGV4O1xuICBnYXA6IDZweDtcbiAgYWxpZ24tY29udGVudDogY2VudGVyO1xuICBqdXN0aWZ5LWNvbnRlbnQ6IGVuZDtcbiAgd2lkdGg6IDEwMCU7XG4gIG1heC13aWR0aDogMTAwJTtcbiAgcGFkZGluZy1pbmxpbmU6IDAgMTJweDtcbiAgbWFyZ2luLWlubGluZTogMDtcbiAgbWFyZ2luLWJsb2NrOiAwO1xufVxuLmRpYWxvZ19fYWN0aW9uc1tkYXRhLXYtNjZjMjllMTNdOm5vdCg6ZW1wdHkpIHtcbiAgbWFyZ2luLWJsb2NrOiA2cHggMTJweDtcbn1cbkBtZWRpYSBvbmx5IHNjcmVlbiBhbmQgKG1heC13aWR0aDogNTEycHgpIHtcbi5kaWFsb2dfX25hbWVbZGF0YS12LTY2YzI5ZTEzXSB7XG4gICAgdGV4dC1hbGlnbjogc3RhcnQ7XG4gICAgbWFyZ2luLWlubGluZS1lbmQ6IHZhcigtLWRlZmF1bHQtY2xpY2thYmxlLWFyZWEpO1xufVxufSJdLCJzb3VyY2VSb290IjoiIn0= */</style><style>/**
* SPDX-FileCopyrightText: 2019 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/**
* SPDX-FileCopyrightText: 2021 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/*
* Ensure proper alignment of the vue material icons
*/
.material-design-icon[data-v-8a49b234] {
display: flex;
align-self: center;
justify-self: center;
align-items: center;
justify-content: center;
}
.button-vue[data-v-8a49b234] {
--button-size: var(--default-clickable-area);
--button-inner-size: calc(var(--button-size) - 4px);
--button-radius: var(--border-radius-element, calc(var(--button-size) / 2));
--button-padding-default: clamp(var(--default-grid-baseline), var(--button-radius), calc(var(--default-grid-baseline) * 4));
--button-padding: var(--default-grid-baseline) var(--button-padding-default);
color: var(--color-primary-element-light-text);
background-color: var(--color-primary-element-light);
border: 1px solid var(--color-primary-element-light-hover);
border-bottom-width: 2px;
border-radius: var(--button-radius);
box-sizing: border-box;
position: relative;
width: fit-content;
overflow: hidden;
padding-block: 1px 0;
padding-inline: var(--button-padding);
min-height: var(--button-size);
min-width: var(--button-size);
display: flex;
align-items: center;
justify-content: center;
transition-property: color, border-color, background-color;
transition-duration: 0.1s;
transition-timing-function: linear;
cursor: pointer;
font-size: var(--default-font-size);
font-weight: bold;
}
.button-vue--size-small[data-v-8a49b234] {
--button-size: var(--clickable-area-small, 24px);
--button-radius: var(--border-radius);
}
.button-vue--size-large[data-v-8a49b234] {
--button-size: var(--clickable-area-large, 48px);
}
.button-vue[data-v-8a49b234], .button-vue[data-v-8a49b234] * {
cursor: pointer;
}
.button-vue[data-v-8a49b234]:focus {
outline: none;
}
.button-vue[data-v-8a49b234]:disabled {
cursor: default;
opacity: 0.5;
filter: saturate(0.7);
}
.button-vue[data-v-8a49b234]:disabled * {
cursor: default;
}
.button-vue[data-v-8a49b234]:hover:not(:disabled) {
background-color: var(--color-primary-element-light-hover);
}
.button-vue[data-v-8a49b234]:active {
background-color: var(--color-primary-element-light);
}
.button-vue__wrapper[data-v-8a49b234] {
display: inline-flex;
align-items: center;
justify-content: center;
width: 100%;
}
.button-vue--end .button-vue__wrapper[data-v-8a49b234] {
justify-content: end;
}
.button-vue--start .button-vue__wrapper[data-v-8a49b234] {
justify-content: start;
}
.button-vue--reverse .button-vue__wrapper[data-v-8a49b234] {
flex-direction: row-reverse;
}
.button-vue--reverse.button-vue--icon-and-text[data-v-8a49b234] {
--button-padding: var(--button-padding-default) var(--default-grid-baseline);
}
.button-vue__icon[data-v-8a49b234] {
--default-clickable-area: var(--button-inner-size);
height: var(--button-inner-size);
width: var(--button-inner-size);
min-height: var(--button-inner-size);
min-width: var(--button-inner-size);
display: flex;
justify-content: center;
align-items: center;
}
.button-vue--size-small .button-vue__icon[data-v-8a49b234] > * {
max-height: 16px;
max-width: 16px;
}
.button-vue--size-small .button-vue__icon[data-v-8a49b234] svg {
height: 16px;
width: 16px;
}
.button-vue__text[data-v-8a49b234] {
font-weight: bold;
margin-bottom: 1px;
padding: 2px 0;
white-space: nowrap;
text-overflow: ellipsis;
overflow: hidden;
}
.button-vue--icon-only[data-v-8a49b234] {
--button-padding: clamp(var(--default-grid-baseline), var(--button-radius), calc(var(--default-grid-baseline) * 4));
line-height: 1;
width: var(--button-size) !important;
}
.button-vue--text-only[data-v-8a49b234] {
--button-padding: var(--button-padding-default);
}
.button-vue--text-only .button-vue__text[data-v-8a49b234] {
margin-inline: 4px;
}
.button-vue--wide[data-v-8a49b234] {
width: 100%;
}
.button-vue[data-v-8a49b234]:focus-visible {
outline: 2px solid var(--color-main-text) !important;
box-shadow: 0 0 0 4px var(--color-main-background) !important;
}
.button-vue:focus-visible.button-vue--vue-tertiary-on-primary[data-v-8a49b234] {
outline: 2px solid var(--color-primary-element-text);
border-radius: var(--border-radius-element, var(--border-radius));
background-color: transparent;
}
.button-vue--vue-primary[data-v-8a49b234] {
background-color: var(--color-primary-element);
border-color: var(--color-primary-element-hover);
color: var(--color-primary-element-text);
}
.button-vue--vue-primary[data-v-8a49b234]:hover:not(:disabled) {
background-color: var(--color-primary-element-hover);
}
.button-vue--vue-primary[data-v-8a49b234]:active {
background-color: var(--color-primary-element);
}
.button-vue--vue-secondary[data-v-8a49b234] {
background-color: var(--color-primary-element-light);
border-color: var(--color-primary-element-light-hover);
color: var(--color-primary-element-light-text);
}
.button-vue--vue-secondary[data-v-8a49b234]:hover:not(:disabled) {
color: var(--color-primary-element-light-text);
background-color: var(--color-primary-element-light-hover);
}
.button-vue--tertiary[data-v-8a49b234], .button-vue--vue-tertiary[data-v-8a49b234] {
background-color: transparent;
border-color: transparent;
color: var(--color-main-text);
}
.button-vue--tertiary[data-v-8a49b234]:hover:not(:disabled), .button-vue--vue-tertiary[data-v-8a49b234]:hover:not(:disabled) {
background-color: var(--color-background-hover);
}
.button-vue--vue-tertiary-no-background[data-v-8a49b234]:hover:not(:disabled) {
background-color: transparent;
}
.button-vue--vue-tertiary-on-primary[data-v-8a49b234] {
color: var(--color-primary-element-text);
}
.button-vue--vue-tertiary-on-primary[data-v-8a49b234]:hover:not(:disabled) {
background-color: transparent;
}
.button-vue--vue-success[data-v-8a49b234] {
background-color: var(--color-success);
border-color: var(--color-success-hover);
color: var(--color-success-text);
}
.button-vue--vue-success[data-v-8a49b234]:hover:not(:disabled) {
background-color: var(--color-success-hover);
}
.button-vue--vue-success[data-v-8a49b234]:active {
background-color: var(--color-success);
}
.button-vue--vue-warning[data-v-8a49b234] {
background-color: var(--color-warning);
border-color: var(--color-warning-hover);
color: var(--color-warning-text);
}
.button-vue--vue-warning[data-v-8a49b234]:hover:not(:disabled) {
background-color: var(--color-warning-hover);
}
.button-vue--vue-warning[data-v-8a49b234]:active {
background-color: var(--color-warning);
}
.button-vue--vue-error[data-v-8a49b234] {
background-color: var(--color-error);
border-color: var(--color-error-hover);
color: var(--color-error-text);
}
.button-vue--vue-error[data-v-8a49b234]:hover:not(:disabled) {
background-color: var(--color-error-hover);
}
.button-vue--vue-error[data-v-8a49b234]:active {
background-color: var(--color-error);
}
.button-vue--legacy[data-v-8a49b234] {
--button-inner-size: var(--button-size);
border: none;
padding-block: 0;
}
.button-vue--legacy.button-vue--vue-error[data-v-8a49b234], .button-vue--legacy.button-vue--vue-success[data-v-8a49b234], .button-vue--legacy.button-vue--vue-warning[data-v-8a49b234] {
color: white;
}
/*# sourceMappingURL=data:application/json;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIndlYnBhY2s6Ly8uL25vZGVfbW9kdWxlcy9AbmV4dGNsb3VkL3Z1ZS9kaXN0L2Fzc2V0cy9OY0J1dHRvbi1uLUtJOEJxYi5jc3MiXSwibmFtZXMiOltdLCJtYXBwaW5ncyI6IkFBQUE7OztFQUdFO0FBQ0Y7OztFQUdFO0FBQ0Y7O0NBRUM7QUFDRDtFQUNFLGFBQWE7RUFDYixrQkFBa0I7RUFDbEIsb0JBQW9CO0VBQ3BCLG1CQUFtQjtFQUNuQix1QkFBdUI7QUFDekI7QUFDQTtFQUNFLDRDQUE0QztFQUM1QyxtREFBbUQ7RUFDbkQsMkVBQTJFO0VBQzNFLDJIQUEySDtFQUMzSCw0RUFBNEU7RUFDNUUsOENBQThDO0VBQzlDLG9EQUFvRDtFQUNwRCwwREFBMEQ7RUFDMUQsd0JBQXdCO0VBQ3hCLG1DQUFtQztFQUNuQyxzQkFBc0I7RUFDdEIsa0JBQWtCO0VBQ2xCLGtCQUFrQjtFQUNsQixnQkFBZ0I7RUFDaEIsb0JBQW9CO0VBQ3BCLHFDQUFxQztFQUNyQyw4QkFBOEI7RUFDOUIsNkJBQTZCO0VBQzdCLGFBQWE7RUFDYixtQkFBbUI7RUFDbkIsdUJBQXVCO0VBQ3ZCLDBEQUEwRDtFQUMxRCx5QkFBeUI7RUFDekIsa0NBQWtDO0VBQ2xDLGVBQWU7RUFDZixtQ0FBbUM7RUFDbkMsaUJBQWlCO0FBQ25CO0FBQ0E7RUFDRSxnREFBZ0Q7RUFDaEQscUNBQXFDO0FBQ3ZDO0FBQ0E7RUFDRSxnREFBZ0Q7QUFDbEQ7QUFDQTtFQUNFLGVBQWU7QUFDakI7QUFDQTtFQUNFLGFBQWE7QUFDZjtBQUNBO0VBQ0UsZUFBZTtFQUNmLFlBQVk7RUFDWixxQkFBcUI7QUFDdkI7QUFDQTtFQUNFLGVBQWU7QUFDakI7QUFDQTtFQUNFLDBEQUEwRDtBQUM1RDtBQUNBO0VBQ0Usb0RBQW9EO0FBQ3REO0FBQ0E7RUFDRSxvQkFBb0I7RUFDcEIsbUJBQW1CO0VBQ25CLHVCQUF1QjtFQUN2QixXQUFXO0FBQ2I7QUFDQTtFQUNFLG9CQUFvQjtBQUN0QjtBQUNBO0VBQ0Usc0JBQXNCO0FBQ3hCO0FBQ0E7RUFDRSwyQkFBMkI7QUFDN0I7QUFDQTtFQUNFLDRFQUE0RTtBQUM5RTtBQUNBO0VBQ0Usa0RBQWtEO0VBQ2xELGdDQUFnQztFQUNoQywrQkFBK0I7RUFDL0Isb0NBQW9DO0VBQ3BDLG1DQUFtQztFQUNuQyxhQUFhO0VBQ2IsdUJBQXVCO0VBQ3ZCLG1CQUFtQjtBQUNyQjtBQUNBO0VBQ0UsZ0JBQWdCO0VBQ2hCLGVBQWU7QUFDakI7QUFDQTtFQUNFLFlBQVk7RUFDWixXQUFXO0FBQ2I7QUFDQTtFQUNFLGlCQUFpQjtFQUNqQixrQkFBa0I7RUFDbEIsY0FBYztFQUNkLG1CQUFtQjtFQUNuQix1QkFBdUI7RUFDdkIsZ0JBQWdCO0FBQ2xCO0FBQ0E7RUFDRSxtSEFBbUg7RUFDbkgsY0FBYztFQUNkLG9DQUFvQztBQUN0QztBQUNBO0VBQ0UsK0NBQStDO0FBQ2pEO0FBQ0E7RUFDRSxrQkFBa0I7QUFDcEI7QUFDQTtFQUNFLFdBQVc7QUFDYjtBQUNBO0VBQ0Usb0RBQW9EO0VBQ3BELDZEQUE2RDtBQUMvRDtBQUNBO0VBQ0Usb0RBQW9EO0VBQ3BELGlFQUFpRTtFQUNqRSw2QkFBNkI7QUFDL0I7QUFDQTtFQUNFLDhDQUE4QztFQUM5QyxnREFBZ0Q7RUFDaEQsd0NBQXdDO0FBQzFDO0FBQ0E7RUFDRSxvREFBb0Q7QUFDdEQ7QUFDQTtFQUNFLDhDQUE4QztBQUNoRDtBQUNBO0VBQ0Usb0RBQW9EO0VBQ3BELHNEQUFzRDtFQUN0RCw4Q0FBOEM7QUFDaEQ7QUFDQTtFQUNFLDhDQUE4QztFQUM5QywwREFBMEQ7QUFDNUQ7QUFDQTtFQUNFLDZCQUE2QjtFQUM3Qix5QkFBeUI7RUFDekIsNkJBQTZCO0FBQy9CO0FBQ0E7RUFDRSwrQ0FBK0M7QUFDakQ7QUFDQTtFQUNFLDZCQUE2QjtBQUMvQjtBQUNBO0VBQ0Usd0NBQXdDO0FBQzFDO0FBQ0E7RUFDRSw2QkFBNkI7QUFDL0I7QUFDQTtFQUNFLHNDQUFzQztFQUN0Qyx3Q0FBd0M7RUFDeEMsZ0NBQWdDO0FBQ2xDO0FBQ0E7RUFDRSw0Q0FBNEM7QUFDOUM7QUFDQTtFQUNFLHNDQUFzQztBQUN4QztBQUNBO0VBQ0Usc0NBQXNDO0VBQ3RDLHdDQUF3QztFQUN4QyxnQ0FBZ0M7QUFDbEM7QUFDQTtFQUNFLDRDQUE0QztBQUM5QztBQUNBO0VBQ0Usc0NBQXNDO0FBQ3hDO0FBQ0E7RUFDRSxvQ0FBb0M7RUFDcEMsc0NBQXNDO0VBQ3RDLDhCQUE4QjtBQUNoQztBQUNBO0VBQ0UsMENBQTBDO0FBQzVDO0FBQ0E7RUFDRSxvQ0FBb0M7QUFDdEM7QUFDQTtFQUNFLHVDQUF1QztFQUN2QyxZQUFZO0VBQ1osZ0JBQWdCO0FBQ2xCO0FBQ0E7RUFDRSxZQUFZO0FBQ2QiLCJzb3VyY2VzQ29udGVudCI6WyIvKipcbiAqIFNQRFgtRmlsZUNvcHlyaWdodFRleHQ6IDIwMTkgTmV4dGNsb3VkIEdtYkggYW5kIE5leHRjbG91ZCBjb250cmlidXRvcnNcbiAqIFNQRFgtTGljZW5zZS1JZGVudGlmaWVyOiBBR1BMLTMuMC1vci1sYXRlclxuICovXG4vKipcbiAqIFNQRFgtRmlsZUNvcHlyaWdodFRleHQ6IDIwMjEgTmV4dGNsb3VkIEdtYkggYW5kIE5leHRjbG91ZCBjb250cmlidXRvcnNcbiAqIFNQRFgtTGljZW5zZS1JZGVudGlmaWVyOiBBR1BMLTMuMC1vci1sYXRlclxuICovXG4vKlxuKiBFbnN1cmUgcHJvcGVyIGFsaWdubWVudCBvZiB0aGUgdnVlIG1hdGVyaWFsIGljb25zXG4qL1xuLm1hdGVyaWFsLWRlc2lnbi1pY29uW2RhdGEtdi04YTQ5YjIzNF0ge1xuICBkaXNwbGF5OiBmbGV4O1xuICBhbGlnbi1zZWxmOiBjZW50ZXI7XG4gIGp1c3RpZnktc2VsZjogY2VudGVyO1xuICBhbGlnbi1pdGVtczogY2VudGVyO1xuICBqdXN0aWZ5LWNvbnRlbnQ6IGNlbnRlcjtcbn1cbi5idXR0b24tdnVlW2RhdGEtdi04YTQ5YjIzNF0ge1xuICAtLWJ1dHRvbi1zaXplOiB2YXIoLS1kZWZhdWx0LWNsaWNrYWJsZS1hcmVhKTtcbiAgLS1idXR0b24taW5uZXItc2l6ZTogY2FsYyh2YXIoLS1idXR0b24tc2l6ZSkgLSA0cHgpO1xuICAtLWJ1dHRvbi1yYWRpdXM6IHZhcigtLWJvcmRlci1yYWRpdXMtZWxlbWVudCwgY2FsYyh2YXIoLS1idXR0b24tc2l6ZSkgLyAyKSk7XG4gIC0tYnV0dG9uLXBhZGRpbmctZGVmYXVsdDogY2xhbXAodmFyKC0tZGVmYXVsdC1ncmlkLWJhc2VsaW5lKSwgdmFyKC0tYnV0dG9uLXJhZGl1cyksIGNhbGModmFyKC0tZGVmYXVsdC1ncmlkLWJhc2VsaW5lKSAqIDQpKTtcbiAgLS1idXR0b24tcGFkZGluZzogdmFyKC0tZGVmYXVsdC1ncmlkLWJhc2VsaW5lKSB2YXIoLS1idXR0b24tcGFkZGluZy1kZWZhdWx0KTtcbiAgY29sb3I6IHZhcigtLWNvbG9yLXByaW1hcnktZWxlbWVudC1saWdodC10ZXh0KTtcbiAgYmFja2dyb3VuZC1jb2xvcjogdmFyKC0tY29sb3ItcHJpbWFyeS1lbGVtZW50LWxpZ2h0KTtcbiAgYm9yZGVyOiAxcHggc29saWQgdmFyKC0tY29sb3ItcHJpbWFyeS1lbGVtZW50LWxpZ2h0LWhvdmVyKTtcbiAgYm9yZGVyLWJvdHRvbS13aWR0aDogMnB4O1xuICBib3JkZXItcmFkaXVzOiB2YXIoLS1idXR0b24tcmFkaXVzKTtcbiAgYm94LXNpemluZzogYm9yZGVyLWJveDtcbiAgcG9zaXRpb246IHJlbGF0aXZlO1xuICB3aWR0aDogZml0LWNvbnRlbnQ7XG4gIG92ZXJmbG93OiBoaWRkZW47XG4gIHBhZGRpbmctYmxvY2s6IDFweCAwO1xuICBwYWRkaW5nLWlubGluZTogdmFyKC0tYnV0dG9uLXBhZGRpbmcpO1xuICBtaW4taGVpZ2h0OiB2YXIoLS1idXR0b24tc2l6ZSk7XG4gIG1pbi13aWR0aDogdmFyKC0tYnV0dG9uLXNpemUpO1xuICBkaXNwbGF5OiBmbGV4O1xuICBhbGlnbi1pdGVtczogY2VudGVyO1xuICBqdXN0aWZ5LWNvbnRlbnQ6IGNlbnRlcjtcbiAgdHJhbnNpdGlvbi1wcm9wZXJ0eTogY29sb3IsIGJvcmRlci1jb2xvciwgYmFja2dyb3VuZC1jb2xvcjtcbiAgdHJhbnNpdGlvbi1kdXJhdGlvbjogMC4xcztcbiAgdHJhbnNpdGlvbi10aW1pbmctZnVuY3Rpb246IGxpbmVhcjtcbiAgY3Vyc29yOiBwb2ludGVyO1xuICBmb250LXNpemU6IHZhcigtLWRlZmF1bHQtZm9udC1zaXplKTtcbiAgZm9udC13ZWlnaHQ6IGJvbGQ7XG59XG4uYnV0dG9uLXZ1ZS0tc2l6ZS1zbWFsbFtkYXRhLXYtOGE0OWIyMzRdIHtcbiAgLS1idXR0b24tc2l6ZTogdmFyKC0tY2xpY2thYmxlLWFyZWEtc21hbGwsIDI0cHgpO1xuICAtLWJ1dHRvbi1yYWRpdXM6IHZhcigtLWJvcmRlci1yYWRpdXMpO1xufVxuLmJ1dHRvbi12dWUtLXNpemUtbGFyZ2VbZGF0YS12LThhNDliMjM0XSB7XG4gIC0tYnV0dG9uLXNpemU6IHZhcigtLWNsaWNrYWJsZS1hcmVhLWxhcmdlLCA0OHB4KTtcbn1cbi5idXR0b24tdnVlW2RhdGEtdi04YTQ5YjIzNF0sIC5idXR0b24tdnVlW2RhdGEtdi04YTQ5YjIzNF0gKiB7XG4gIGN1cnNvcjogcG9pbnRlcjtcbn1cbi5idXR0b24tdnVlW2RhdGEtdi04YTQ5YjIzNF06Zm9jdXMge1xuICBvdXRsaW5lOiBub25lO1xufVxuLmJ1dHRvbi12dWVbZGF0YS12LThhNDliMjM0XTpkaXNhYmxlZCB7XG4gIGN1cnNvcjogZGVmYXVsdDtcbiAgb3BhY2l0eTogMC41O1xuICBmaWx0ZXI6IHNhdHVyYXRlKDAuNyk7XG59XG4uYnV0dG9uLXZ1ZVtkYXRhLXYtOGE0OWIyMzRdOmRpc2FibGVkICoge1xuICBjdXJzb3I6IGRlZmF1bHQ7XG59XG4uYnV0dG9uLXZ1ZVtkYXRhLXYtOGE0OWIyMzRdOmhvdmVyOm5vdCg6ZGlzYWJsZWQpIHtcbiAgYmFja2dyb3VuZC1jb2xvcjogdmFyKC0tY29sb3ItcHJpbWFyeS1lbGVtZW50LWxpZ2h0LWhvdmVyKTtcbn1cbi5idXR0b24tdnVlW2RhdGEtdi04YTQ5YjIzNF06YWN0aXZlIHtcbiAgYmFja2dyb3VuZC1jb2xvcjogdmFyKC0tY29sb3ItcHJpbWFyeS1lbGVtZW50LWxpZ2h0KTtcbn1cbi5idXR0b24tdnVlX193cmFwcGVyW2RhdGEtdi04YTQ5YjIzNF0ge1xuICBkaXNwbGF5OiBpbmxpbmUtZmxleDtcbiAgYWxpZ24taXRlbXM6IGNlbnRlcjtcbiAganVzdGlmeS1jb250ZW50OiBjZW50ZXI7XG4gIHdpZHRoOiAxMDAlO1xufVxuLmJ1dHRvbi12dWUtLWVuZCAuYnV0dG9uLXZ1ZV9fd3JhcHBlcltkYXRhLXYtOGE0OWIyMzRdIHtcbiAganVzdGlmeS1jb250ZW50OiBlbmQ7XG59XG4uYnV0dG9uLXZ1ZS0tc3RhcnQgLmJ1dHRvbi12dWVfX3dyYXBwZXJbZGF0YS12LThhNDliMjM0XSB7XG4gIGp1c3RpZnktY29udGVudDogc3RhcnQ7XG59XG4uYnV0dG9uLXZ1ZS0tcmV2ZXJzZSAuYnV0dG9uLXZ1ZV9fd3JhcHBlcltkYXRhLXYtOGE0OWIyMzRdIHtcbiAgZmxleC1kaXJlY3Rpb246IHJvdy1yZXZlcnNlO1xufVxuLmJ1dHRvbi12dWUtLXJldmVyc2UuYnV0dG9uLXZ1ZS0taWNvbi1hbmQtdGV4dFtkYXRhLXYtOGE0OWIyMzRdIHtcbiAgLS1idXR0b24tcGFkZGluZzogdmFyKC0tYnV0dG9uLXBhZGRpbmctZGVmYXVsdCkgdmFyKC0tZGVmYXVsdC1ncmlkLWJhc2VsaW5lKTtcbn1cbi5idXR0b24tdnVlX19pY29uW2RhdGEtdi04YTQ5YjIzNF0ge1xuICAtLWRlZmF1bHQtY2xpY2thYmxlLWFyZWE6IHZhcigtLWJ1dHRvbi1pbm5lci1zaXplKTtcbiAgaGVpZ2h0OiB2YXIoLS1idXR0b24taW5uZXItc2l6ZSk7XG4gIHdpZHRoOiB2YXIoLS1idXR0b24taW5uZXItc2l6ZSk7XG4gIG1pbi1oZWlnaHQ6IHZhcigtLWJ1dHRvbi1pbm5lci1zaXplKTtcbiAgbWluLXdpZHRoOiB2YXIoLS1idXR0b24taW5uZXItc2l6ZSk7XG4gIGRpc3BsYXk6IGZsZXg7XG4gIGp1c3RpZnktY29udGVudDogY2VudGVyO1xuICBhbGlnbi1pdGVtczogY2VudGVyO1xufVxuLmJ1dHRvbi12dWUtLXNpemUtc21hbGwgLmJ1dHRvbi12dWVfX2ljb25bZGF0YS12LThhNDliMjM0XSA+ICoge1xuICBtYXgtaGVpZ2h0OiAxNnB4O1xuICBtYXgtd2lkdGg6IDE2cHg7XG59XG4uYnV0dG9uLXZ1ZS0tc2l6ZS1zbWFsbCAuYnV0dG9uLXZ1ZV9faWNvbltkYXRhLXYtOGE0OWIyMzRdIHN2ZyB7XG4gIGhlaWdodDogMTZweDtcbiAgd2lkdGg6IDE2cHg7XG59XG4uYnV0dG9uLXZ1ZV9fdGV4dFtkYXRhLXYtOGE0OWIyMzRdIHtcbiAgZm9udC13ZWlnaHQ6IGJvbGQ7XG4gIG1hcmdpbi1ib3R0b206IDFweDtcbiAgcGFkZGluZzogMnB4IDA7XG4gIHdoaXRlLXNwYWNlOiBub3dyYXA7XG4gIHRleHQtb3ZlcmZsb3c6IGVsbGlwc2lzO1xuICBvdmVyZmxvdzogaGlkZGVuO1xufVxuLmJ1dHRvbi12dWUtLWljb24tb25seVtkYXRhLXYtOGE0OWIyMzRdIHtcbiAgLS1idXR0b24tcGFkZGluZzogY2xhbXAodmFyKC0tZGVmYXVsdC1ncmlkLWJhc2VsaW5lKSwgdmFyKC0tYnV0dG9uLXJhZGl1cyksIGNhbGModmFyKC0tZGVmYXVsdC1ncmlkLWJhc2VsaW5lKSAqIDQpKTtcbiAgbGluZS1oZWlnaHQ6IDE7XG4gIHdpZHRoOiB2YXIoLS1idXR0b24tc2l6ZSkgIWltcG9ydGFudDtcbn1cbi5idXR0b24tdnVlLS10ZXh0LW9ubHlbZGF0YS12LThhNDliMjM0XSB7XG4gIC0tYnV0dG9uLXBhZGRpbmc6IHZhcigtLWJ1dHRvbi1wYWRkaW5nLWRlZmF1bHQpO1xufVxuLmJ1dHRvbi12dWUtLXRleHQtb25seSAuYnV0dG9uLXZ1ZV9fdGV4dFtkYXRhLXYtOGE0OWIyMzRdIHtcbiAgbWFyZ2luLWlubGluZTogNHB4O1xufVxuLmJ1dHRvbi12dWUtLXdpZGVbZGF0YS12LThhNDliMjM0XSB7XG4gIHdpZHRoOiAxMDAlO1xufVxuLmJ1dHRvbi12dWVbZGF0YS12LThhNDliMjM0XTpmb2N1cy12aXNpYmxlIHtcbiAgb3V0bGluZTogMnB4IHNvbGlkIHZhcigtLWNvbG9yLW1haW4tdGV4dCkgIWltcG9ydGFudDtcbiAgYm94LXNoYWRvdzogMCAwIDAgNHB4IHZhcigtLWNvbG9yLW1haW4tYmFja2dyb3VuZCkgIWltcG9ydGFudDtcbn1cbi5idXR0b24tdnVlOmZvY3VzLXZpc2libGUuYnV0dG9uLXZ1ZS0tdnVlLXRlcnRpYXJ5LW9uLXByaW1hcnlbZGF0YS12LThhNDliMjM0XSB7XG4gIG91dGxpbmU6IDJweCBzb2xpZCB2YXIoLS1jb2xvci1wcmltYXJ5LWVsZW1lbnQtdGV4dCk7XG4gIGJvcmRlci1yYWRpdXM6IHZhcigtLWJvcmRlci1yYWRpdXMtZWxlbWVudCwgdmFyKC0tYm9yZGVyLXJhZGl1cykpO1xuICBiYWNrZ3JvdW5kLWNvbG9yOiB0cmFuc3BhcmVudDtcbn1cbi5idXR0b24tdnVlLS12dWUtcHJpbWFyeVtkYXRhLXYtOGE0OWIyMzRdIHtcbiAgYmFja2dyb3VuZC1jb2xvcjogdmFyKC0tY29sb3ItcHJpbWFyeS1lbGVtZW50KTtcbiAgYm9yZGVyLWNvbG9yOiB2YXIoLS1jb2xvci1wcmltYXJ5LWVsZW1lbnQtaG92ZXIpO1xuICBjb2xvcjogdmFyKC0tY29sb3ItcHJpbWFyeS1lbGVtZW50LXRleHQpO1xufVxuLmJ1dHRvbi12dWUtLXZ1ZS1wcmltYXJ5W2RhdGEtdi04YTQ5YjIzNF06aG92ZXI6bm90KDpkaXNhYmxlZCkge1xuICBiYWNrZ3JvdW5kLWNvbG9yOiB2YXIoLS1jb2xvci1wcmltYXJ5LWVsZW1lbnQtaG92ZXIpO1xufVxuLmJ1dHRvbi12dWUtLXZ1ZS1wcmltYXJ5W2RhdGEtdi04YTQ5YjIzNF06YWN0aXZlIHtcbiAgYmFja2dyb3VuZC1jb2xvcjogdmFyKC0tY29sb3ItcHJpbWFyeS1lbGVtZW50KTtcbn1cbi5idXR0b24tdnVlLS12dWUtc2Vjb25kYXJ5W2RhdGEtdi04YTQ5YjIzNF0ge1xuICBiYWNrZ3JvdW5kLWNvbG9yOiB2YXIoLS1jb2xvci1wcmltYXJ5LWVsZW1lbnQtbGlnaHQpO1xuICBib3JkZXItY29sb3I6IHZhcigtLWNvbG9yLXByaW1hcnktZWxlbWVudC1saWdodC1ob3Zlcik7XG4gIGNvbG9yOiB2YXIoLS1jb2xvci1wcmltYXJ5LWVsZW1lbnQtbGlnaHQtdGV4dCk7XG59XG4uYnV0dG9uLXZ1ZS0tdnVlLXNlY29uZGFyeVtkYXRhLXYtOGE0OWIyMzRdOmhvdmVyOm5vdCg6ZGlzYWJsZWQpIHtcbiAgY29sb3I6IHZhcigtLWNvbG9yLXByaW1hcnktZWxlbWVudC1saWdodC10ZXh0KTtcbiAgYmFja2dyb3VuZC1jb2xvcjogdmFyKC0tY29sb3ItcHJpbWFyeS1lbGVtZW50LWxpZ2h0LWhvdmVyKTtcbn1cbi5idXR0b24tdnVlLS10ZXJ0aWFyeVtkYXRhLXYtOGE0OWIyMzRdLCAuYnV0dG9uLXZ1ZS0tdnVlLXRlcnRpYXJ5W2RhdGEtdi04YTQ5YjIzNF0ge1xuICBiYWNrZ3JvdW5kLWNvbG9yOiB0cmFuc3BhcmVudDtcbiAgYm9yZGVyLWNvbG9yOiB0cmFuc3BhcmVudDtcbiAgY29sb3I6IHZhcigtLWNvbG9yLW1haW4tdGV4dCk7XG59XG4uYnV0dG9uLXZ1ZS0tdGVydGlhcnlbZGF0YS12LThhNDliMjM0XTpob3Zlcjpub3QoOmRpc2FibGVkKSwgLmJ1dHRvbi12dWUtLXZ1ZS10ZXJ0aWFyeVtkYXRhLXYtOGE0OWIyMzRdOmhvdmVyOm5vdCg6ZGlzYWJsZWQpIHtcbiAgYmFja2dyb3VuZC1jb2xvcjogdmFyKC0tY29sb3ItYmFja2dyb3VuZC1ob3Zlcik7XG59XG4uYnV0dG9uLXZ1ZS0tdnVlLXRlcnRpYXJ5LW5vLWJhY2tncm91bmRbZGF0YS12LThhNDliMjM0XTpob3Zlcjpub3QoOmRpc2FibGVkKSB7XG4gIGJhY2tncm91bmQtY29sb3I6IHRyYW5zcGFyZW50O1xufVxuLmJ1dHRvbi12dWUtLXZ1ZS10ZXJ0aWFyeS1vbi1wcmltYXJ5W2RhdGEtdi04YTQ5YjIzNF0ge1xuICBjb2xvcjogdmFyKC0tY29sb3ItcHJpbWFyeS1lbGVtZW50LXRleHQpO1xufVxuLmJ1dHRvbi12dWUtLXZ1ZS10ZXJ0aWFyeS1vbi1wcmltYXJ5W2RhdGEtdi04YTQ5YjIzNF06aG92ZXI6bm90KDpkaXNhYmxlZCkge1xuICBiYWNrZ3JvdW5kLWNvbG9yOiB0cmFuc3BhcmVudDtcbn1cbi5idXR0b24tdnVlLS12dWUtc3VjY2Vzc1tkYXRhLXYtOGE0OWIyMzRdIHtcbiAgYmFja2dyb3VuZC1jb2xvcjogdmFyKC0tY29sb3Itc3VjY2Vzcyk7XG4gIGJvcmRlci1jb2xvcjogdmFyKC0tY29sb3Itc3VjY2Vzcy1ob3Zlcik7XG4gIGNvbG9yOiB2YXIoLS1jb2xvci1zdWNjZXNzLXRleHQpO1xufVxuLmJ1dHRvbi12dWUtLXZ1ZS1zdWNjZXNzW2RhdGEtdi04YTQ5YjIzNF06aG92ZXI6bm90KDpkaXNhYmxlZCkge1xuICBiYWNrZ3JvdW5kLWNvbG9yOiB2YXIoLS1jb2xvci1zdWNjZXNzLWhvdmVyKTtcbn1cbi5idXR0b24tdnVlLS12dWUtc3VjY2Vzc1tkYXRhLXYtOGE0OWIyMzRdOmFjdGl2ZSB7XG4gIGJhY2tncm91bmQtY29sb3I6IHZhcigtLWNvbG9yLXN1Y2Nlc3MpO1xufVxuLmJ1dHRvbi12dWUtLXZ1ZS13YXJuaW5nW2RhdGEtdi04YTQ5YjIzNF0ge1xuICBiYWNrZ3JvdW5kLWNvbG9yOiB2YXIoLS1jb2xvci13YXJuaW5nKTtcbiAgYm9yZGVyLWNvbG9yOiB2YXIoLS1jb2xvci13YXJuaW5nLWhvdmVyKTtcbiAgY29sb3I6IHZhcigtLWNvbG9yLXdhcm5pbmctdGV4dCk7XG59XG4uYnV0dG9uLXZ1ZS0tdnVlLXdhcm5pbmdbZGF0YS12LThhNDliMjM0XTpob3Zlcjpub3QoOmRpc2FibGVkKSB7XG4gIGJhY2tncm91bmQtY29sb3I6IHZhcigtLWNvbG9yLXdhcm5pbmctaG92ZXIpO1xufVxuLmJ1dHRvbi12dWUtLXZ1ZS13YXJuaW5nW2RhdGEtdi04YTQ5YjIzNF06YWN0aXZlIHtcbiAgYmFja2dyb3VuZC1jb2xvcjogdmFyKC0tY29sb3Itd2FybmluZyk7XG59XG4uYnV0dG9uLXZ1ZS0tdnVlLWVycm9yW2RhdGEtdi04YTQ5YjIzNF0ge1xuICBiYWNrZ3JvdW5kLWNvbG9yOiB2YXIoLS1jb2xvci1lcnJvcik7XG4gIGJvcmRlci1jb2xvcjogdmFyKC0tY29sb3ItZXJyb3ItaG92ZXIpO1xuICBjb2xvcjogdmFyKC0tY29sb3ItZXJyb3ItdGV4dCk7XG59XG4uYnV0dG9uLXZ1ZS0tdnVlLWVycm9yW2RhdGEtdi04YTQ5YjIzNF06aG92ZXI6bm90KDpkaXNhYmxlZCkge1xuICBiYWNrZ3JvdW5kLWNvbG9yOiB2YXIoLS1jb2xvci1lcnJvci1ob3Zlcik7XG59XG4uYnV0dG9uLXZ1ZS0tdnVlLWVycm9yW2RhdGEtdi04YTQ5YjIzNF06YWN0aXZlIHtcbiAgYmFja2dyb3VuZC1jb2xvcjogdmFyKC0tY29sb3ItZXJyb3IpO1xufVxuLmJ1dHRvbi12dWUtLWxlZ2FjeVtkYXRhLXYtOGE0OWIyMzRdIHtcbiAgLS1idXR0b24taW5uZXItc2l6ZTogdmFyKC0tYnV0dG9uLXNpemUpO1xuICBib3JkZXI6IG5vbmU7XG4gIHBhZGRpbmctYmxvY2s6IDA7XG59XG4uYnV0dG9uLXZ1ZS0tbGVnYWN5LmJ1dHRvbi12dWUtLXZ1ZS1lcnJvcltkYXRhLXYtOGE0OWIyMzRdLCAuYnV0dG9uLXZ1ZS0tbGVnYWN5LmJ1dHRvbi12dWUtLXZ1ZS1zdWNjZXNzW2RhdGEtdi04YTQ5YjIzNF0sIC5idXR0b24tdnVlLS1sZWdhY3kuYnV0dG9uLXZ1ZS0tdnVlLXdhcm5pbmdbZGF0YS12LThhNDliMjM0XSB7XG4gIGNvbG9yOiB3aGl0ZTtcbn0iXSwic291cmNlUm9vdCI6IiJ9 */</style><style>/**
* SPDX-FileCopyrightText: 2019 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/**
* SPDX-FileCopyrightText: 2021 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/*
* Ensure proper alignment of the vue material icons
*/
.material-design-icon[data-v-4625d649] {
display: flex;
align-self: center;
justify-self: center;
align-items: center;
justify-content: center;
}
.icon-vue[data-v-4625d649] {
--icon-size: var(--dad67fa8);
display: flex;
justify-content: center;
align-items: center;
min-width: var(--default-clickable-area);
min-height: var(--default-clickable-area);
opacity: 1;
}
.icon-vue--inline[data-v-4625d649] {
display: inline-flex;
min-width: fit-content;
min-height: fit-content;
vertical-align: text-bottom;
}
.icon-vue span[data-v-4625d649] {
line-height: 0;
}
.icon-vue[data-v-4625d649] svg {
fill: currentColor;
width: var(--icon-size, 20px);
height: var(--icon-size, 20px);
max-width: var(--icon-size, 20px);
max-height: var(--icon-size, 20px);
}
.icon-vue--directional[data-v-4625d649] svg:dir(rtl) {
transform: scaleX(-1);
}
/*# sourceMappingURL=data:application/json;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIndlYnBhY2s6Ly8uL25vZGVfbW9kdWxlcy9AbmV4dGNsb3VkL3Z1ZS9kaXN0L2Fzc2V0cy9OY0ljb25TdmdXcmFwcGVyLUNtMURtbGlqLmNzcyJdLCJuYW1lcyI6W10sIm1hcHBpbmdzIjoiQUFBQTs7O0VBR0U7QUFDRjs7O0VBR0U7QUFDRjs7Q0FFQztBQUNEO0VBQ0UsYUFBYTtFQUNiLGtCQUFrQjtFQUNsQixvQkFBb0I7RUFDcEIsbUJBQW1CO0VBQ25CLHVCQUF1QjtBQUN6QjtBQUNBO0VBQ0UsNEJBQTRCO0VBQzVCLGFBQWE7RUFDYix1QkFBdUI7RUFDdkIsbUJBQW1CO0VBQ25CLHdDQUF3QztFQUN4Qyx5Q0FBeUM7RUFDekMsVUFBVTtBQUNaO0FBQ0E7RUFDRSxvQkFBb0I7RUFDcEIsc0JBQXNCO0VBQ3RCLHVCQUF1QjtFQUN2QiwyQkFBMkI7QUFDN0I7QUFDQTtFQUNFLGNBQWM7QUFDaEI7QUFDQTtFQUNFLGtCQUFrQjtFQUNsQiw2QkFBNkI7RUFDN0IsOEJBQThCO0VBQzlCLGlDQUFpQztFQUNqQyxrQ0FBa0M7QUFDcEM7QUFDQTtFQUNFLHFCQUFxQjtBQUN2QiIsInNvdXJjZXNDb250ZW50IjpbIi8qKlxuICogU1BEWC1GaWxlQ29weXJpZ2h0VGV4dDogMjAxOSBOZXh0Y2xvdWQgR21iSCBhbmQgTmV4dGNsb3VkIGNvbnRyaWJ1dG9yc1xuICogU1BEWC1MaWNlbnNlLUlkZW50aWZpZXI6IEFHUEwtMy4wLW9yLWxhdGVyXG4gKi9cbi8qKlxuICogU1BEWC1GaWxlQ29weXJpZ2h0VGV4dDogMjAyMSBOZXh0Y2xvdWQgR21iSCBhbmQgTmV4dGNsb3VkIGNvbnRyaWJ1dG9yc1xuICogU1BEWC1MaWNlbnNlLUlkZW50aWZpZXI6IEFHUEwtMy4wLW9yLWxhdGVyXG4gKi9cbi8qXG4qIEVuc3VyZSBwcm9wZXIgYWxpZ25tZW50IG9mIHRoZSB2dWUgbWF0ZXJpYWwgaWNvbnNcbiovXG4ubWF0ZXJpYWwtZGVzaWduLWljb25bZGF0YS12LTQ2MjVkNjQ5XSB7XG4gIGRpc3BsYXk6IGZsZXg7XG4gIGFsaWduLXNlbGY6IGNlbnRlcjtcbiAganVzdGlmeS1zZWxmOiBjZW50ZXI7XG4gIGFsaWduLWl0ZW1zOiBjZW50ZXI7XG4gIGp1c3RpZnktY29udGVudDogY2VudGVyO1xufVxuLmljb24tdnVlW2RhdGEtdi00NjI1ZDY0OV0ge1xuICAtLWljb24tc2l6ZTogdmFyKC0tZGFkNjdmYTgpO1xuICBkaXNwbGF5OiBmbGV4O1xuICBqdXN0aWZ5LWNvbnRlbnQ6IGNlbnRlcjtcbiAgYWxpZ24taXRlbXM6IGNlbnRlcjtcbiAgbWluLXdpZHRoOiB2YXIoLS1kZWZhdWx0LWNsaWNrYWJsZS1hcmVhKTtcbiAgbWluLWhlaWdodDogdmFyKC0tZGVmYXVsdC1jbGlja2FibGUtYXJlYSk7XG4gIG9wYWNpdHk6IDE7XG59XG4uaWNvbi12dWUtLWlubGluZVtkYXRhLXYtNDYyNWQ2NDldIHtcbiAgZGlzcGxheTogaW5saW5lLWZsZXg7XG4gIG1pbi13aWR0aDogZml0LWNvbnRlbnQ7XG4gIG1pbi1oZWlnaHQ6IGZpdC1jb250ZW50O1xuICB2ZXJ0aWNhbC1hbGlnbjogdGV4dC1ib3R0b207XG59XG4uaWNvbi12dWUgc3BhbltkYXRhLXYtNDYyNWQ2NDldIHtcbiAgbGluZS1oZWlnaHQ6IDA7XG59XG4uaWNvbi12dWVbZGF0YS12LTQ2MjVkNjQ5XSBzdmcge1xuICBmaWxsOiBjdXJyZW50Q29sb3I7XG4gIHdpZHRoOiB2YXIoLS1pY29uLXNpemUsIDIwcHgpO1xuICBoZWlnaHQ6IHZhcigtLWljb24tc2l6ZSwgMjBweCk7XG4gIG1heC13aWR0aDogdmFyKC0taWNvbi1zaXplLCAyMHB4KTtcbiAgbWF4LWhlaWdodDogdmFyKC0taWNvbi1zaXplLCAyMHB4KTtcbn1cbi5pY29uLXZ1ZS0tZGlyZWN0aW9uYWxbZGF0YS12LTQ2MjVkNjQ5XSBzdmc6ZGlyKHJ0bCkge1xuICB0cmFuc2Zvcm06IHNjYWxlWCgtMSk7XG59Il0sInNvdXJjZVJvb3QiOiIifQ== */</style><style>/**
* SPDX-FileCopyrightText: 2019 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/**
* SPDX-FileCopyrightText: 2021 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/*
* Ensure proper alignment of the vue material icons
*/
.material-design-icon[data-v-94ff8098] {
display: flex;
align-self: center;
justify-self: center;
align-items: center;
justify-content: center;
}
.loading-icon[data-v-94ff8098] {
overflow: hidden;
}
.loading-icon svg[data-v-94ff8098] {
animation: rotate var(--animation-duration, 0.8s) linear infinite;
}
/*# sourceMappingURL=data:application/json;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIndlYnBhY2s6Ly8uL25vZGVfbW9kdWxlcy9AbmV4dGNsb3VkL3Z1ZS9kaXN0L2Fzc2V0cy9OY0xvYWRpbmdJY29uLUM3UzJfd21pLmNzcyJdLCJuYW1lcyI6W10sIm1hcHBpbmdzIjoiQUFBQTs7O0VBR0U7QUFDRjs7O0VBR0U7QUFDRjs7Q0FFQztBQUNEO0VBQ0UsYUFBYTtFQUNiLGtCQUFrQjtFQUNsQixvQkFBb0I7RUFDcEIsbUJBQW1CO0VBQ25CLHVCQUF1QjtBQUN6QjtBQUNBO0VBQ0UsZ0JBQWdCO0FBQ2xCO0FBQ0E7RUFDRSxpRUFBaUU7QUFDbkUiLCJzb3VyY2VzQ29udGVudCI6WyIvKipcbiAqIFNQRFgtRmlsZUNvcHlyaWdodFRleHQ6IDIwMTkgTmV4dGNsb3VkIEdtYkggYW5kIE5leHRjbG91ZCBjb250cmlidXRvcnNcbiAqIFNQRFgtTGljZW5zZS1JZGVudGlmaWVyOiBBR1BMLTMuMC1vci1sYXRlclxuICovXG4vKipcbiAqIFNQRFgtRmlsZUNvcHlyaWdodFRleHQ6IDIwMjEgTmV4dGNsb3VkIEdtYkggYW5kIE5leHRjbG91ZCBjb250cmlidXRvcnNcbiAqIFNQRFgtTGljZW5zZS1JZGVudGlmaWVyOiBBR1BMLTMuMC1vci1sYXRlclxuICovXG4vKlxuKiBFbnN1cmUgcHJvcGVyIGFsaWdubWVudCBvZiB0aGUgdnVlIG1hdGVyaWFsIGljb25zXG4qL1xuLm1hdGVyaWFsLWRlc2lnbi1pY29uW2RhdGEtdi05NGZmODA5OF0ge1xuICBkaXNwbGF5OiBmbGV4O1xuICBhbGlnbi1zZWxmOiBjZW50ZXI7XG4gIGp1c3RpZnktc2VsZjogY2VudGVyO1xuICBhbGlnbi1pdGVtczogY2VudGVyO1xuICBqdXN0aWZ5LWNvbnRlbnQ6IGNlbnRlcjtcbn1cbi5sb2FkaW5nLWljb25bZGF0YS12LTk0ZmY4MDk4XSB7XG4gIG92ZXJmbG93OiBoaWRkZW47XG59XG4ubG9hZGluZy1pY29uIHN2Z1tkYXRhLXYtOTRmZjgwOThdIHtcbiAgYW5pbWF0aW9uOiByb3RhdGUgdmFyKC0tYW5pbWF0aW9uLWR1cmF0aW9uLCAwLjhzKSBsaW5lYXIgaW5maW5pdGU7XG59Il0sInNvdXJjZVJvb3QiOiIifQ== */</style><style>/**
* SPDX-FileCopyrightText: 2019 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/**
* SPDX-FileCopyrightText: 2021 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/*
* Ensure proper alignment of the vue material icons
*/
.material-design-icon[data-v-2451d211] {
display: flex;
align-self: center;
justify-self: center;
align-items: center;
justify-content: center;
}
.modal-mask[data-v-2451d211] {
--backdrop-color: 0, 0, 0;
--icon-size: 20px;
--slideshow-duration: var(--d87c3654);
position: fixed;
z-index: 9998;
top: 0;
inset-inline-start: 0;
display: block;
width: 100%;
height: 100%;
background-color: rgba(var(--backdrop-color), 0.5);
}
.modal-mask--opaque[data-v-2451d211] {
background-color: rgba(var(--backdrop-color), 0.92);
}
.modal-mask--light[data-v-2451d211] {
--backdrop-color: 255, 255, 255;
}
.modal-header[data-v-2451d211] {
position: absolute;
z-index: 10001;
top: 0;
inset-inline: 0 0;
display: flex !important;
align-items: center;
justify-content: center;
width: 100%;
height: var(--header-height);
overflow: hidden;
transition: opacity 250ms, visibility 250ms;
}
.modal-header__name[data-v-2451d211] {
overflow-x: hidden;
box-sizing: border-box;
width: 100%;
padding: 0 calc(var(--default-clickable-area) * 3) 0 12px;
transition: padding ease 100ms;
white-space: nowrap;
text-overflow: ellipsis;
font-size: 16px;
margin-block: 0;
}
@media only screen and (min-width: 1024px) {
.modal-header__name[data-v-2451d211] {
padding-inline-start: calc(var(--default-clickable-area) * 3);
text-align: center;
}
}
.modal-header .icons-menu[data-v-2451d211] {
position: absolute;
inset-inline-end: 0;
display: flex;
align-items: center;
justify-content: flex-end;
}
.modal-header .icons-menu .header-close[data-v-2451d211] {
display: flex;
align-items: center;
justify-content: center;
box-sizing: border-box;
margin: calc((var(--header-height) - var(--default-clickable-area)) / 2);
padding: 0;
}
.modal-header .icons-menu .play-pause-icons[data-v-2451d211] {
position: relative;
width: var(--header-height);
height: var(--header-height);
margin: 0;
padding: 0;
cursor: pointer;
border: none;
background-color: transparent;
}
.modal-header .icons-menu .play-pause-icons:hover .play-pause-icons__play[data-v-2451d211],
.modal-header .icons-menu .play-pause-icons:hover .play-pause-icons__pause[data-v-2451d211], .modal-header .icons-menu .play-pause-icons:focus .play-pause-icons__play[data-v-2451d211],
.modal-header .icons-menu .play-pause-icons:focus .play-pause-icons__pause[data-v-2451d211] {
opacity: 1;
border-radius: calc(var(--default-clickable-area) / 2);
background-color: rgba(127, 127, 127, 0.25);
}
.modal-header .icons-menu .play-pause-icons__play[data-v-2451d211], .modal-header .icons-menu .play-pause-icons__pause[data-v-2451d211] {
box-sizing: border-box;
width: var(--default-clickable-area);
height: var(--default-clickable-area);
margin: calc((var(--header-height) - var(--default-clickable-area)) / 2);
cursor: pointer;
opacity: 0.7;
}
.modal-header .icons-menu[data-v-2451d211]  .action-item {
margin: calc((var(--header-height) - var(--default-clickable-area)) / 2);
}
.modal-header .icons-menu[data-v-2451d211]  .action-item--single {
box-sizing: border-box;
width: var(--default-clickable-area);
height: var(--default-clickable-area);
cursor: pointer;
background-position: center;
background-size: 22px;
}
.modal-header .icons-menu .header-actions[data-v-2451d211] button:focus-visible {
box-shadow: none !important;
outline: 2px solid #fff !important;
}
.modal-header .icons-menu[data-v-2451d211] .action-item__menutoggle {
padding: 0;
}
.modal-header .icons-menu[data-v-2451d211] .action-item__menutoggle span, .modal-header .icons-menu[data-v-2451d211] .action-item__menutoggle svg {
width: var(--icon-size);
height: var(--icon-size);
}
.modal-wrapper[data-v-2451d211] {
display: flex;
align-items: center;
justify-content: center;
box-sizing: border-box;
width: 100%;
height: 100%;
/* Navigation buttons */
}
.modal-wrapper .prev[data-v-2451d211],
.modal-wrapper .next[data-v-2451d211] {
z-index: 10000;
height: 35vh;
min-height: 300px;
position: absolute;
transition: opacity 250ms;
color: white;
}
.modal-wrapper .prev[data-v-2451d211]:focus-visible,
.modal-wrapper .next[data-v-2451d211]:focus-visible {
box-shadow: 0 0 0 2px var(--color-primary-element-text);
background-color: var(--color-box-shadow);
}
.modal-wrapper .prev[data-v-2451d211] {
inset-inline-start: 2px;
}
.modal-wrapper .next[data-v-2451d211] {
inset-inline-end: 2px;
}
.modal-wrapper[data-v-2451d211] {
/* Content */
}
.modal-wrapper .modal-container[data-v-2451d211] {
position: relative;
display: flex;
padding: 0;
transition: transform 300ms ease;
border-radius: var(--border-radius-container, var(--border-radius-rounded));
background-color: var(--color-main-background);
color: var(--color-main-text);
box-shadow: 0 0 40px rgba(0, 0, 0, 0.2);
}
.modal-wrapper .modal-container__close[data-v-2451d211] {
z-index: 1;
position: absolute;
top: 4px;
inset-inline-end: var(--default-grid-baseline);
}
.modal-wrapper .modal-container__content[data-v-2451d211] {
width: 100%;
min-height: 52px;
overflow: auto;
}
.modal-wrapper--small > .modal-container[data-v-2451d211] {
width: 400px;
max-width: 90%;
max-height: min(90%, 100% - 2 * var(--header-height));
}
.modal-wrapper--normal > .modal-container[data-v-2451d211] {
max-width: 90%;
width: 600px;
max-height: min(90%, 100% - 2 * var(--header-height));
}
.modal-wrapper--large > .modal-container[data-v-2451d211] {
max-width: 90%;
width: 900px;
max-height: min(90%, 100% - 2 * var(--header-height));
}
.modal-wrapper--full > .modal-container[data-v-2451d211] {
width: 100%;
height: calc(100% - var(--header-height));
position: absolute;
top: var(--header-height);
border-radius: 0;
}
@media only screen and ((max-width: 512px) or (max-height: 400px)) {
.modal-wrapper .modal-container[data-v-2451d211] {
max-width: initial;
width: 100%;
max-height: initial;
height: calc(100% - var(--header-height));
position: absolute;
top: var(--header-height);
border-radius: 0;
}
}

/* TRANSITIONS */
.fade-enter-active[data-v-2451d211],
.fade-leave-active[data-v-2451d211] {
transition: opacity 250ms;
}
.fade-enter[data-v-2451d211],
.fade-leave-to[data-v-2451d211] {
opacity: 0;
}
.fade-visibility-enter[data-v-2451d211],
.fade-visibility-leave-to[data-v-2451d211] {
visibility: hidden;
opacity: 0;
}
.modal-in-enter-active[data-v-2451d211],
.modal-in-leave-active[data-v-2451d211],
.modal-out-enter-active[data-v-2451d211],
.modal-out-leave-active[data-v-2451d211] {
transition: opacity 250ms;
}
.modal-in-enter[data-v-2451d211],
.modal-in-leave-to[data-v-2451d211],
.modal-out-enter[data-v-2451d211],
.modal-out-leave-to[data-v-2451d211] {
opacity: 0;
}
.modal-in-enter .modal-container[data-v-2451d211],
.modal-in-leave-to .modal-container[data-v-2451d211] {
transform: scale(0.9);
}
.modal-out-enter .modal-container[data-v-2451d211],
.modal-out-leave-to .modal-container[data-v-2451d211] {
transform: scale(1.1);
}
.modal-mask .play-pause-icons .progress-ring[data-v-2451d211] {
position: absolute;
top: 0;
inset-inline-start: 0;
transform: rotate(-90deg);
}
.modal-mask .play-pause-icons .progress-ring .progress-ring__circle[data-v-2451d211] {
transition: 100ms stroke-dashoffset;
transform-origin: 50% 50%;
animation: progressring-2451d211 linear var(--slideshow-duration) infinite;
stroke-linecap: round;
stroke-dashoffset: 94.2477796077;
stroke-dasharray: 94.2477796077;
}
.modal-mask .play-pause-icons--paused .icon-pause[data-v-2451d211] {
animation: breath-2451d211 2s cubic-bezier(0.4, 0, 0.2, 1) infinite;
}
.modal-mask .play-pause-icons--paused .progress-ring__circle[data-v-2451d211] {
animation-play-state: paused !important;
}
@keyframes progressring-2451d211 {
from {
stroke-dashoffset: 94.2477796077;
}
to {
stroke-dashoffset: 0;
}
}
@keyframes breath-2451d211 {
0% {
opacity: 1;
}
50% {
opacity: 0;
}
100% {
opacity: 1;
}
}
/*# sourceMappingURL=data:application/json;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIndlYnBhY2s6Ly8uL25vZGVfbW9kdWxlcy9AbmV4dGNsb3VkL3Z1ZS9kaXN0L2Fzc2V0cy9OY01vZGFsLTRaUFZVbUcyLmNzcyJdLCJuYW1lcyI6W10sIm1hcHBpbmdzIjoiQUFBQTs7O0VBR0U7QUFDRjs7O0VBR0U7QUFDRjs7Q0FFQztBQUNEO0VBQ0UsYUFBYTtFQUNiLGtCQUFrQjtFQUNsQixvQkFBb0I7RUFDcEIsbUJBQW1CO0VBQ25CLHVCQUF1QjtBQUN6QjtBQUNBO0VBQ0UseUJBQXlCO0VBQ3pCLGlCQUFpQjtFQUNqQixxQ0FBcUM7RUFDckMsZUFBZTtFQUNmLGFBQWE7RUFDYixNQUFNO0VBQ04scUJBQXFCO0VBQ3JCLGNBQWM7RUFDZCxXQUFXO0VBQ1gsWUFBWTtFQUNaLGtEQUFrRDtBQUNwRDtBQUNBO0VBQ0UsbURBQW1EO0FBQ3JEO0FBQ0E7RUFDRSwrQkFBK0I7QUFDakM7QUFDQTtFQUNFLGtCQUFrQjtFQUNsQixjQUFjO0VBQ2QsTUFBTTtFQUNOLGlCQUFpQjtFQUNqQix3QkFBd0I7RUFDeEIsbUJBQW1CO0VBQ25CLHVCQUF1QjtFQUN2QixXQUFXO0VBQ1gsNEJBQTRCO0VBQzVCLGdCQUFnQjtFQUNoQiwyQ0FBMkM7QUFDN0M7QUFDQTtFQUNFLGtCQUFrQjtFQUNsQixzQkFBc0I7RUFDdEIsV0FBVztFQUNYLHlEQUF5RDtFQUN6RCw4QkFBOEI7RUFDOUIsbUJBQW1CO0VBQ25CLHVCQUF1QjtFQUN2QixlQUFlO0VBQ2YsZUFBZTtBQUNqQjtBQUNBO0FBQ0E7SUFDSSw2REFBNkQ7SUFDN0Qsa0JBQWtCO0FBQ3RCO0FBQ0E7QUFDQTtFQUNFLGtCQUFrQjtFQUNsQixtQkFBbUI7RUFDbkIsYUFBYTtFQUNiLG1CQUFtQjtFQUNuQix5QkFBeUI7QUFDM0I7QUFDQTtFQUNFLGFBQWE7RUFDYixtQkFBbUI7RUFDbkIsdUJBQXVCO0VBQ3ZCLHNCQUFzQjtFQUN0Qix3RUFBd0U7RUFDeEUsVUFBVTtBQUNaO0FBQ0E7RUFDRSxrQkFBa0I7RUFDbEIsMkJBQTJCO0VBQzNCLDRCQUE0QjtFQUM1QixTQUFTO0VBQ1QsVUFBVTtFQUNWLGVBQWU7RUFDZixZQUFZO0VBQ1osNkJBQTZCO0FBQy9CO0FBQ0E7OztFQUdFLFVBQVU7RUFDVixzREFBc0Q7RUFDdEQsMkNBQTJDO0FBQzdDO0FBQ0E7RUFDRSxzQkFBc0I7RUFDdEIsb0NBQW9DO0VBQ3BDLHFDQUFxQztFQUNyQyx3RUFBd0U7RUFDeEUsZUFBZTtFQUNmLFlBQVk7QUFDZDtBQUNBO0VBQ0Usd0VBQXdFO0FBQzFFO0FBQ0E7RUFDRSxzQkFBc0I7RUFDdEIsb0NBQW9DO0VBQ3BDLHFDQUFxQztFQUNyQyxlQUFlO0VBQ2YsMkJBQTJCO0VBQzNCLHFCQUFxQjtBQUN2QjtBQUNBO0VBQ0UsMkJBQTJCO0VBQzNCLGtDQUFrQztBQUNwQztBQUNBO0VBQ0UsVUFBVTtBQUNaO0FBQ0E7RUFDRSx1QkFBdUI7RUFDdkIsd0JBQXdCO0FBQzFCO0FBQ0E7RUFDRSxhQUFhO0VBQ2IsbUJBQW1CO0VBQ25CLHVCQUF1QjtFQUN2QixzQkFBc0I7RUFDdEIsV0FBVztFQUNYLFlBQVk7RUFDWix1QkFBdUI7QUFDekI7QUFDQTs7RUFFRSxjQUFjO0VBQ2QsWUFBWTtFQUNaLGlCQUFpQjtFQUNqQixrQkFBa0I7RUFDbEIseUJBQXlCO0VBQ3pCLFlBQVk7QUFDZDtBQUNBOztFQUVFLHVEQUF1RDtFQUN2RCx5Q0FBeUM7QUFDM0M7QUFDQTtFQUNFLHVCQUF1QjtBQUN6QjtBQUNBO0VBQ0UscUJBQXFCO0FBQ3ZCO0FBQ0E7RUFDRSxZQUFZO0FBQ2Q7QUFDQTtFQUNFLGtCQUFrQjtFQUNsQixhQUFhO0VBQ2IsVUFBVTtFQUNWLGdDQUFnQztFQUNoQywyRUFBMkU7RUFDM0UsOENBQThDO0VBQzlDLDZCQUE2QjtFQUM3Qix1Q0FBdUM7QUFDekM7QUFDQTtFQUNFLFVBQVU7RUFDVixrQkFBa0I7RUFDbEIsUUFBUTtFQUNSLDhDQUE4QztBQUNoRDtBQUNBO0VBQ0UsV0FBVztFQUNYLGdCQUFnQjtFQUNoQixjQUFjO0FBQ2hCO0FBQ0E7RUFDRSxZQUFZO0VBQ1osY0FBYztFQUNkLHFEQUFxRDtBQUN2RDtBQUNBO0VBQ0UsY0FBYztFQUNkLFlBQVk7RUFDWixxREFBcUQ7QUFDdkQ7QUFDQTtFQUNFLGNBQWM7RUFDZCxZQUFZO0VBQ1oscURBQXFEO0FBQ3ZEO0FBQ0E7RUFDRSxXQUFXO0VBQ1gseUNBQXlDO0VBQ3pDLGtCQUFrQjtFQUNsQix5QkFBeUI7RUFDekIsZ0JBQWdCO0FBQ2xCO0FBQ0E7QUFDQTtJQUNJLGtCQUFrQjtJQUNsQixXQUFXO0lBQ1gsbUJBQW1CO0lBQ25CLHlDQUF5QztJQUN6QyxrQkFBa0I7SUFDbEIseUJBQXlCO0lBQ3pCLGdCQUFnQjtBQUNwQjtBQUNBOztBQUVBLGdCQUFnQjtBQUNoQjs7RUFFRSx5QkFBeUI7QUFDM0I7QUFDQTs7RUFFRSxVQUFVO0FBQ1o7QUFDQTs7RUFFRSxrQkFBa0I7RUFDbEIsVUFBVTtBQUNaO0FBQ0E7Ozs7RUFJRSx5QkFBeUI7QUFDM0I7QUFDQTs7OztFQUlFLFVBQVU7QUFDWjtBQUNBOztFQUVFLHFCQUFxQjtBQUN2QjtBQUNBOztFQUVFLHFCQUFxQjtBQUN2QjtBQUNBO0VBQ0Usa0JBQWtCO0VBQ2xCLE1BQU07RUFDTixxQkFBcUI7RUFDckIseUJBQXlCO0FBQzNCO0FBQ0E7RUFDRSxtQ0FBbUM7RUFDbkMseUJBQXlCO0VBQ3pCLDBFQUEwRTtFQUMxRSxxQkFBcUI7RUFDckIsZ0NBQWdDO0VBQ2hDLCtCQUErQjtBQUNqQztBQUNBO0VBQ0UsbUVBQW1FO0FBQ3JFO0FBQ0E7RUFDRSx1Q0FBdUM7QUFDekM7QUFDQTtBQUNBO0lBQ0ksZ0NBQWdDO0FBQ3BDO0FBQ0E7SUFDSSxvQkFBb0I7QUFDeEI7QUFDQTtBQUNBO0FBQ0E7SUFDSSxVQUFVO0FBQ2Q7QUFDQTtJQUNJLFVBQVU7QUFDZDtBQUNBO0lBQ0ksVUFBVTtBQUNkO0FBQ0EiLCJzb3VyY2VzQ29udGVudCI6WyIvKipcbiAqIFNQRFgtRmlsZUNvcHlyaWdodFRleHQ6IDIwMTkgTmV4dGNsb3VkIEdtYkggYW5kIE5leHRjbG91ZCBjb250cmlidXRvcnNcbiAqIFNQRFgtTGljZW5zZS1JZGVudGlmaWVyOiBBR1BMLTMuMC1vci1sYXRlclxuICovXG4vKipcbiAqIFNQRFgtRmlsZUNvcHlyaWdodFRleHQ6IDIwMjEgTmV4dGNsb3VkIEdtYkggYW5kIE5leHRjbG91ZCBjb250cmlidXRvcnNcbiAqIFNQRFgtTGljZW5zZS1JZGVudGlmaWVyOiBBR1BMLTMuMC1vci1sYXRlclxuICovXG4vKlxuKiBFbnN1cmUgcHJvcGVyIGFsaWdubWVudCBvZiB0aGUgdnVlIG1hdGVyaWFsIGljb25zXG4qL1xuLm1hdGVyaWFsLWRlc2lnbi1pY29uW2RhdGEtdi0yNDUxZDIxMV0ge1xuICBkaXNwbGF5OiBmbGV4O1xuICBhbGlnbi1zZWxmOiBjZW50ZXI7XG4gIGp1c3RpZnktc2VsZjogY2VudGVyO1xuICBhbGlnbi1pdGVtczogY2VudGVyO1xuICBqdXN0aWZ5LWNvbnRlbnQ6IGNlbnRlcjtcbn1cbi5tb2RhbC1tYXNrW2RhdGEtdi0yNDUxZDIxMV0ge1xuICAtLWJhY2tkcm9wLWNvbG9yOiAwLCAwLCAwO1xuICAtLWljb24tc2l6ZTogMjBweDtcbiAgLS1zbGlkZXNob3ctZHVyYXRpb246IHZhcigtLWQ4N2MzNjU0KTtcbiAgcG9zaXRpb246IGZpeGVkO1xuICB6LWluZGV4OiA5OTk4O1xuICB0b3A6IDA7XG4gIGluc2V0LWlubGluZS1zdGFydDogMDtcbiAgZGlzcGxheTogYmxvY2s7XG4gIHdpZHRoOiAxMDAlO1xuICBoZWlnaHQ6IDEwMCU7XG4gIGJhY2tncm91bmQtY29sb3I6IHJnYmEodmFyKC0tYmFja2Ryb3AtY29sb3IpLCAwLjUpO1xufVxuLm1vZGFsLW1hc2stLW9wYXF1ZVtkYXRhLXYtMjQ1MWQyMTFdIHtcbiAgYmFja2dyb3VuZC1jb2xvcjogcmdiYSh2YXIoLS1iYWNrZHJvcC1jb2xvciksIDAuOTIpO1xufVxuLm1vZGFsLW1hc2stLWxpZ2h0W2RhdGEtdi0yNDUxZDIxMV0ge1xuICAtLWJhY2tkcm9wLWNvbG9yOiAyNTUsIDI1NSwgMjU1O1xufVxuLm1vZGFsLWhlYWRlcltkYXRhLXYtMjQ1MWQyMTFdIHtcbiAgcG9zaXRpb246IGFic29sdXRlO1xuICB6LWluZGV4OiAxMDAwMTtcbiAgdG9wOiAwO1xuICBpbnNldC1pbmxpbmU6IDAgMDtcbiAgZGlzcGxheTogZmxleCAhaW1wb3J0YW50O1xuICBhbGlnbi1pdGVtczogY2VudGVyO1xuICBqdXN0aWZ5LWNvbnRlbnQ6IGNlbnRlcjtcbiAgd2lkdGg6IDEwMCU7XG4gIGhlaWdodDogdmFyKC0taGVhZGVyLWhlaWdodCk7XG4gIG92ZXJmbG93OiBoaWRkZW47XG4gIHRyYW5zaXRpb246IG9wYWNpdHkgMjUwbXMsIHZpc2liaWxpdHkgMjUwbXM7XG59XG4ubW9kYWwtaGVhZGVyX19uYW1lW2RhdGEtdi0yNDUxZDIxMV0ge1xuICBvdmVyZmxvdy14OiBoaWRkZW47XG4gIGJveC1zaXppbmc6IGJvcmRlci1ib3g7XG4gIHdpZHRoOiAxMDAlO1xuICBwYWRkaW5nOiAwIGNhbGModmFyKC0tZGVmYXVsdC1jbGlja2FibGUtYXJlYSkgKiAzKSAwIDEycHg7XG4gIHRyYW5zaXRpb246IHBhZGRpbmcgZWFzZSAxMDBtcztcbiAgd2hpdGUtc3BhY2U6IG5vd3JhcDtcbiAgdGV4dC1vdmVyZmxvdzogZWxsaXBzaXM7XG4gIGZvbnQtc2l6ZTogMTZweDtcbiAgbWFyZ2luLWJsb2NrOiAwO1xufVxuQG1lZGlhIG9ubHkgc2NyZWVuIGFuZCAobWluLXdpZHRoOiAxMDI0cHgpIHtcbi5tb2RhbC1oZWFkZXJfX25hbWVbZGF0YS12LTI0NTFkMjExXSB7XG4gICAgcGFkZGluZy1pbmxpbmUtc3RhcnQ6IGNhbGModmFyKC0tZGVmYXVsdC1jbGlja2FibGUtYXJlYSkgKiAzKTtcbiAgICB0ZXh0LWFsaWduOiBjZW50ZXI7XG59XG59XG4ubW9kYWwtaGVhZGVyIC5pY29ucy1tZW51W2RhdGEtdi0yNDUxZDIxMV0ge1xuICBwb3NpdGlvbjogYWJzb2x1dGU7XG4gIGluc2V0LWlubGluZS1lbmQ6IDA7XG4gIGRpc3BsYXk6IGZsZXg7XG4gIGFsaWduLWl0ZW1zOiBjZW50ZXI7XG4gIGp1c3RpZnktY29udGVudDogZmxleC1lbmQ7XG59XG4ubW9kYWwtaGVhZGVyIC5pY29ucy1tZW51IC5oZWFkZXItY2xvc2VbZGF0YS12LTI0NTFkMjExXSB7XG4gIGRpc3BsYXk6IGZsZXg7XG4gIGFsaWduLWl0ZW1zOiBjZW50ZXI7XG4gIGp1c3RpZnktY29udGVudDogY2VudGVyO1xuICBib3gtc2l6aW5nOiBib3JkZXItYm94O1xuICBtYXJnaW46IGNhbGMoKHZhcigtLWhlYWRlci1oZWlnaHQpIC0gdmFyKC0tZGVmYXVsdC1jbGlja2FibGUtYXJlYSkpIC8gMik7XG4gIHBhZGRpbmc6IDA7XG59XG4ubW9kYWwtaGVhZGVyIC5pY29ucy1tZW51IC5wbGF5LXBhdXNlLWljb25zW2RhdGEtdi0yNDUxZDIxMV0ge1xuICBwb3NpdGlvbjogcmVsYXRpdmU7XG4gIHdpZHRoOiB2YXIoLS1oZWFkZXItaGVpZ2h0KTtcbiAgaGVpZ2h0OiB2YXIoLS1oZWFkZXItaGVpZ2h0KTtcbiAgbWFyZ2luOiAwO1xuICBwYWRkaW5nOiAwO1xuICBjdXJzb3I6IHBvaW50ZXI7XG4gIGJvcmRlcjogbm9uZTtcbiAgYmFja2dyb3VuZC1jb2xvcjogdHJhbnNwYXJlbnQ7XG59XG4ubW9kYWwtaGVhZGVyIC5pY29ucy1tZW51IC5wbGF5LXBhdXNlLWljb25zOmhvdmVyIC5wbGF5LXBhdXNlLWljb25zX19wbGF5W2RhdGEtdi0yNDUxZDIxMV0sXG4ubW9kYWwtaGVhZGVyIC5pY29ucy1tZW51IC5wbGF5LXBhdXNlLWljb25zOmhvdmVyIC5wbGF5LXBhdXNlLWljb25zX19wYXVzZVtkYXRhLXYtMjQ1MWQyMTFdLCAubW9kYWwtaGVhZGVyIC5pY29ucy1tZW51IC5wbGF5LXBhdXNlLWljb25zOmZvY3VzIC5wbGF5LXBhdXNlLWljb25zX19wbGF5W2RhdGEtdi0yNDUxZDIxMV0sXG4ubW9kYWwtaGVhZGVyIC5pY29ucy1tZW51IC5wbGF5LXBhdXNlLWljb25zOmZvY3VzIC5wbGF5LXBhdXNlLWljb25zX19wYXVzZVtkYXRhLXYtMjQ1MWQyMTFdIHtcbiAgb3BhY2l0eTogMTtcbiAgYm9yZGVyLXJhZGl1czogY2FsYyh2YXIoLS1kZWZhdWx0LWNsaWNrYWJsZS1hcmVhKSAvIDIpO1xuICBiYWNrZ3JvdW5kLWNvbG9yOiByZ2JhKDEyNywgMTI3LCAxMjcsIDAuMjUpO1xufVxuLm1vZGFsLWhlYWRlciAuaWNvbnMtbWVudSAucGxheS1wYXVzZS1pY29uc19fcGxheVtkYXRhLXYtMjQ1MWQyMTFdLCAubW9kYWwtaGVhZGVyIC5pY29ucy1tZW51IC5wbGF5LXBhdXNlLWljb25zX19wYXVzZVtkYXRhLXYtMjQ1MWQyMTFdIHtcbiAgYm94LXNpemluZzogYm9yZGVyLWJveDtcbiAgd2lkdGg6IHZhcigtLWRlZmF1bHQtY2xpY2thYmxlLWFyZWEpO1xuICBoZWlnaHQ6IHZhcigtLWRlZmF1bHQtY2xpY2thYmxlLWFyZWEpO1xuICBtYXJnaW46IGNhbGMoKHZhcigtLWhlYWRlci1oZWlnaHQpIC0gdmFyKC0tZGVmYXVsdC1jbGlja2FibGUtYXJlYSkpIC8gMik7XG4gIGN1cnNvcjogcG9pbnRlcjtcbiAgb3BhY2l0eTogMC43O1xufVxuLm1vZGFsLWhlYWRlciAuaWNvbnMtbWVudVtkYXRhLXYtMjQ1MWQyMTFdICAuYWN0aW9uLWl0ZW0ge1xuICBtYXJnaW46IGNhbGMoKHZhcigtLWhlYWRlci1oZWlnaHQpIC0gdmFyKC0tZGVmYXVsdC1jbGlja2FibGUtYXJlYSkpIC8gMik7XG59XG4ubW9kYWwtaGVhZGVyIC5pY29ucy1tZW51W2RhdGEtdi0yNDUxZDIxMV0gIC5hY3Rpb24taXRlbS0tc2luZ2xlIHtcbiAgYm94LXNpemluZzogYm9yZGVyLWJveDtcbiAgd2lkdGg6IHZhcigtLWRlZmF1bHQtY2xpY2thYmxlLWFyZWEpO1xuICBoZWlnaHQ6IHZhcigtLWRlZmF1bHQtY2xpY2thYmxlLWFyZWEpO1xuICBjdXJzb3I6IHBvaW50ZXI7XG4gIGJhY2tncm91bmQtcG9zaXRpb246IGNlbnRlcjtcbiAgYmFja2dyb3VuZC1zaXplOiAyMnB4O1xufVxuLm1vZGFsLWhlYWRlciAuaWNvbnMtbWVudSAuaGVhZGVyLWFjdGlvbnNbZGF0YS12LTI0NTFkMjExXSBidXR0b246Zm9jdXMtdmlzaWJsZSB7XG4gIGJveC1zaGFkb3c6IG5vbmUgIWltcG9ydGFudDtcbiAgb3V0bGluZTogMnB4IHNvbGlkICNmZmYgIWltcG9ydGFudDtcbn1cbi5tb2RhbC1oZWFkZXIgLmljb25zLW1lbnVbZGF0YS12LTI0NTFkMjExXSAuYWN0aW9uLWl0ZW1fX21lbnV0b2dnbGUge1xuICBwYWRkaW5nOiAwO1xufVxuLm1vZGFsLWhlYWRlciAuaWNvbnMtbWVudVtkYXRhLXYtMjQ1MWQyMTFdIC5hY3Rpb24taXRlbV9fbWVudXRvZ2dsZSBzcGFuLCAubW9kYWwtaGVhZGVyIC5pY29ucy1tZW51W2RhdGEtdi0yNDUxZDIxMV0gLmFjdGlvbi1pdGVtX19tZW51dG9nZ2xlIHN2ZyB7XG4gIHdpZHRoOiB2YXIoLS1pY29uLXNpemUpO1xuICBoZWlnaHQ6IHZhcigtLWljb24tc2l6ZSk7XG59XG4ubW9kYWwtd3JhcHBlcltkYXRhLXYtMjQ1MWQyMTFdIHtcbiAgZGlzcGxheTogZmxleDtcbiAgYWxpZ24taXRlbXM6IGNlbnRlcjtcbiAganVzdGlmeS1jb250ZW50OiBjZW50ZXI7XG4gIGJveC1zaXppbmc6IGJvcmRlci1ib3g7XG4gIHdpZHRoOiAxMDAlO1xuICBoZWlnaHQ6IDEwMCU7XG4gIC8qIE5hdmlnYXRpb24gYnV0dG9ucyAqL1xufVxuLm1vZGFsLXdyYXBwZXIgLnByZXZbZGF0YS12LTI0NTFkMjExXSxcbi5tb2RhbC13cmFwcGVyIC5uZXh0W2RhdGEtdi0yNDUxZDIxMV0ge1xuICB6LWluZGV4OiAxMDAwMDtcbiAgaGVpZ2h0OiAzNXZoO1xuICBtaW4taGVpZ2h0OiAzMDBweDtcbiAgcG9zaXRpb246IGFic29sdXRlO1xuICB0cmFuc2l0aW9uOiBvcGFjaXR5IDI1MG1zO1xuICBjb2xvcjogd2hpdGU7XG59XG4ubW9kYWwtd3JhcHBlciAucHJldltkYXRhLXYtMjQ1MWQyMTFdOmZvY3VzLXZpc2libGUsXG4ubW9kYWwtd3JhcHBlciAubmV4dFtkYXRhLXYtMjQ1MWQyMTFdOmZvY3VzLXZpc2libGUge1xuICBib3gtc2hhZG93OiAwIDAgMCAycHggdmFyKC0tY29sb3ItcHJpbWFyeS1lbGVtZW50LXRleHQpO1xuICBiYWNrZ3JvdW5kLWNvbG9yOiB2YXIoLS1jb2xvci1ib3gtc2hhZG93KTtcbn1cbi5tb2RhbC13cmFwcGVyIC5wcmV2W2RhdGEtdi0yNDUxZDIxMV0ge1xuICBpbnNldC1pbmxpbmUtc3RhcnQ6IDJweDtcbn1cbi5tb2RhbC13cmFwcGVyIC5uZXh0W2RhdGEtdi0yNDUxZDIxMV0ge1xuICBpbnNldC1pbmxpbmUtZW5kOiAycHg7XG59XG4ubW9kYWwtd3JhcHBlcltkYXRhLXYtMjQ1MWQyMTFdIHtcbiAgLyogQ29udGVudCAqL1xufVxuLm1vZGFsLXdyYXBwZXIgLm1vZGFsLWNvbnRhaW5lcltkYXRhLXYtMjQ1MWQyMTFdIHtcbiAgcG9zaXRpb246IHJlbGF0aXZlO1xuICBkaXNwbGF5OiBmbGV4O1xuICBwYWRkaW5nOiAwO1xuICB0cmFuc2l0aW9uOiB0cmFuc2Zvcm0gMzAwbXMgZWFzZTtcbiAgYm9yZGVyLXJhZGl1czogdmFyKC0tYm9yZGVyLXJhZGl1cy1jb250YWluZXIsIHZhcigtLWJvcmRlci1yYWRpdXMtcm91bmRlZCkpO1xuICBiYWNrZ3JvdW5kLWNvbG9yOiB2YXIoLS1jb2xvci1tYWluLWJhY2tncm91bmQpO1xuICBjb2xvcjogdmFyKC0tY29sb3ItbWFpbi10ZXh0KTtcbiAgYm94LXNoYWRvdzogMCAwIDQwcHggcmdiYSgwLCAwLCAwLCAwLjIpO1xufVxuLm1vZGFsLXdyYXBwZXIgLm1vZGFsLWNvbnRhaW5lcl9fY2xvc2VbZGF0YS12LTI0NTFkMjExXSB7XG4gIHotaW5kZXg6IDE7XG4gIHBvc2l0aW9uOiBhYnNvbHV0ZTtcbiAgdG9wOiA0cHg7XG4gIGluc2V0LWlubGluZS1lbmQ6IHZhcigtLWRlZmF1bHQtZ3JpZC1iYXNlbGluZSk7XG59XG4ubW9kYWwtd3JhcHBlciAubW9kYWwtY29udGFpbmVyX19jb250ZW50W2RhdGEtdi0yNDUxZDIxMV0ge1xuICB3aWR0aDogMTAwJTtcbiAgbWluLWhlaWdodDogNTJweDtcbiAgb3ZlcmZsb3c6IGF1dG87XG59XG4ubW9kYWwtd3JhcHBlci0tc21hbGwgPiAubW9kYWwtY29udGFpbmVyW2RhdGEtdi0yNDUxZDIxMV0ge1xuICB3aWR0aDogNDAwcHg7XG4gIG1heC13aWR0aDogOTAlO1xuICBtYXgtaGVpZ2h0OiBtaW4oOTAlLCAxMDAlIC0gMiAqIHZhcigtLWhlYWRlci1oZWlnaHQpKTtcbn1cbi5tb2RhbC13cmFwcGVyLS1ub3JtYWwgPiAubW9kYWwtY29udGFpbmVyW2RhdGEtdi0yNDUxZDIxMV0ge1xuICBtYXgtd2lkdGg6IDkwJTtcbiAgd2lkdGg6IDYwMHB4O1xuICBtYXgtaGVpZ2h0OiBtaW4oOTAlLCAxMDAlIC0gMiAqIHZhcigtLWhlYWRlci1oZWlnaHQpKTtcbn1cbi5tb2RhbC13cmFwcGVyLS1sYXJnZSA+IC5tb2RhbC1jb250YWluZXJbZGF0YS12LTI0NTFkMjExXSB7XG4gIG1heC13aWR0aDogOTAlO1xuICB3aWR0aDogOTAwcHg7XG4gIG1heC1oZWlnaHQ6IG1pbig5MCUsIDEwMCUgLSAyICogdmFyKC0taGVhZGVyLWhlaWdodCkpO1xufVxuLm1vZGFsLXdyYXBwZXItLWZ1bGwgPiAubW9kYWwtY29udGFpbmVyW2RhdGEtdi0yNDUxZDIxMV0ge1xuICB3aWR0aDogMTAwJTtcbiAgaGVpZ2h0OiBjYWxjKDEwMCUgLSB2YXIoLS1oZWFkZXItaGVpZ2h0KSk7XG4gIHBvc2l0aW9uOiBhYnNvbHV0ZTtcbiAgdG9wOiB2YXIoLS1oZWFkZXItaGVpZ2h0KTtcbiAgYm9yZGVyLXJhZGl1czogMDtcbn1cbkBtZWRpYSBvbmx5IHNjcmVlbiBhbmQgKChtYXgtd2lkdGg6IDUxMnB4KSBvciAobWF4LWhlaWdodDogNDAwcHgpKSB7XG4ubW9kYWwtd3JhcHBlciAubW9kYWwtY29udGFpbmVyW2RhdGEtdi0yNDUxZDIxMV0ge1xuICAgIG1heC13aWR0aDogaW5pdGlhbDtcbiAgICB3aWR0aDogMTAwJTtcbiAgICBtYXgtaGVpZ2h0OiBpbml0aWFsO1xuICAgIGhlaWdodDogY2FsYygxMDAlIC0gdmFyKC0taGVhZGVyLWhlaWdodCkpO1xuICAgIHBvc2l0aW9uOiBhYnNvbHV0ZTtcbiAgICB0b3A6IHZhcigtLWhlYWRlci1oZWlnaHQpO1xuICAgIGJvcmRlci1yYWRpdXM6IDA7XG59XG59XG5cbi8qIFRSQU5TSVRJT05TICovXG4uZmFkZS1lbnRlci1hY3RpdmVbZGF0YS12LTI0NTFkMjExXSxcbi5mYWRlLWxlYXZlLWFjdGl2ZVtkYXRhLXYtMjQ1MWQyMTFdIHtcbiAgdHJhbnNpdGlvbjogb3BhY2l0eSAyNTBtcztcbn1cbi5mYWRlLWVudGVyW2RhdGEtdi0yNDUxZDIxMV0sXG4uZmFkZS1sZWF2ZS10b1tkYXRhLXYtMjQ1MWQyMTFdIHtcbiAgb3BhY2l0eTogMDtcbn1cbi5mYWRlLXZpc2liaWxpdHktZW50ZXJbZGF0YS12LTI0NTFkMjExXSxcbi5mYWRlLXZpc2liaWxpdHktbGVhdmUtdG9bZGF0YS12LTI0NTFkMjExXSB7XG4gIHZpc2liaWxpdHk6IGhpZGRlbjtcbiAgb3BhY2l0eTogMDtcbn1cbi5tb2RhbC1pbi1lbnRlci1hY3RpdmVbZGF0YS12LTI0NTFkMjExXSxcbi5tb2RhbC1pbi1sZWF2ZS1hY3RpdmVbZGF0YS12LTI0NTFkMjExXSxcbi5tb2RhbC1vdXQtZW50ZXItYWN0aXZlW2RhdGEtdi0yNDUxZDIxMV0sXG4ubW9kYWwtb3V0LWxlYXZlLWFjdGl2ZVtkYXRhLXYtMjQ1MWQyMTFdIHtcbiAgdHJhbnNpdGlvbjogb3BhY2l0eSAyNTBtcztcbn1cbi5tb2RhbC1pbi1lbnRlcltkYXRhLXYtMjQ1MWQyMTFdLFxuLm1vZGFsLWluLWxlYXZlLXRvW2RhdGEtdi0yNDUxZDIxMV0sXG4ubW9kYWwtb3V0LWVudGVyW2RhdGEtdi0yNDUxZDIxMV0sXG4ubW9kYWwtb3V0LWxlYXZlLXRvW2RhdGEtdi0yNDUxZDIxMV0ge1xuICBvcGFjaXR5OiAwO1xufVxuLm1vZGFsLWluLWVudGVyIC5tb2RhbC1jb250YWluZXJbZGF0YS12LTI0NTFkMjExXSxcbi5tb2RhbC1pbi1sZWF2ZS10byAubW9kYWwtY29udGFpbmVyW2RhdGEtdi0yNDUxZDIxMV0ge1xuICB0cmFuc2Zvcm06IHNjYWxlKDAuOSk7XG59XG4ubW9kYWwtb3V0LWVudGVyIC5tb2RhbC1jb250YWluZXJbZGF0YS12LTI0NTFkMjExXSxcbi5tb2RhbC1vdXQtbGVhdmUtdG8gLm1vZGFsLWNvbnRhaW5lcltkYXRhLXYtMjQ1MWQyMTFdIHtcbiAgdHJhbnNmb3JtOiBzY2FsZSgxLjEpO1xufVxuLm1vZGFsLW1hc2sgLnBsYXktcGF1c2UtaWNvbnMgLnByb2dyZXNzLXJpbmdbZGF0YS12LTI0NTFkMjExXSB7XG4gIHBvc2l0aW9uOiBhYnNvbHV0ZTtcbiAgdG9wOiAwO1xuICBpbnNldC1pbmxpbmUtc3RhcnQ6IDA7XG4gIHRyYW5zZm9ybTogcm90YXRlKC05MGRlZyk7XG59XG4ubW9kYWwtbWFzayAucGxheS1wYXVzZS1pY29ucyAucHJvZ3Jlc3MtcmluZyAucHJvZ3Jlc3MtcmluZ19fY2lyY2xlW2RhdGEtdi0yNDUxZDIxMV0ge1xuICB0cmFuc2l0aW9uOiAxMDBtcyBzdHJva2UtZGFzaG9mZnNldDtcbiAgdHJhbnNmb3JtLW9yaWdpbjogNTAlIDUwJTtcbiAgYW5pbWF0aW9uOiBwcm9ncmVzc3JpbmctMjQ1MWQyMTEgbGluZWFyIHZhcigtLXNsaWRlc2hvdy1kdXJhdGlvbikgaW5maW5pdGU7XG4gIHN0cm9rZS1saW5lY2FwOiByb3VuZDtcbiAgc3Ryb2tlLWRhc2hvZmZzZXQ6IDk0LjI0Nzc3OTYwNzc7XG4gIHN0cm9rZS1kYXNoYXJyYXk6IDk0LjI0Nzc3OTYwNzc7XG59XG4ubW9kYWwtbWFzayAucGxheS1wYXVzZS1pY29ucy0tcGF1c2VkIC5pY29uLXBhdXNlW2RhdGEtdi0yNDUxZDIxMV0ge1xuICBhbmltYXRpb246IGJyZWF0aC0yNDUxZDIxMSAycyBjdWJpYy1iZXppZXIoMC40LCAwLCAwLjIsIDEpIGluZmluaXRlO1xufVxuLm1vZGFsLW1hc2sgLnBsYXktcGF1c2UtaWNvbnMtLXBhdXNlZCAucHJvZ3Jlc3MtcmluZ19fY2lyY2xlW2RhdGEtdi0yNDUxZDIxMV0ge1xuICBhbmltYXRpb24tcGxheS1zdGF0ZTogcGF1c2VkICFpbXBvcnRhbnQ7XG59XG5Aa2V5ZnJhbWVzIHByb2dyZXNzcmluZy0yNDUxZDIxMSB7XG5mcm9tIHtcbiAgICBzdHJva2UtZGFzaG9mZnNldDogOTQuMjQ3Nzc5NjA3Nztcbn1cbnRvIHtcbiAgICBzdHJva2UtZGFzaG9mZnNldDogMDtcbn1cbn1cbkBrZXlmcmFtZXMgYnJlYXRoLTI0NTFkMjExIHtcbjAlIHtcbiAgICBvcGFjaXR5OiAxO1xufVxuNTAlIHtcbiAgICBvcGFjaXR5OiAwO1xufVxuMTAwJSB7XG4gICAgb3BhY2l0eTogMTtcbn1cbn0iXSwic291cmNlUm9vdCI6IiJ9 */</style><style>/**
* SPDX-FileCopyrightText: 2019 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/**
* SPDX-FileCopyrightText: 2021 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/*
* Ensure proper alignment of the vue material icons
*/
.material-design-icon[data-v-cf2bf155] {
display: flex;
align-self: center;
justify-self: center;
align-items: center;
justify-content: center;
}
.action-items[data-v-cf2bf155] {
display: flex;
align-items: center;
gap: calc((var(--default-clickable-area) - 16px) / 2 / 2);
}
.action-item[data-v-cf2bf155] {
--open-background-color: var(--color-background-hover, $action-background-hover);
position: relative;
display: inline-block;
}
.action-item.action-item--primary[data-v-cf2bf155] {
--open-background-color: var(--color-primary-element-hover);
}
.action-item.action-item--secondary[data-v-cf2bf155] {
--open-background-color: var(--color-primary-element-light-hover);
}
.action-item.action-item--error[data-v-cf2bf155] {
--open-background-color: var(--color-error-hover);
}
.action-item.action-item--warning[data-v-cf2bf155] {
--open-background-color: var(--color-warning-hover);
}
.action-item.action-item--success[data-v-cf2bf155] {
--open-background-color: var(--color-success-hover);
}
.action-item.action-item--tertiary-no-background[data-v-cf2bf155] {
--open-background-color: transparent;
}
.action-item.action-item--open .action-item__menutoggle[data-v-cf2bf155] {
background-color: var(--open-background-color);
}
.action-item__menutoggle__icon[data-v-cf2bf155] {
width: 20px;
height: 20px;
object-fit: contain;
}/**
* SPDX-FileCopyrightText: 2019 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/**
* SPDX-FileCopyrightText: 2021 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/*
* Ensure proper alignment of the vue material icons
*/
.material-design-icon {
display: flex;
align-self: center;
justify-self: center;
align-items: center;
justify-content: center;
}
.v-popper--theme-nc-popover-8.v-popper__popper.action-item__popper .v-popper__wrapper {
border-radius: var(--border-radius-large);
}
.v-popper--theme-nc-popover-8.v-popper__popper.action-item__popper .v-popper__wrapper .v-popper__inner {
border-radius: var(--border-radius-large);
padding: 4px;
max-height: calc(100vh - var(--header-height));
overflow: auto;
}
/*# sourceMappingURL=data:application/json;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIndlYnBhY2s6Ly8uL25vZGVfbW9kdWxlcy9AbmV4dGNsb3VkL3Z1ZS9kaXN0L2Fzc2V0cy9OY0FjdGlvbnMtQ1Z3MVNtQnUuY3NzIl0sIm5hbWVzIjpbXSwibWFwcGluZ3MiOiJBQUFBOzs7RUFHRTtBQUNGOzs7RUFHRTtBQUNGOztDQUVDO0FBQ0Q7RUFDRSxhQUFhO0VBQ2Isa0JBQWtCO0VBQ2xCLG9CQUFvQjtFQUNwQixtQkFBbUI7RUFDbkIsdUJBQXVCO0FBQ3pCO0FBQ0E7RUFDRSxhQUFhO0VBQ2IsbUJBQW1CO0VBQ25CLHlEQUF5RDtBQUMzRDtBQUNBO0VBQ0UsZ0ZBQWdGO0VBQ2hGLGtCQUFrQjtFQUNsQixxQkFBcUI7QUFDdkI7QUFDQTtFQUNFLDJEQUEyRDtBQUM3RDtBQUNBO0VBQ0UsaUVBQWlFO0FBQ25FO0FBQ0E7RUFDRSxpREFBaUQ7QUFDbkQ7QUFDQTtFQUNFLG1EQUFtRDtBQUNyRDtBQUNBO0VBQ0UsbURBQW1EO0FBQ3JEO0FBQ0E7RUFDRSxvQ0FBb0M7QUFDdEM7QUFDQTtFQUNFLDhDQUE4QztBQUNoRDtBQUNBO0VBQ0UsV0FBVztFQUNYLFlBQVk7RUFDWixtQkFBbUI7QUFDckIsQ0FBQzs7O0VBR0M7QUFDRjs7O0VBR0U7QUFDRjs7Q0FFQztBQUNEO0VBQ0UsYUFBYTtFQUNiLGtCQUFrQjtFQUNsQixvQkFBb0I7RUFDcEIsbUJBQW1CO0VBQ25CLHVCQUF1QjtBQUN6QjtBQUNBO0VBQ0UseUNBQXlDO0FBQzNDO0FBQ0E7RUFDRSx5Q0FBeUM7RUFDekMsWUFBWTtFQUNaLDhDQUE4QztFQUM5QyxjQUFjO0FBQ2hCIiwic291cmNlc0NvbnRlbnQiOlsiLyoqXG4gKiBTUERYLUZpbGVDb3B5cmlnaHRUZXh0OiAyMDE5IE5leHRjbG91ZCBHbWJIIGFuZCBOZXh0Y2xvdWQgY29udHJpYnV0b3JzXG4gKiBTUERYLUxpY2Vuc2UtSWRlbnRpZmllcjogQUdQTC0zLjAtb3ItbGF0ZXJcbiAqL1xuLyoqXG4gKiBTUERYLUZpbGVDb3B5cmlnaHRUZXh0OiAyMDIxIE5leHRjbG91ZCBHbWJIIGFuZCBOZXh0Y2xvdWQgY29udHJpYnV0b3JzXG4gKiBTUERYLUxpY2Vuc2UtSWRlbnRpZmllcjogQUdQTC0zLjAtb3ItbGF0ZXJcbiAqL1xuLypcbiogRW5zdXJlIHByb3BlciBhbGlnbm1lbnQgb2YgdGhlIHZ1ZSBtYXRlcmlhbCBpY29uc1xuKi9cbi5tYXRlcmlhbC1kZXNpZ24taWNvbltkYXRhLXYtY2YyYmYxNTVdIHtcbiAgZGlzcGxheTogZmxleDtcbiAgYWxpZ24tc2VsZjogY2VudGVyO1xuICBqdXN0aWZ5LXNlbGY6IGNlbnRlcjtcbiAgYWxpZ24taXRlbXM6IGNlbnRlcjtcbiAganVzdGlmeS1jb250ZW50OiBjZW50ZXI7XG59XG4uYWN0aW9uLWl0ZW1zW2RhdGEtdi1jZjJiZjE1NV0ge1xuICBkaXNwbGF5OiBmbGV4O1xuICBhbGlnbi1pdGVtczogY2VudGVyO1xuICBnYXA6IGNhbGMoKHZhcigtLWRlZmF1bHQtY2xpY2thYmxlLWFyZWEpIC0gMTZweCkgLyAyIC8gMik7XG59XG4uYWN0aW9uLWl0ZW1bZGF0YS12LWNmMmJmMTU1XSB7XG4gIC0tb3Blbi1iYWNrZ3JvdW5kLWNvbG9yOiB2YXIoLS1jb2xvci1iYWNrZ3JvdW5kLWhvdmVyLCAkYWN0aW9uLWJhY2tncm91bmQtaG92ZXIpO1xuICBwb3NpdGlvbjogcmVsYXRpdmU7XG4gIGRpc3BsYXk6IGlubGluZS1ibG9jaztcbn1cbi5hY3Rpb24taXRlbS5hY3Rpb24taXRlbS0tcHJpbWFyeVtkYXRhLXYtY2YyYmYxNTVdIHtcbiAgLS1vcGVuLWJhY2tncm91bmQtY29sb3I6IHZhcigtLWNvbG9yLXByaW1hcnktZWxlbWVudC1ob3Zlcik7XG59XG4uYWN0aW9uLWl0ZW0uYWN0aW9uLWl0ZW0tLXNlY29uZGFyeVtkYXRhLXYtY2YyYmYxNTVdIHtcbiAgLS1vcGVuLWJhY2tncm91bmQtY29sb3I6IHZhcigtLWNvbG9yLXByaW1hcnktZWxlbWVudC1saWdodC1ob3Zlcik7XG59XG4uYWN0aW9uLWl0ZW0uYWN0aW9uLWl0ZW0tLWVycm9yW2RhdGEtdi1jZjJiZjE1NV0ge1xuICAtLW9wZW4tYmFja2dyb3VuZC1jb2xvcjogdmFyKC0tY29sb3ItZXJyb3ItaG92ZXIpO1xufVxuLmFjdGlvbi1pdGVtLmFjdGlvbi1pdGVtLS13YXJuaW5nW2RhdGEtdi1jZjJiZjE1NV0ge1xuICAtLW9wZW4tYmFja2dyb3VuZC1jb2xvcjogdmFyKC0tY29sb3Itd2FybmluZy1ob3Zlcik7XG59XG4uYWN0aW9uLWl0ZW0uYWN0aW9uLWl0ZW0tLXN1Y2Nlc3NbZGF0YS12LWNmMmJmMTU1XSB7XG4gIC0tb3Blbi1iYWNrZ3JvdW5kLWNvbG9yOiB2YXIoLS1jb2xvci1zdWNjZXNzLWhvdmVyKTtcbn1cbi5hY3Rpb24taXRlbS5hY3Rpb24taXRlbS0tdGVydGlhcnktbm8tYmFja2dyb3VuZFtkYXRhLXYtY2YyYmYxNTVdIHtcbiAgLS1vcGVuLWJhY2tncm91bmQtY29sb3I6IHRyYW5zcGFyZW50O1xufVxuLmFjdGlvbi1pdGVtLmFjdGlvbi1pdGVtLS1vcGVuIC5hY3Rpb24taXRlbV9fbWVudXRvZ2dsZVtkYXRhLXYtY2YyYmYxNTVdIHtcbiAgYmFja2dyb3VuZC1jb2xvcjogdmFyKC0tb3Blbi1iYWNrZ3JvdW5kLWNvbG9yKTtcbn1cbi5hY3Rpb24taXRlbV9fbWVudXRvZ2dsZV9faWNvbltkYXRhLXYtY2YyYmYxNTVdIHtcbiAgd2lkdGg6IDIwcHg7XG4gIGhlaWdodDogMjBweDtcbiAgb2JqZWN0LWZpdDogY29udGFpbjtcbn0vKipcbiAqIFNQRFgtRmlsZUNvcHlyaWdodFRleHQ6IDIwMTkgTmV4dGNsb3VkIEdtYkggYW5kIE5leHRjbG91ZCBjb250cmlidXRvcnNcbiAqIFNQRFgtTGljZW5zZS1JZGVudGlmaWVyOiBBR1BMLTMuMC1vci1sYXRlclxuICovXG4vKipcbiAqIFNQRFgtRmlsZUNvcHlyaWdodFRleHQ6IDIwMjEgTmV4dGNsb3VkIEdtYkggYW5kIE5leHRjbG91ZCBjb250cmlidXRvcnNcbiAqIFNQRFgtTGljZW5zZS1JZGVudGlmaWVyOiBBR1BMLTMuMC1vci1sYXRlclxuICovXG4vKlxuKiBFbnN1cmUgcHJvcGVyIGFsaWdubWVudCBvZiB0aGUgdnVlIG1hdGVyaWFsIGljb25zXG4qL1xuLm1hdGVyaWFsLWRlc2lnbi1pY29uIHtcbiAgZGlzcGxheTogZmxleDtcbiAgYWxpZ24tc2VsZjogY2VudGVyO1xuICBqdXN0aWZ5LXNlbGY6IGNlbnRlcjtcbiAgYWxpZ24taXRlbXM6IGNlbnRlcjtcbiAganVzdGlmeS1jb250ZW50OiBjZW50ZXI7XG59XG4udi1wb3BwZXItLXRoZW1lLW5jLXBvcG92ZXItOC52LXBvcHBlcl9fcG9wcGVyLmFjdGlvbi1pdGVtX19wb3BwZXIgLnYtcG9wcGVyX193cmFwcGVyIHtcbiAgYm9yZGVyLXJhZGl1czogdmFyKC0tYm9yZGVyLXJhZGl1cy1sYXJnZSk7XG59XG4udi1wb3BwZXItLXRoZW1lLW5jLXBvcG92ZXItOC52LXBvcHBlcl9fcG9wcGVyLmFjdGlvbi1pdGVtX19wb3BwZXIgLnYtcG9wcGVyX193cmFwcGVyIC52LXBvcHBlcl9faW5uZXIge1xuICBib3JkZXItcmFkaXVzOiB2YXIoLS1ib3JkZXItcmFkaXVzLWxhcmdlKTtcbiAgcGFkZGluZzogNHB4O1xuICBtYXgtaGVpZ2h0OiBjYWxjKDEwMHZoIC0gdmFyKC0taGVhZGVyLWhlaWdodCkpO1xuICBvdmVyZmxvdzogYXV0bztcbn0iXSwic291cmNlUm9vdCI6IiJ9 */</style><style>/**
* SPDX-FileCopyrightText: 2019 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/**
* SPDX-FileCopyrightText: 2021 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/*
* Ensure proper alignment of the vue material icons
*/
._material-design-icon_hdy45_12 {
display: flex;
align-self: center;
justify-self: center;
align-items: center;
justify-content: center;
}
._ncPopover_hdy45_20.v-popper--theme-nc-popover-8 .resize-observer {
position: absolute;
top: 0;
/* stylelint-disable-next-line csstools/use-logical */ /* upstream logic */
left: 0;
z-index: -1;
width: 100%;
height: 100%;
border: none;
background-color: transparent;
pointer-events: none;
display: block;
overflow: hidden;
opacity: 0;
}
._ncPopover_hdy45_20.v-popper--theme-nc-popover-8 .resize-observer object {
display: block;
position: absolute;
top: 0;
/* stylelint-disable-next-line csstools/use-logical */ /* upstream logic */
left: 0;
height: 100%;
width: 100%;
overflow: hidden;
pointer-events: none;
z-index: -1;
}
._ncPopover_hdy45_20.v-popper--theme-nc-popover-8.v-popper__popper {
z-index: 100000;
top: 0;
/* stylelint-disable-next-line csstools/use-logical */ /* upstream logic */
left: 0;
display: block !important;
}
._ncPopover_hdy45_20.v-popper--theme-nc-popover-8.v-popper__popper .v-popper__wrapper {
/*
* In theory, "filter: drop-shadow" would look better here with arrow shadow.
* In fact, in results in a blurry popover in Chromium on scaling.
* The hypothesis is that "filter" creates a new composition layer,
* and with GPU acceleration requires the previous layers content to be rasterized.
* In combination with translate3d from floating-vue, it makes Chromium to first render and rasterize the popover
* and then apply scaling, which results in a blurry popover.
*/
box-shadow: 0 1px 10px var(--color-box-shadow);
border-radius: var(--border-radius-large);
}
._ncPopover_hdy45_20.v-popper--theme-nc-popover-8.v-popper__popper .v-popper__inner {
padding: 0;
color: var(--color-main-text);
border-radius: var(--border-radius-large);
overflow: hidden;
background: var(--color-main-background);
}
._ncPopover_hdy45_20.v-popper--theme-nc-popover-8.v-popper__popper .v-popper__arrow-container {
position: absolute;
z-index: 1;
width: 0;
height: 0;
border-style: solid;
border-color: transparent;
border-width: 10px;
}
._ncPopover_hdy45_20.v-popper--theme-nc-popover-8.v-popper__popper[data-popper-placement^=top] .v-popper__arrow-container {
bottom: -9px;
/* stylelint-disable-next-line csstools/use-logical */ /* upstream logic */
border-bottom-width: 0;
/* stylelint-disable-next-line csstools/use-logical */ /* upstream logic */
border-top-color: var(--color-main-background);
}
._ncPopover_hdy45_20.v-popper--theme-nc-popover-8.v-popper__popper[data-popper-placement^=bottom] .v-popper__arrow-container {
top: -9px;
/* stylelint-disable-next-line csstools/use-logical */ /* upstream logic */
border-top-width: 0;
/* stylelint-disable-next-line csstools/use-logical */ /* upstream logic */
border-bottom-color: var(--color-main-background);
}
._ncPopover_hdy45_20.v-popper--theme-nc-popover-8.v-popper__popper[data-popper-placement^=right] .v-popper__arrow-container {
/* stylelint-disable-next-line csstools/use-logical */ /* upstream logic */
left: -9px;
/* stylelint-disable-next-line csstools/use-logical */ /* upstream logic */
border-left-width: 0;
/* stylelint-disable-next-line csstools/use-logical */ /* upstream logic */
border-right-color: var(--color-main-background);
}
._ncPopover_hdy45_20.v-popper--theme-nc-popover-8.v-popper__popper[data-popper-placement^=left] .v-popper__arrow-container {
/* stylelint-disable-next-line csstools/use-logical */ /* upstream logic */
right: -9px;
/* stylelint-disable-next-line csstools/use-logical */ /* upstream logic */
border-right-width: 0;
/* stylelint-disable-next-line csstools/use-logical */ /* upstream logic */
border-left-color: var(--color-main-background);
}
._ncPopover_hdy45_20.v-popper--theme-nc-popover-8.v-popper__popper[aria-hidden=true] {
visibility: hidden;
transition: opacity var(--animation-quick), visibility var(--animation-quick);
opacity: 0;
}
._ncPopover_hdy45_20.v-popper--theme-nc-popover-8.v-popper__popper[aria-hidden=false] {
visibility: visible;
transition: opacity var(--animation-quick);
opacity: 1;
}
/*# sourceMappingURL=data:application/json;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIndlYnBhY2s6Ly8uL25vZGVfbW9kdWxlcy9AbmV4dGNsb3VkL3Z1ZS9kaXN0L2Fzc2V0cy9OY1BvcG92ZXItLVhvWEloTHguY3NzIl0sIm5hbWVzIjpbXSwibWFwcGluZ3MiOiJBQUFBOzs7RUFHRTtBQUNGOzs7RUFHRTtBQUNGOztDQUVDO0FBQ0Q7RUFDRSxhQUFhO0VBQ2Isa0JBQWtCO0VBQ2xCLG9CQUFvQjtFQUNwQixtQkFBbUI7RUFDbkIsdUJBQXVCO0FBQ3pCO0FBQ0E7RUFDRSxrQkFBa0I7RUFDbEIsTUFBTTtFQUNOLHFEQUFxRCxFQUFFLG1CQUFtQjtFQUMxRSxPQUFPO0VBQ1AsV0FBVztFQUNYLFdBQVc7RUFDWCxZQUFZO0VBQ1osWUFBWTtFQUNaLDZCQUE2QjtFQUM3QixvQkFBb0I7RUFDcEIsY0FBYztFQUNkLGdCQUFnQjtFQUNoQixVQUFVO0FBQ1o7QUFDQTtFQUNFLGNBQWM7RUFDZCxrQkFBa0I7RUFDbEIsTUFBTTtFQUNOLHFEQUFxRCxFQUFFLG1CQUFtQjtFQUMxRSxPQUFPO0VBQ1AsWUFBWTtFQUNaLFdBQVc7RUFDWCxnQkFBZ0I7RUFDaEIsb0JBQW9CO0VBQ3BCLFdBQVc7QUFDYjtBQUNBO0VBQ0UsZUFBZTtFQUNmLE1BQU07RUFDTixxREFBcUQsRUFBRSxtQkFBbUI7RUFDMUUsT0FBTztFQUNQLHlCQUF5QjtBQUMzQjtBQUNBO0VBQ0U7Ozs7Ozs7SUFPRTtFQUNGLDhDQUE4QztFQUM5Qyx5Q0FBeUM7QUFDM0M7QUFDQTtFQUNFLFVBQVU7RUFDViw2QkFBNkI7RUFDN0IseUNBQXlDO0VBQ3pDLGdCQUFnQjtFQUNoQix3Q0FBd0M7QUFDMUM7QUFDQTtFQUNFLGtCQUFrQjtFQUNsQixVQUFVO0VBQ1YsUUFBUTtFQUNSLFNBQVM7RUFDVCxtQkFBbUI7RUFDbkIseUJBQXlCO0VBQ3pCLGtCQUFrQjtBQUNwQjtBQUNBO0VBQ0UsWUFBWTtFQUNaLHFEQUFxRCxFQUFFLG1CQUFtQjtFQUMxRSxzQkFBc0I7RUFDdEIscURBQXFELEVBQUUsbUJBQW1CO0VBQzFFLDhDQUE4QztBQUNoRDtBQUNBO0VBQ0UsU0FBUztFQUNULHFEQUFxRCxFQUFFLG1CQUFtQjtFQUMxRSxtQkFBbUI7RUFDbkIscURBQXFELEVBQUUsbUJBQW1CO0VBQzFFLGlEQUFpRDtBQUNuRDtBQUNBO0VBQ0UscURBQXFELEVBQUUsbUJBQW1CO0VBQzFFLFVBQVU7RUFDVixxREFBcUQsRUFBRSxtQkFBbUI7RUFDMUUsb0JBQW9CO0VBQ3BCLHFEQUFxRCxFQUFFLG1CQUFtQjtFQUMxRSxnREFBZ0Q7QUFDbEQ7QUFDQTtFQUNFLHFEQUFxRCxFQUFFLG1CQUFtQjtFQUMxRSxXQUFXO0VBQ1gscURBQXFELEVBQUUsbUJBQW1CO0VBQzFFLHFCQUFxQjtFQUNyQixxREFBcUQsRUFBRSxtQkFBbUI7RUFDMUUsK0NBQStDO0FBQ2pEO0FBQ0E7RUFDRSxrQkFBa0I7RUFDbEIsNkVBQTZFO0VBQzdFLFVBQVU7QUFDWjtBQUNBO0VBQ0UsbUJBQW1CO0VBQ25CLDBDQUEwQztFQUMxQyxVQUFVO0FBQ1oiLCJzb3VyY2VzQ29udGVudCI6WyIvKipcbiAqIFNQRFgtRmlsZUNvcHlyaWdodFRleHQ6IDIwMTkgTmV4dGNsb3VkIEdtYkggYW5kIE5leHRjbG91ZCBjb250cmlidXRvcnNcbiAqIFNQRFgtTGljZW5zZS1JZGVudGlmaWVyOiBBR1BMLTMuMC1vci1sYXRlclxuICovXG4vKipcbiAqIFNQRFgtRmlsZUNvcHlyaWdodFRleHQ6IDIwMjEgTmV4dGNsb3VkIEdtYkggYW5kIE5leHRjbG91ZCBjb250cmlidXRvcnNcbiAqIFNQRFgtTGljZW5zZS1JZGVudGlmaWVyOiBBR1BMLTMuMC1vci1sYXRlclxuICovXG4vKlxuKiBFbnN1cmUgcHJvcGVyIGFsaWdubWVudCBvZiB0aGUgdnVlIG1hdGVyaWFsIGljb25zXG4qL1xuLl9tYXRlcmlhbC1kZXNpZ24taWNvbl9oZHk0NV8xMiB7XG4gIGRpc3BsYXk6IGZsZXg7XG4gIGFsaWduLXNlbGY6IGNlbnRlcjtcbiAganVzdGlmeS1zZWxmOiBjZW50ZXI7XG4gIGFsaWduLWl0ZW1zOiBjZW50ZXI7XG4gIGp1c3RpZnktY29udGVudDogY2VudGVyO1xufVxuLl9uY1BvcG92ZXJfaGR5NDVfMjAudi1wb3BwZXItLXRoZW1lLW5jLXBvcG92ZXItOCAucmVzaXplLW9ic2VydmVyIHtcbiAgcG9zaXRpb246IGFic29sdXRlO1xuICB0b3A6IDA7XG4gIC8qIHN0eWxlbGludC1kaXNhYmxlLW5leHQtbGluZSBjc3N0b29scy91c2UtbG9naWNhbCAqLyAvKiB1cHN0cmVhbSBsb2dpYyAqL1xuICBsZWZ0OiAwO1xuICB6LWluZGV4OiAtMTtcbiAgd2lkdGg6IDEwMCU7XG4gIGhlaWdodDogMTAwJTtcbiAgYm9yZGVyOiBub25lO1xuICBiYWNrZ3JvdW5kLWNvbG9yOiB0cmFuc3BhcmVudDtcbiAgcG9pbnRlci1ldmVudHM6IG5vbmU7XG4gIGRpc3BsYXk6IGJsb2NrO1xuICBvdmVyZmxvdzogaGlkZGVuO1xuICBvcGFjaXR5OiAwO1xufVxuLl9uY1BvcG92ZXJfaGR5NDVfMjAudi1wb3BwZXItLXRoZW1lLW5jLXBvcG92ZXItOCAucmVzaXplLW9ic2VydmVyIG9iamVjdCB7XG4gIGRpc3BsYXk6IGJsb2NrO1xuICBwb3NpdGlvbjogYWJzb2x1dGU7XG4gIHRvcDogMDtcbiAgLyogc3R5bGVsaW50LWRpc2FibGUtbmV4dC1saW5lIGNzc3Rvb2xzL3VzZS1sb2dpY2FsICovIC8qIHVwc3RyZWFtIGxvZ2ljICovXG4gIGxlZnQ6IDA7XG4gIGhlaWdodDogMTAwJTtcbiAgd2lkdGg6IDEwMCU7XG4gIG92ZXJmbG93OiBoaWRkZW47XG4gIHBvaW50ZXItZXZlbnRzOiBub25lO1xuICB6LWluZGV4OiAtMTtcbn1cbi5fbmNQb3BvdmVyX2hkeTQ1XzIwLnYtcG9wcGVyLS10aGVtZS1uYy1wb3BvdmVyLTgudi1wb3BwZXJfX3BvcHBlciB7XG4gIHotaW5kZXg6IDEwMDAwMDtcbiAgdG9wOiAwO1xuICAvKiBzdHlsZWxpbnQtZGlzYWJsZS1uZXh0LWxpbmUgY3NzdG9vbHMvdXNlLWxvZ2ljYWwgKi8gLyogdXBzdHJlYW0gbG9naWMgKi9cbiAgbGVmdDogMDtcbiAgZGlzcGxheTogYmxvY2sgIWltcG9ydGFudDtcbn1cbi5fbmNQb3BvdmVyX2hkeTQ1XzIwLnYtcG9wcGVyLS10aGVtZS1uYy1wb3BvdmVyLTgudi1wb3BwZXJfX3BvcHBlciAudi1wb3BwZXJfX3dyYXBwZXIge1xuICAvKlxuICAgKiBJbiB0aGVvcnksIFwiZmlsdGVyOiBkcm9wLXNoYWRvd1wiIHdvdWxkIGxvb2sgYmV0dGVyIGhlcmUgd2l0aCBhcnJvdyBzaGFkb3cuXG4gICAqIEluIGZhY3QsIGluIHJlc3VsdHMgaW4gYSBibHVycnkgcG9wb3ZlciBpbiBDaHJvbWl1bSBvbiBzY2FsaW5nLlxuICAgKiBUaGUgaHlwb3RoZXNpcyBpcyB0aGF0IFwiZmlsdGVyXCIgY3JlYXRlcyBhIG5ldyBjb21wb3NpdGlvbiBsYXllcixcbiAgICogYW5kIHdpdGggR1BVIGFjY2VsZXJhdGlvbiByZXF1aXJlcyB0aGUgcHJldmlvdXMgbGF5ZXJzIGNvbnRlbnQgdG8gYmUgcmFzdGVyaXplZC5cbiAgICogSW4gY29tYmluYXRpb24gd2l0aCB0cmFuc2xhdGUzZCBmcm9tIGZsb2F0aW5nLXZ1ZSwgaXQgbWFrZXMgQ2hyb21pdW0gdG8gZmlyc3QgcmVuZGVyIGFuZCByYXN0ZXJpemUgdGhlIHBvcG92ZXJcbiAgICogYW5kIHRoZW4gYXBwbHkgc2NhbGluZywgd2hpY2ggcmVzdWx0cyBpbiBhIGJsdXJyeSBwb3BvdmVyLlxuICAgKi9cbiAgYm94LXNoYWRvdzogMCAxcHggMTBweCB2YXIoLS1jb2xvci1ib3gtc2hhZG93KTtcbiAgYm9yZGVyLXJhZGl1czogdmFyKC0tYm9yZGVyLXJhZGl1cy1sYXJnZSk7XG59XG4uX25jUG9wb3Zlcl9oZHk0NV8yMC52LXBvcHBlci0tdGhlbWUtbmMtcG9wb3Zlci04LnYtcG9wcGVyX19wb3BwZXIgLnYtcG9wcGVyX19pbm5lciB7XG4gIHBhZGRpbmc6IDA7XG4gIGNvbG9yOiB2YXIoLS1jb2xvci1tYWluLXRleHQpO1xuICBib3JkZXItcmFkaXVzOiB2YXIoLS1ib3JkZXItcmFkaXVzLWxhcmdlKTtcbiAgb3ZlcmZsb3c6IGhpZGRlbjtcbiAgYmFja2dyb3VuZDogdmFyKC0tY29sb3ItbWFpbi1iYWNrZ3JvdW5kKTtcbn1cbi5fbmNQb3BvdmVyX2hkeTQ1XzIwLnYtcG9wcGVyLS10aGVtZS1uYy1wb3BvdmVyLTgudi1wb3BwZXJfX3BvcHBlciAudi1wb3BwZXJfX2Fycm93LWNvbnRhaW5lciB7XG4gIHBvc2l0aW9uOiBhYnNvbHV0ZTtcbiAgei1pbmRleDogMTtcbiAgd2lkdGg6IDA7XG4gIGhlaWdodDogMDtcbiAgYm9yZGVyLXN0eWxlOiBzb2xpZDtcbiAgYm9yZGVyLWNvbG9yOiB0cmFuc3BhcmVudDtcbiAgYm9yZGVyLXdpZHRoOiAxMHB4O1xufVxuLl9uY1BvcG92ZXJfaGR5NDVfMjAudi1wb3BwZXItLXRoZW1lLW5jLXBvcG92ZXItOC52LXBvcHBlcl9fcG9wcGVyW2RhdGEtcG9wcGVyLXBsYWNlbWVudF49dG9wXSAudi1wb3BwZXJfX2Fycm93LWNvbnRhaW5lciB7XG4gIGJvdHRvbTogLTlweDtcbiAgLyogc3R5bGVsaW50LWRpc2FibGUtbmV4dC1saW5lIGNzc3Rvb2xzL3VzZS1sb2dpY2FsICovIC8qIHVwc3RyZWFtIGxvZ2ljICovXG4gIGJvcmRlci1ib3R0b20td2lkdGg6IDA7XG4gIC8qIHN0eWxlbGludC1kaXNhYmxlLW5leHQtbGluZSBjc3N0b29scy91c2UtbG9naWNhbCAqLyAvKiB1cHN0cmVhbSBsb2dpYyAqL1xuICBib3JkZXItdG9wLWNvbG9yOiB2YXIoLS1jb2xvci1tYWluLWJhY2tncm91bmQpO1xufVxuLl9uY1BvcG92ZXJfaGR5NDVfMjAudi1wb3BwZXItLXRoZW1lLW5jLXBvcG92ZXItOC52LXBvcHBlcl9fcG9wcGVyW2RhdGEtcG9wcGVyLXBsYWNlbWVudF49Ym90dG9tXSAudi1wb3BwZXJfX2Fycm93LWNvbnRhaW5lciB7XG4gIHRvcDogLTlweDtcbiAgLyogc3R5bGVsaW50LWRpc2FibGUtbmV4dC1saW5lIGNzc3Rvb2xzL3VzZS1sb2dpY2FsICovIC8qIHVwc3RyZWFtIGxvZ2ljICovXG4gIGJvcmRlci10b3Atd2lkdGg6IDA7XG4gIC8qIHN0eWxlbGludC1kaXNhYmxlLW5leHQtbGluZSBjc3N0b29scy91c2UtbG9naWNhbCAqLyAvKiB1cHN0cmVhbSBsb2dpYyAqL1xuICBib3JkZXItYm90dG9tLWNvbG9yOiB2YXIoLS1jb2xvci1tYWluLWJhY2tncm91bmQpO1xufVxuLl9uY1BvcG92ZXJfaGR5NDVfMjAudi1wb3BwZXItLXRoZW1lLW5jLXBvcG92ZXItOC52LXBvcHBlcl9fcG9wcGVyW2RhdGEtcG9wcGVyLXBsYWNlbWVudF49cmlnaHRdIC52LXBvcHBlcl9fYXJyb3ctY29udGFpbmVyIHtcbiAgLyogc3R5bGVsaW50LWRpc2FibGUtbmV4dC1saW5lIGNzc3Rvb2xzL3VzZS1sb2dpY2FsICovIC8qIHVwc3RyZWFtIGxvZ2ljICovXG4gIGxlZnQ6IC05cHg7XG4gIC8qIHN0eWxlbGludC1kaXNhYmxlLW5leHQtbGluZSBjc3N0b29scy91c2UtbG9naWNhbCAqLyAvKiB1cHN0cmVhbSBsb2dpYyAqL1xuICBib3JkZXItbGVmdC13aWR0aDogMDtcbiAgLyogc3R5bGVsaW50LWRpc2FibGUtbmV4dC1saW5lIGNzc3Rvb2xzL3VzZS1sb2dpY2FsICovIC8qIHVwc3RyZWFtIGxvZ2ljICovXG4gIGJvcmRlci1yaWdodC1jb2xvcjogdmFyKC0tY29sb3ItbWFpbi1iYWNrZ3JvdW5kKTtcbn1cbi5fbmNQb3BvdmVyX2hkeTQ1XzIwLnYtcG9wcGVyLS10aGVtZS1uYy1wb3BvdmVyLTgudi1wb3BwZXJfX3BvcHBlcltkYXRhLXBvcHBlci1wbGFjZW1lbnRePWxlZnRdIC52LXBvcHBlcl9fYXJyb3ctY29udGFpbmVyIHtcbiAgLyogc3R5bGVsaW50LWRpc2FibGUtbmV4dC1saW5lIGNzc3Rvb2xzL3VzZS1sb2dpY2FsICovIC8qIHVwc3RyZWFtIGxvZ2ljICovXG4gIHJpZ2h0OiAtOXB4O1xuICAvKiBzdHlsZWxpbnQtZGlzYWJsZS1uZXh0LWxpbmUgY3NzdG9vbHMvdXNlLWxvZ2ljYWwgKi8gLyogdXBzdHJlYW0gbG9naWMgKi9cbiAgYm9yZGVyLXJpZ2h0LXdpZHRoOiAwO1xuICAvKiBzdHlsZWxpbnQtZGlzYWJsZS1uZXh0LWxpbmUgY3NzdG9vbHMvdXNlLWxvZ2ljYWwgKi8gLyogdXBzdHJlYW0gbG9naWMgKi9cbiAgYm9yZGVyLWxlZnQtY29sb3I6IHZhcigtLWNvbG9yLW1haW4tYmFja2dyb3VuZCk7XG59XG4uX25jUG9wb3Zlcl9oZHk0NV8yMC52LXBvcHBlci0tdGhlbWUtbmMtcG9wb3Zlci04LnYtcG9wcGVyX19wb3BwZXJbYXJpYS1oaWRkZW49dHJ1ZV0ge1xuICB2aXNpYmlsaXR5OiBoaWRkZW47XG4gIHRyYW5zaXRpb246IG9wYWNpdHkgdmFyKC0tYW5pbWF0aW9uLXF1aWNrKSwgdmlzaWJpbGl0eSB2YXIoLS1hbmltYXRpb24tcXVpY2spO1xuICBvcGFjaXR5OiAwO1xufVxuLl9uY1BvcG92ZXJfaGR5NDVfMjAudi1wb3BwZXItLXRoZW1lLW5jLXBvcG92ZXItOC52LXBvcHBlcl9fcG9wcGVyW2FyaWEtaGlkZGVuPWZhbHNlXSB7XG4gIHZpc2liaWxpdHk6IHZpc2libGU7XG4gIHRyYW5zaXRpb246IG9wYWNpdHkgdmFyKC0tYW5pbWF0aW9uLXF1aWNrKTtcbiAgb3BhY2l0eTogMTtcbn0iXSwic291cmNlUm9vdCI6IiJ9 */</style><style>/**
* SPDX-FileCopyrightText: 2019 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/**
* SPDX-FileCopyrightText: 2021 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/*
* Ensure proper alignment of the vue material icons
*/
.material-design-icon[data-v-f656e861] {
display: flex;
align-self: center;
justify-self: center;
align-items: center;
justify-content: center;
}
.notecard[data-v-f656e861] {
--note-card-icon-size: 20px;
--note-card-padding: calc(2 * var(--default-grid-baseline));
color: var(--color-main-text) !important;
background-color: var(--note-background) !important;
border-inline-start: var(--default-grid-baseline) solid var(--note-theme);
border-radius: var(--border-radius);
margin: 1rem 0;
padding: var(--note-card-padding);
display: flex;
flex-direction: row;
gap: var(--note-card-padding);
}
.notecard__heading[data-v-f656e861] {
font-size: var(--note-card-icon-size);
font-weight: 600;
}
.notecard__icon--heading[data-v-f656e861] {
font-size: var(--note-card-icon-size);
margin-block: calc((1lh - 1em) / 2) auto;
}
.notecard--success[data-v-f656e861] {
--note-background: var(--color-success);
--note-theme: var(--color-success-text, var(--color-success));
}
.notecard--info[data-v-f656e861] {
--note-background: var(--color-info);
--note-theme: var(--color-info-text, var(--color-info));
}
.notecard--error[data-v-f656e861] {
--note-background: var(--color-error);
--note-theme: var(--color-error-text, var(--color-error));
}
.notecard--warning[data-v-f656e861] {
--note-background: var(--color-warning);
--note-theme: var(--color-warning-text, var(--color-warning));
}
.notecard--legacy.notecard--error[data-v-f656e861] {
--note-background: rgba(var(--color-error-rgb), 0.1);
}
.notecard--legacy.notecard--info[data-v-f656e861] {
--note-background: rgba(var(--color-info-rgb), 0.1);
}
.notecard--legacy.notecard--success[data-v-f656e861] {
--note-background: rgba(var(--color-success-rgb), 0.1);
}
.notecard--legacy.notecard--warning[data-v-f656e861] {
--note-background: rgba(var(--color-warning-rgb), 0.1);
}
/*# sourceMappingURL=data:application/json;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIndlYnBhY2s6Ly8uL25vZGVfbW9kdWxlcy9AbmV4dGNsb3VkL3Z1ZS9kaXN0L2Fzc2V0cy9OY05vdGVDYXJkLUN3TlhaNHZWLmNzcyJdLCJuYW1lcyI6W10sIm1hcHBpbmdzIjoiQUFBQTs7O0VBR0U7QUFDRjs7O0VBR0U7QUFDRjs7Q0FFQztBQUNEO0VBQ0UsYUFBYTtFQUNiLGtCQUFrQjtFQUNsQixvQkFBb0I7RUFDcEIsbUJBQW1CO0VBQ25CLHVCQUF1QjtBQUN6QjtBQUNBO0VBQ0UsMkJBQTJCO0VBQzNCLDJEQUEyRDtFQUMzRCx3Q0FBd0M7RUFDeEMsbURBQW1EO0VBQ25ELHlFQUF5RTtFQUN6RSxtQ0FBbUM7RUFDbkMsY0FBYztFQUNkLGlDQUFpQztFQUNqQyxhQUFhO0VBQ2IsbUJBQW1CO0VBQ25CLDZCQUE2QjtBQUMvQjtBQUNBO0VBQ0UscUNBQXFDO0VBQ3JDLGdCQUFnQjtBQUNsQjtBQUNBO0VBQ0UscUNBQXFDO0VBQ3JDLHdDQUF3QztBQUMxQztBQUNBO0VBQ0UsdUNBQXVDO0VBQ3ZDLDZEQUE2RDtBQUMvRDtBQUNBO0VBQ0Usb0NBQW9DO0VBQ3BDLHVEQUF1RDtBQUN6RDtBQUNBO0VBQ0UscUNBQXFDO0VBQ3JDLHlEQUF5RDtBQUMzRDtBQUNBO0VBQ0UsdUNBQXVDO0VBQ3ZDLDZEQUE2RDtBQUMvRDtBQUNBO0VBQ0Usb0RBQW9EO0FBQ3REO0FBQ0E7RUFDRSxtREFBbUQ7QUFDckQ7QUFDQTtFQUNFLHNEQUFzRDtBQUN4RDtBQUNBO0VBQ0Usc0RBQXNEO0FBQ3hEIiwic291cmNlc0NvbnRlbnQiOlsiLyoqXG4gKiBTUERYLUZpbGVDb3B5cmlnaHRUZXh0OiAyMDE5IE5leHRjbG91ZCBHbWJIIGFuZCBOZXh0Y2xvdWQgY29udHJpYnV0b3JzXG4gKiBTUERYLUxpY2Vuc2UtSWRlbnRpZmllcjogQUdQTC0zLjAtb3ItbGF0ZXJcbiAqL1xuLyoqXG4gKiBTUERYLUZpbGVDb3B5cmlnaHRUZXh0OiAyMDIxIE5leHRjbG91ZCBHbWJIIGFuZCBOZXh0Y2xvdWQgY29udHJpYnV0b3JzXG4gKiBTUERYLUxpY2Vuc2UtSWRlbnRpZmllcjogQUdQTC0zLjAtb3ItbGF0ZXJcbiAqL1xuLypcbiogRW5zdXJlIHByb3BlciBhbGlnbm1lbnQgb2YgdGhlIHZ1ZSBtYXRlcmlhbCBpY29uc1xuKi9cbi5tYXRlcmlhbC1kZXNpZ24taWNvbltkYXRhLXYtZjY1NmU4NjFdIHtcbiAgZGlzcGxheTogZmxleDtcbiAgYWxpZ24tc2VsZjogY2VudGVyO1xuICBqdXN0aWZ5LXNlbGY6IGNlbnRlcjtcbiAgYWxpZ24taXRlbXM6IGNlbnRlcjtcbiAganVzdGlmeS1jb250ZW50OiBjZW50ZXI7XG59XG4ubm90ZWNhcmRbZGF0YS12LWY2NTZlODYxXSB7XG4gIC0tbm90ZS1jYXJkLWljb24tc2l6ZTogMjBweDtcbiAgLS1ub3RlLWNhcmQtcGFkZGluZzogY2FsYygyICogdmFyKC0tZGVmYXVsdC1ncmlkLWJhc2VsaW5lKSk7XG4gIGNvbG9yOiB2YXIoLS1jb2xvci1tYWluLXRleHQpICFpbXBvcnRhbnQ7XG4gIGJhY2tncm91bmQtY29sb3I6IHZhcigtLW5vdGUtYmFja2dyb3VuZCkgIWltcG9ydGFudDtcbiAgYm9yZGVyLWlubGluZS1zdGFydDogdmFyKC0tZGVmYXVsdC1ncmlkLWJhc2VsaW5lKSBzb2xpZCB2YXIoLS1ub3RlLXRoZW1lKTtcbiAgYm9yZGVyLXJhZGl1czogdmFyKC0tYm9yZGVyLXJhZGl1cyk7XG4gIG1hcmdpbjogMXJlbSAwO1xuICBwYWRkaW5nOiB2YXIoLS1ub3RlLWNhcmQtcGFkZGluZyk7XG4gIGRpc3BsYXk6IGZsZXg7XG4gIGZsZXgtZGlyZWN0aW9uOiByb3c7XG4gIGdhcDogdmFyKC0tbm90ZS1jYXJkLXBhZGRpbmcpO1xufVxuLm5vdGVjYXJkX19oZWFkaW5nW2RhdGEtdi1mNjU2ZTg2MV0ge1xuICBmb250LXNpemU6IHZhcigtLW5vdGUtY2FyZC1pY29uLXNpemUpO1xuICBmb250LXdlaWdodDogNjAwO1xufVxuLm5vdGVjYXJkX19pY29uLS1oZWFkaW5nW2RhdGEtdi1mNjU2ZTg2MV0ge1xuICBmb250LXNpemU6IHZhcigtLW5vdGUtY2FyZC1pY29uLXNpemUpO1xuICBtYXJnaW4tYmxvY2s6IGNhbGMoKDFsaCAtIDFlbSkgLyAyKSBhdXRvO1xufVxuLm5vdGVjYXJkLS1zdWNjZXNzW2RhdGEtdi1mNjU2ZTg2MV0ge1xuICAtLW5vdGUtYmFja2dyb3VuZDogdmFyKC0tY29sb3Itc3VjY2Vzcyk7XG4gIC0tbm90ZS10aGVtZTogdmFyKC0tY29sb3Itc3VjY2Vzcy10ZXh0LCB2YXIoLS1jb2xvci1zdWNjZXNzKSk7XG59XG4ubm90ZWNhcmQtLWluZm9bZGF0YS12LWY2NTZlODYxXSB7XG4gIC0tbm90ZS1iYWNrZ3JvdW5kOiB2YXIoLS1jb2xvci1pbmZvKTtcbiAgLS1ub3RlLXRoZW1lOiB2YXIoLS1jb2xvci1pbmZvLXRleHQsIHZhcigtLWNvbG9yLWluZm8pKTtcbn1cbi5ub3RlY2FyZC0tZXJyb3JbZGF0YS12LWY2NTZlODYxXSB7XG4gIC0tbm90ZS1iYWNrZ3JvdW5kOiB2YXIoLS1jb2xvci1lcnJvcik7XG4gIC0tbm90ZS10aGVtZTogdmFyKC0tY29sb3ItZXJyb3ItdGV4dCwgdmFyKC0tY29sb3ItZXJyb3IpKTtcbn1cbi5ub3RlY2FyZC0td2FybmluZ1tkYXRhLXYtZjY1NmU4NjFdIHtcbiAgLS1ub3RlLWJhY2tncm91bmQ6IHZhcigtLWNvbG9yLXdhcm5pbmcpO1xuICAtLW5vdGUtdGhlbWU6IHZhcigtLWNvbG9yLXdhcm5pbmctdGV4dCwgdmFyKC0tY29sb3Itd2FybmluZykpO1xufVxuLm5vdGVjYXJkLS1sZWdhY3kubm90ZWNhcmQtLWVycm9yW2RhdGEtdi1mNjU2ZTg2MV0ge1xuICAtLW5vdGUtYmFja2dyb3VuZDogcmdiYSh2YXIoLS1jb2xvci1lcnJvci1yZ2IpLCAwLjEpO1xufVxuLm5vdGVjYXJkLS1sZWdhY3kubm90ZWNhcmQtLWluZm9bZGF0YS12LWY2NTZlODYxXSB7XG4gIC0tbm90ZS1iYWNrZ3JvdW5kOiByZ2JhKHZhcigtLWNvbG9yLWluZm8tcmdiKSwgMC4xKTtcbn1cbi5ub3RlY2FyZC0tbGVnYWN5Lm5vdGVjYXJkLS1zdWNjZXNzW2RhdGEtdi1mNjU2ZTg2MV0ge1xuICAtLW5vdGUtYmFja2dyb3VuZDogcmdiYSh2YXIoLS1jb2xvci1zdWNjZXNzLXJnYiksIDAuMSk7XG59XG4ubm90ZWNhcmQtLWxlZ2FjeS5ub3RlY2FyZC0td2FybmluZ1tkYXRhLXYtZjY1NmU4NjFdIHtcbiAgLS1ub3RlLWJhY2tncm91bmQ6IHJnYmEodmFyKC0tY29sb3Itd2FybmluZy1yZ2IpLCAwLjEpO1xufSJdLCJzb3VyY2VSb290IjoiIn0= */</style><style>/**
* SPDX-FileCopyrightText: 2019 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/**
* SPDX-FileCopyrightText: 2021 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/*
* Ensure proper alignment of the vue material icons
*/
.material-design-icon[data-v-5acba4dc] {
display: flex;
align-self: center;
justify-self: center;
align-items: center;
justify-content: center;
}
[data-v-5acba4dc] .password-field__input--secure-text {
-webkit-text-security: disc;
}
/*# sourceMappingURL=data:application/json;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIndlYnBhY2s6Ly8uL25vZGVfbW9kdWxlcy9AbmV4dGNsb3VkL3Z1ZS9kaXN0L2Fzc2V0cy9OY1Bhc3N3b3JkRmllbGQtQ2lOX3BoQVEuY3NzIl0sIm5hbWVzIjpbXSwibWFwcGluZ3MiOiJBQUFBOzs7RUFHRTtBQUNGOzs7RUFHRTtBQUNGOztDQUVDO0FBQ0Q7RUFDRSxhQUFhO0VBQ2Isa0JBQWtCO0VBQ2xCLG9CQUFvQjtFQUNwQixtQkFBbUI7RUFDbkIsdUJBQXVCO0FBQ3pCO0FBQ0E7RUFDRSwyQkFBMkI7QUFDN0IiLCJzb3VyY2VzQ29udGVudCI6WyIvKipcbiAqIFNQRFgtRmlsZUNvcHlyaWdodFRleHQ6IDIwMTkgTmV4dGNsb3VkIEdtYkggYW5kIE5leHRjbG91ZCBjb250cmlidXRvcnNcbiAqIFNQRFgtTGljZW5zZS1JZGVudGlmaWVyOiBBR1BMLTMuMC1vci1sYXRlclxuICovXG4vKipcbiAqIFNQRFgtRmlsZUNvcHlyaWdodFRleHQ6IDIwMjEgTmV4dGNsb3VkIEdtYkggYW5kIE5leHRjbG91ZCBjb250cmlidXRvcnNcbiAqIFNQRFgtTGljZW5zZS1JZGVudGlmaWVyOiBBR1BMLTMuMC1vci1sYXRlclxuICovXG4vKlxuKiBFbnN1cmUgcHJvcGVyIGFsaWdubWVudCBvZiB0aGUgdnVlIG1hdGVyaWFsIGljb25zXG4qL1xuLm1hdGVyaWFsLWRlc2lnbi1pY29uW2RhdGEtdi01YWNiYTRkY10ge1xuICBkaXNwbGF5OiBmbGV4O1xuICBhbGlnbi1zZWxmOiBjZW50ZXI7XG4gIGp1c3RpZnktc2VsZjogY2VudGVyO1xuICBhbGlnbi1pdGVtczogY2VudGVyO1xuICBqdXN0aWZ5LWNvbnRlbnQ6IGNlbnRlcjtcbn1cbltkYXRhLXYtNWFjYmE0ZGNdIC5wYXNzd29yZC1maWVsZF9faW5wdXQtLXNlY3VyZS10ZXh0IHtcbiAgLXdlYmtpdC10ZXh0LXNlY3VyaXR5OiBkaXNjO1xufSJdLCJzb3VyY2VSb290IjoiIn0= */</style><style>/**
* SPDX-FileCopyrightText: 2019 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/**
* SPDX-FileCopyrightText: 2021 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/*
* Ensure proper alignment of the vue material icons
*/
.material-design-icon[data-v-ab8d7671] {
display: flex;
align-self: center;
justify-self: center;
align-items: center;
justify-content: center;
}

/*!
* SPDX-FileCopyrightText: 2025 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/**
* Similar as inputBorder but without active styles.
*/
/**
* Create a consistent border for an input element.
* With Nextcloud 32+ there is no real border anymore but we use a box-shadow.
*/
.input-field[data-v-ab8d7671] {
--input-border-color: var(--color-border-maxcontrast);
--input-border-radius: var(--border-radius-element);
--input-padding-start: var(--border-radius-large);
--input-padding-end: var(--border-radius-large);
position: relative;
width: 100%;
margin-block-start: 6px;
}
.input-field--disabled[data-v-ab8d7671] {
opacity: 0.4;
filter: saturate(0.4);
}
.input-field--label-outside[data-v-ab8d7671] {
margin-block-start: 0;
}
.input-field--leading-icon[data-v-ab8d7671] {
--input-padding-start: calc(var(--default-clickable-area) - var(--default-grid-baseline));
}
.input-field--trailing-icon[data-v-ab8d7671] {
--input-padding-end: calc(var(--default-clickable-area) - var(--default-grid-baseline));
}
.input-field--pill[data-v-ab8d7671] {
--input-border-radius: var(--border-radius-pill);
}
.input-field__main-wrapper[data-v-ab8d7671] {
height: var(--default-clickable-area);
padding: var(--border-width-input-focused, 2px);
position: relative;
}
.input-field__input[data-v-ab8d7671] {
--input-border-box-shadow-light: 0 -1px var(--input-border-color),
  0 0 0 1px color-mix(in srgb, var(--input-border-color), 65% transparent);
--input-border-box-shadow-dark: 0 1px var(--input-border-color),
  0 0 0 1px color-mix(in srgb, var(--input-border-color), 65% transparent);
--input-border-box-shadow: var(--input-border-box-shadow-light);
border: none;
border-radius: var(--border-radius-element);
box-shadow: var(--input-border-box-shadow);
}
.input-field__input[data-v-ab8d7671]:hover:not([disabled]) {
box-shadow: 0 0 0 1px var(--input-border-color);
}
@media (prefers-color-scheme: dark) {
.input-field__input[data-v-ab8d7671] {
--input-border-box-shadow: var(--input-border-box-shadow-dark);
}
}
[data-theme-dark] .input-field__input[data-v-ab8d7671] {
--input-border-box-shadow: var(--input-border-box-shadow-dark);
}
[data-theme-light] .input-field__input[data-v-ab8d7671] {
--input-border-box-shadow: var(--input-border-box-shadow-light);
}
.input-field--legacy .input-field__input[data-v-ab8d7671] {
box-shadow: 0 0 0 1px var(--input-border-color);
}
.input-field--legacy .input-field__input[data-v-ab8d7671]:hover:not([disabled]) {
box-shadow: 0 0 0 2px var(--input-border-color);
}
.input-field__input[data-v-ab8d7671]:focus-within:not([disabled]), .input-field__input[data-v-ab8d7671]:active:not([disabled]) {
box-shadow: 0 0 0 2px var(--input-border-color), 0 0 0 4px var(--color-main-background) !important;
}
.input-field__input[data-v-ab8d7671] {
background-color: var(--color-main-background);
color: var(--color-main-text);
border-radius: var(--input-border-radius);
cursor: pointer;
-webkit-appearance: textfield !important;
-moz-appearance: textfield !important;
appearance: textfield !important;
font-size: var(--default-font-size);
text-overflow: ellipsis;
padding-block: 0;
padding-inline: var(--input-padding-start) var(--input-padding-end);
height: 100% !important;
min-height: unset;
width: 100%;
}
.input-field__input[data-v-ab8d7671]::placeholder {
color: var(--color-text-maxcontrast);
}
.input-field__input[data-v-ab8d7671]::-webkit-search-cancel-button {
display: none;
}
.input-field__input[data-v-ab8d7671]::-webkit-search-decoration, .input-field__input[data-v-ab8d7671]::-webkit-search-results-button, .input-field__input[data-v-ab8d7671]::-webkit-search-results-decoration, .input-field__input[data-v-ab8d7671]::-ms-clear {
display: none;
}
.input-field__input[data-v-ab8d7671]:active:not([disabled]), .input-field__input[data-v-ab8d7671]:focus:not([disabled]) {
--input-border-color: var(--color-main-text);
}
.input-field__input:focus + .input-field__label[data-v-ab8d7671], .input-field__input:hover:not(:placeholder-shown) + .input-field__label[data-v-ab8d7671] {
color: var(--color-main-text);
}
.input-field__input[data-v-ab8d7671]:focus {
cursor: text;
}
.input-field__input[data-v-ab8d7671]:disabled {
cursor: default;
}
.input-field__input[data-v-ab8d7671]:focus-visible {
box-shadow: unset !important;
}
.input-field__input--success[data-v-ab8d7671] {
border-color: var(--color-border-success, var(--color-success)) !important;
}
.input-field__input--success[data-v-ab8d7671]:focus-visible {
box-shadow: rgb(248, 250, 252) 0px 0px 0px 2px, var(--color-primary-element) 0px 0px 0px 4px, rgba(0, 0, 0, 0.05) 0px 1px 2px 0px;
}
.input-field__input--error[data-v-ab8d7671], .input-field__input[data-v-ab8d7671]:user-invalid {
border-color: var(--color-border-error, var(--color-error)) !important;
}
.input-field__input--error[data-v-ab8d7671]:focus-visible, .input-field__input[data-v-ab8d7671]:user-invalid:focus-visible {
box-shadow: rgb(248, 250, 252) 0px 0px 0px 2px, var(--color-primary-element) 0px 0px 0px 4px, rgba(0, 0, 0, 0.05) 0px 1px 2px 0px;
}
.input-field:not(.input-field--label-outside) .input-field__input[data-v-ab8d7671]:not(:focus)::placeholder {
opacity: 0;
}
.input-field__label[data-v-ab8d7671] {
--input-label-font-size: var(--default-font-size);
position: absolute;
margin-inline: var(--input-padding-start) var(--input-padding-end);
max-width: fit-content;
font-size: var(--input-label-font-size);
inset-block-start: calc((var(--default-clickable-area) - 1lh) / 2);
inset-inline: var(--border-width-input-focused, 2px);
color: var(--color-text-maxcontrast);
white-space: nowrap;
overflow: hidden;
text-overflow: ellipsis;
pointer-events: none;
transition: height var(--animation-quick), inset-block-start var(--animation-quick), font-size var(--animation-quick), color var(--animation-quick), background-color var(--animation-quick) var(--animation-slow);
}
.input-field__input:focus + .input-field__label[data-v-ab8d7671], .input-field__input:not(:placeholder-shown) + .input-field__label[data-v-ab8d7671] {
--input-label-font-size: 13px;
line-height: 1.5;
inset-block-start: calc(-1.5 * var(--input-label-font-size) / 2);
font-weight: 500;
border-radius: var(--default-grid-baseline) var(--default-grid-baseline) 0 0;
background-color: var(--color-main-background);
padding-inline: var(--default-grid-baseline);
margin-inline: calc(var(--input-padding-start) - var(--default-grid-baseline)) calc(var(--input-padding-end) - var(--default-grid-baseline));
transition: height var(--animation-quick), inset-block-start var(--animation-quick), font-size var(--animation-quick), color var(--animation-quick);
}
.input-field__icon[data-v-ab8d7671] {
position: absolute;
height: var(--default-clickable-area);
width: var(--default-clickable-area);
display: flex;
align-items: center;
justify-content: center;
opacity: 0.7;
inset-block-end: 0;
}
.input-field__icon--leading[data-v-ab8d7671] {
inset-inline-start: 0px;
}
.input-field__icon--trailing[data-v-ab8d7671] {
inset-inline-end: 0px;
}
.input-field__trailing-button[data-v-ab8d7671] {
--button-size: calc(var(--default-clickable-area) - 2 * var(--border-width-input-focused, 2px)) !important;
--button-radius: calc(var(--input-border-radius) - var(--border-width-input-focused, 2px));
}
.input-field__trailing-button.button-vue[data-v-ab8d7671] {
position: absolute;
top: var(--border-width-input-focused, 2px);
inset-inline-end: var(--border-width-input-focused, 2px);
}
.input-field__trailing-button.button-vue[data-v-ab8d7671]:focus-visible {
box-shadow: none !important;
}
.input-field__helper-text-message[data-v-ab8d7671] {
padding-block: 4px;
padding-inline: var(--border-radius-large);
display: flex;
align-items: center;
color: var(--color-text-maxcontrast);
}
.input-field__helper-text-message__icon[data-v-ab8d7671] {
margin-inline-end: 8px;
}
.input-field__helper-text-message--error[data-v-ab8d7671] {
color: var(--color-text-error, var(--color-error));
}
.input-field--error .input-field__input[data-v-ab8d7671], .input-field__input[data-v-ab8d7671]:user-invalid {
--input-border-color: var(--color-border-error, var(--color-error)) !important;
}
.input-field--error .input-field__input[data-v-ab8d7671]:focus-visible, .input-field__input[data-v-ab8d7671]:user-invalid:focus-visible {
box-shadow: rgb(248, 250, 252) 0px 0px 0px 2px, var(--color-primary-element) 0px 0px 0px 4px, rgba(0, 0, 0, 0.05) 0px 1px 2px 0px;
}
.input-field--success .input-field__input[data-v-ab8d7671] {
--input-border-color: var(--color-border-success, var(--color-success)) !important;
}
.input-field--success .input-field__input[data-v-ab8d7671]:focus-visible {
box-shadow: rgb(248, 250, 252) 0px 0px 0px 2px, var(--color-primary-element) 0px 0px 0px 4px, rgba(0, 0, 0, 0.05) 0px 1px 2px 0px;
}
/*# sourceMappingURL=data:application/json;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIndlYnBhY2s6Ly8uL25vZGVfbW9kdWxlcy9AbmV4dGNsb3VkL3Z1ZS9kaXN0L2Fzc2V0cy9OY0lucHV0RmllbGQtRERKNldfMW8uY3NzIl0sIm5hbWVzIjpbXSwibWFwcGluZ3MiOiJBQUFBOzs7RUFHRTtBQUNGOzs7RUFHRTtBQUNGOztDQUVDO0FBQ0Q7RUFDRSxhQUFhO0VBQ2Isa0JBQWtCO0VBQ2xCLG9CQUFvQjtFQUNwQixtQkFBbUI7RUFDbkIsdUJBQXVCO0FBQ3pCOztBQUVBOzs7RUFHRTtBQUNGOztFQUVFO0FBQ0Y7OztFQUdFO0FBQ0Y7RUFDRSxxREFBcUQ7RUFDckQsbURBQW1EO0VBQ25ELGlEQUFpRDtFQUNqRCwrQ0FBK0M7RUFDL0Msa0JBQWtCO0VBQ2xCLFdBQVc7RUFDWCx1QkFBdUI7QUFDekI7QUFDQTtFQUNFLFlBQVk7RUFDWixxQkFBcUI7QUFDdkI7QUFDQTtFQUNFLHFCQUFxQjtBQUN2QjtBQUNBO0VBQ0UseUZBQXlGO0FBQzNGO0FBQ0E7RUFDRSx1RkFBdUY7QUFDekY7QUFDQTtFQUNFLGdEQUFnRDtBQUNsRDtBQUNBO0VBQ0UscUNBQXFDO0VBQ3JDLCtDQUErQztFQUMvQyxrQkFBa0I7QUFDcEI7QUFDQTtFQUNFOzJFQUN5RTtFQUN6RTsyRUFDeUU7RUFDekUsK0RBQStEO0VBQy9ELFlBQVk7RUFDWiwyQ0FBMkM7RUFDM0MsMENBQTBDO0FBQzVDO0FBQ0E7RUFDRSwrQ0FBK0M7QUFDakQ7QUFDQTtBQUNBO0lBQ0ksOERBQThEO0FBQ2xFO0FBQ0E7QUFDQTtFQUNFLDhEQUE4RDtBQUNoRTtBQUNBO0VBQ0UsK0RBQStEO0FBQ2pFO0FBQ0E7RUFDRSwrQ0FBK0M7QUFDakQ7QUFDQTtFQUNFLCtDQUErQztBQUNqRDtBQUNBO0VBQ0Usa0dBQWtHO0FBQ3BHO0FBQ0E7RUFDRSw4Q0FBOEM7RUFDOUMsNkJBQTZCO0VBQzdCLHlDQUF5QztFQUN6QyxlQUFlO0VBQ2Ysd0NBQXdDO0VBQ3hDLHFDQUFxQztFQUNyQyxnQ0FBZ0M7RUFDaEMsbUNBQW1DO0VBQ25DLHVCQUF1QjtFQUN2QixnQkFBZ0I7RUFDaEIsbUVBQW1FO0VBQ25FLHVCQUF1QjtFQUN2QixpQkFBaUI7RUFDakIsV0FBVztBQUNiO0FBQ0E7RUFDRSxvQ0FBb0M7QUFDdEM7QUFDQTtFQUNFLGFBQWE7QUFDZjtBQUNBO0VBQ0UsYUFBYTtBQUNmO0FBQ0E7RUFDRSw0Q0FBNEM7QUFDOUM7QUFDQTtFQUNFLDZCQUE2QjtBQUMvQjtBQUNBO0VBQ0UsWUFBWTtBQUNkO0FBQ0E7RUFDRSxlQUFlO0FBQ2pCO0FBQ0E7RUFDRSw0QkFBNEI7QUFDOUI7QUFDQTtFQUNFLDBFQUEwRTtBQUM1RTtBQUNBO0VBQ0UsaUlBQWlJO0FBQ25JO0FBQ0E7RUFDRSxzRUFBc0U7QUFDeEU7QUFDQTtFQUNFLGlJQUFpSTtBQUNuSTtBQUNBO0VBQ0UsVUFBVTtBQUNaO0FBQ0E7RUFDRSxpREFBaUQ7RUFDakQsa0JBQWtCO0VBQ2xCLGtFQUFrRTtFQUNsRSxzQkFBc0I7RUFDdEIsdUNBQXVDO0VBQ3ZDLGtFQUFrRTtFQUNsRSxvREFBb0Q7RUFDcEQsb0NBQW9DO0VBQ3BDLG1CQUFtQjtFQUNuQixnQkFBZ0I7RUFDaEIsdUJBQXVCO0VBQ3ZCLG9CQUFvQjtFQUNwQixrTkFBa047QUFDcE47QUFDQTtFQUNFLDZCQUE2QjtFQUM3QixnQkFBZ0I7RUFDaEIsZ0VBQWdFO0VBQ2hFLGdCQUFnQjtFQUNoQiw0RUFBNEU7RUFDNUUsOENBQThDO0VBQzlDLDRDQUE0QztFQUM1Qyw0SUFBNEk7RUFDNUksbUpBQW1KO0FBQ3JKO0FBQ0E7RUFDRSxrQkFBa0I7RUFDbEIscUNBQXFDO0VBQ3JDLG9DQUFvQztFQUNwQyxhQUFhO0VBQ2IsbUJBQW1CO0VBQ25CLHVCQUF1QjtFQUN2QixZQUFZO0VBQ1osa0JBQWtCO0FBQ3BCO0FBQ0E7RUFDRSx1QkFBdUI7QUFDekI7QUFDQTtFQUNFLHFCQUFxQjtBQUN2QjtBQUNBO0VBQ0UsMEdBQTBHO0VBQzFHLDBGQUEwRjtBQUM1RjtBQUNBO0VBQ0Usa0JBQWtCO0VBQ2xCLDJDQUEyQztFQUMzQyx3REFBd0Q7QUFDMUQ7QUFDQTtFQUNFLDJCQUEyQjtBQUM3QjtBQUNBO0VBQ0Usa0JBQWtCO0VBQ2xCLDBDQUEwQztFQUMxQyxhQUFhO0VBQ2IsbUJBQW1CO0VBQ25CLG9DQUFvQztBQUN0QztBQUNBO0VBQ0Usc0JBQXNCO0FBQ3hCO0FBQ0E7RUFDRSxrREFBa0Q7QUFDcEQ7QUFDQTtFQUNFLDhFQUE4RTtBQUNoRjtBQUNBO0VBQ0UsaUlBQWlJO0FBQ25JO0FBQ0E7RUFDRSxrRkFBa0Y7QUFDcEY7QUFDQTtFQUNFLGlJQUFpSTtBQUNuSSIsInNvdXJjZXNDb250ZW50IjpbIi8qKlxuICogU1BEWC1GaWxlQ29weXJpZ2h0VGV4dDogMjAxOSBOZXh0Y2xvdWQgR21iSCBhbmQgTmV4dGNsb3VkIGNvbnRyaWJ1dG9yc1xuICogU1BEWC1MaWNlbnNlLUlkZW50aWZpZXI6IEFHUEwtMy4wLW9yLWxhdGVyXG4gKi9cbi8qKlxuICogU1BEWC1GaWxlQ29weXJpZ2h0VGV4dDogMjAyMSBOZXh0Y2xvdWQgR21iSCBhbmQgTmV4dGNsb3VkIGNvbnRyaWJ1dG9yc1xuICogU1BEWC1MaWNlbnNlLUlkZW50aWZpZXI6IEFHUEwtMy4wLW9yLWxhdGVyXG4gKi9cbi8qXG4qIEVuc3VyZSBwcm9wZXIgYWxpZ25tZW50IG9mIHRoZSB2dWUgbWF0ZXJpYWwgaWNvbnNcbiovXG4ubWF0ZXJpYWwtZGVzaWduLWljb25bZGF0YS12LWFiOGQ3NjcxXSB7XG4gIGRpc3BsYXk6IGZsZXg7XG4gIGFsaWduLXNlbGY6IGNlbnRlcjtcbiAganVzdGlmeS1zZWxmOiBjZW50ZXI7XG4gIGFsaWduLWl0ZW1zOiBjZW50ZXI7XG4gIGp1c3RpZnktY29udGVudDogY2VudGVyO1xufVxuXG4vKiFcbiAqIFNQRFgtRmlsZUNvcHlyaWdodFRleHQ6IDIwMjUgTmV4dGNsb3VkIEdtYkggYW5kIE5leHRjbG91ZCBjb250cmlidXRvcnNcbiAqIFNQRFgtTGljZW5zZS1JZGVudGlmaWVyOiBBR1BMLTMuMC1vci1sYXRlclxuICovXG4vKipcbiAqIFNpbWlsYXIgYXMgaW5wdXRCb3JkZXIgYnV0IHdpdGhvdXQgYWN0aXZlIHN0eWxlcy5cbiAqL1xuLyoqXG4gKiBDcmVhdGUgYSBjb25zaXN0ZW50IGJvcmRlciBmb3IgYW4gaW5wdXQgZWxlbWVudC5cbiAqIFdpdGggTmV4dGNsb3VkIDMyKyB0aGVyZSBpcyBubyByZWFsIGJvcmRlciBhbnltb3JlIGJ1dCB3ZSB1c2UgYSBib3gtc2hhZG93LlxuICovXG4uaW5wdXQtZmllbGRbZGF0YS12LWFiOGQ3NjcxXSB7XG4gIC0taW5wdXQtYm9yZGVyLWNvbG9yOiB2YXIoLS1jb2xvci1ib3JkZXItbWF4Y29udHJhc3QpO1xuICAtLWlucHV0LWJvcmRlci1yYWRpdXM6IHZhcigtLWJvcmRlci1yYWRpdXMtZWxlbWVudCk7XG4gIC0taW5wdXQtcGFkZGluZy1zdGFydDogdmFyKC0tYm9yZGVyLXJhZGl1cy1sYXJnZSk7XG4gIC0taW5wdXQtcGFkZGluZy1lbmQ6IHZhcigtLWJvcmRlci1yYWRpdXMtbGFyZ2UpO1xuICBwb3NpdGlvbjogcmVsYXRpdmU7XG4gIHdpZHRoOiAxMDAlO1xuICBtYXJnaW4tYmxvY2stc3RhcnQ6IDZweDtcbn1cbi5pbnB1dC1maWVsZC0tZGlzYWJsZWRbZGF0YS12LWFiOGQ3NjcxXSB7XG4gIG9wYWNpdHk6IDAuNDtcbiAgZmlsdGVyOiBzYXR1cmF0ZSgwLjQpO1xufVxuLmlucHV0LWZpZWxkLS1sYWJlbC1vdXRzaWRlW2RhdGEtdi1hYjhkNzY3MV0ge1xuICBtYXJnaW4tYmxvY2stc3RhcnQ6IDA7XG59XG4uaW5wdXQtZmllbGQtLWxlYWRpbmctaWNvbltkYXRhLXYtYWI4ZDc2NzFdIHtcbiAgLS1pbnB1dC1wYWRkaW5nLXN0YXJ0OiBjYWxjKHZhcigtLWRlZmF1bHQtY2xpY2thYmxlLWFyZWEpIC0gdmFyKC0tZGVmYXVsdC1ncmlkLWJhc2VsaW5lKSk7XG59XG4uaW5wdXQtZmllbGQtLXRyYWlsaW5nLWljb25bZGF0YS12LWFiOGQ3NjcxXSB7XG4gIC0taW5wdXQtcGFkZGluZy1lbmQ6IGNhbGModmFyKC0tZGVmYXVsdC1jbGlja2FibGUtYXJlYSkgLSB2YXIoLS1kZWZhdWx0LWdyaWQtYmFzZWxpbmUpKTtcbn1cbi5pbnB1dC1maWVsZC0tcGlsbFtkYXRhLXYtYWI4ZDc2NzFdIHtcbiAgLS1pbnB1dC1ib3JkZXItcmFkaXVzOiB2YXIoLS1ib3JkZXItcmFkaXVzLXBpbGwpO1xufVxuLmlucHV0LWZpZWxkX19tYWluLXdyYXBwZXJbZGF0YS12LWFiOGQ3NjcxXSB7XG4gIGhlaWdodDogdmFyKC0tZGVmYXVsdC1jbGlja2FibGUtYXJlYSk7XG4gIHBhZGRpbmc6IHZhcigtLWJvcmRlci13aWR0aC1pbnB1dC1mb2N1c2VkLCAycHgpO1xuICBwb3NpdGlvbjogcmVsYXRpdmU7XG59XG4uaW5wdXQtZmllbGRfX2lucHV0W2RhdGEtdi1hYjhkNzY3MV0ge1xuICAtLWlucHV0LWJvcmRlci1ib3gtc2hhZG93LWxpZ2h0OiAwIC0xcHggdmFyKC0taW5wdXQtYm9yZGVyLWNvbG9yKSxcbiAgXHQwIDAgMCAxcHggY29sb3ItbWl4KGluIHNyZ2IsIHZhcigtLWlucHV0LWJvcmRlci1jb2xvciksIDY1JSB0cmFuc3BhcmVudCk7XG4gIC0taW5wdXQtYm9yZGVyLWJveC1zaGFkb3ctZGFyazogMCAxcHggdmFyKC0taW5wdXQtYm9yZGVyLWNvbG9yKSxcbiAgXHQwIDAgMCAxcHggY29sb3ItbWl4KGluIHNyZ2IsIHZhcigtLWlucHV0LWJvcmRlci1jb2xvciksIDY1JSB0cmFuc3BhcmVudCk7XG4gIC0taW5wdXQtYm9yZGVyLWJveC1zaGFkb3c6IHZhcigtLWlucHV0LWJvcmRlci1ib3gtc2hhZG93LWxpZ2h0KTtcbiAgYm9yZGVyOiBub25lO1xuICBib3JkZXItcmFkaXVzOiB2YXIoLS1ib3JkZXItcmFkaXVzLWVsZW1lbnQpO1xuICBib3gtc2hhZG93OiB2YXIoLS1pbnB1dC1ib3JkZXItYm94LXNoYWRvdyk7XG59XG4uaW5wdXQtZmllbGRfX2lucHV0W2RhdGEtdi1hYjhkNzY3MV06aG92ZXI6bm90KFtkaXNhYmxlZF0pIHtcbiAgYm94LXNoYWRvdzogMCAwIDAgMXB4IHZhcigtLWlucHV0LWJvcmRlci1jb2xvcik7XG59XG5AbWVkaWEgKHByZWZlcnMtY29sb3Itc2NoZW1lOiBkYXJrKSB7XG4uaW5wdXQtZmllbGRfX2lucHV0W2RhdGEtdi1hYjhkNzY3MV0ge1xuICAgIC0taW5wdXQtYm9yZGVyLWJveC1zaGFkb3c6IHZhcigtLWlucHV0LWJvcmRlci1ib3gtc2hhZG93LWRhcmspO1xufVxufVxuW2RhdGEtdGhlbWUtZGFya10gLmlucHV0LWZpZWxkX19pbnB1dFtkYXRhLXYtYWI4ZDc2NzFdIHtcbiAgLS1pbnB1dC1ib3JkZXItYm94LXNoYWRvdzogdmFyKC0taW5wdXQtYm9yZGVyLWJveC1zaGFkb3ctZGFyayk7XG59XG5bZGF0YS10aGVtZS1saWdodF0gLmlucHV0LWZpZWxkX19pbnB1dFtkYXRhLXYtYWI4ZDc2NzFdIHtcbiAgLS1pbnB1dC1ib3JkZXItYm94LXNoYWRvdzogdmFyKC0taW5wdXQtYm9yZGVyLWJveC1zaGFkb3ctbGlnaHQpO1xufVxuLmlucHV0LWZpZWxkLS1sZWdhY3kgLmlucHV0LWZpZWxkX19pbnB1dFtkYXRhLXYtYWI4ZDc2NzFdIHtcbiAgYm94LXNoYWRvdzogMCAwIDAgMXB4IHZhcigtLWlucHV0LWJvcmRlci1jb2xvcik7XG59XG4uaW5wdXQtZmllbGQtLWxlZ2FjeSAuaW5wdXQtZmllbGRfX2lucHV0W2RhdGEtdi1hYjhkNzY3MV06aG92ZXI6bm90KFtkaXNhYmxlZF0pIHtcbiAgYm94LXNoYWRvdzogMCAwIDAgMnB4IHZhcigtLWlucHV0LWJvcmRlci1jb2xvcik7XG59XG4uaW5wdXQtZmllbGRfX2lucHV0W2RhdGEtdi1hYjhkNzY3MV06Zm9jdXMtd2l0aGluOm5vdChbZGlzYWJsZWRdKSwgLmlucHV0LWZpZWxkX19pbnB1dFtkYXRhLXYtYWI4ZDc2NzFdOmFjdGl2ZTpub3QoW2Rpc2FibGVkXSkge1xuICBib3gtc2hhZG93OiAwIDAgMCAycHggdmFyKC0taW5wdXQtYm9yZGVyLWNvbG9yKSwgMCAwIDAgNHB4IHZhcigtLWNvbG9yLW1haW4tYmFja2dyb3VuZCkgIWltcG9ydGFudDtcbn1cbi5pbnB1dC1maWVsZF9faW5wdXRbZGF0YS12LWFiOGQ3NjcxXSB7XG4gIGJhY2tncm91bmQtY29sb3I6IHZhcigtLWNvbG9yLW1haW4tYmFja2dyb3VuZCk7XG4gIGNvbG9yOiB2YXIoLS1jb2xvci1tYWluLXRleHQpO1xuICBib3JkZXItcmFkaXVzOiB2YXIoLS1pbnB1dC1ib3JkZXItcmFkaXVzKTtcbiAgY3Vyc29yOiBwb2ludGVyO1xuICAtd2Via2l0LWFwcGVhcmFuY2U6IHRleHRmaWVsZCAhaW1wb3J0YW50O1xuICAtbW96LWFwcGVhcmFuY2U6IHRleHRmaWVsZCAhaW1wb3J0YW50O1xuICBhcHBlYXJhbmNlOiB0ZXh0ZmllbGQgIWltcG9ydGFudDtcbiAgZm9udC1zaXplOiB2YXIoLS1kZWZhdWx0LWZvbnQtc2l6ZSk7XG4gIHRleHQtb3ZlcmZsb3c6IGVsbGlwc2lzO1xuICBwYWRkaW5nLWJsb2NrOiAwO1xuICBwYWRkaW5nLWlubGluZTogdmFyKC0taW5wdXQtcGFkZGluZy1zdGFydCkgdmFyKC0taW5wdXQtcGFkZGluZy1lbmQpO1xuICBoZWlnaHQ6IDEwMCUgIWltcG9ydGFudDtcbiAgbWluLWhlaWdodDogdW5zZXQ7XG4gIHdpZHRoOiAxMDAlO1xufVxuLmlucHV0LWZpZWxkX19pbnB1dFtkYXRhLXYtYWI4ZDc2NzFdOjpwbGFjZWhvbGRlciB7XG4gIGNvbG9yOiB2YXIoLS1jb2xvci10ZXh0LW1heGNvbnRyYXN0KTtcbn1cbi5pbnB1dC1maWVsZF9faW5wdXRbZGF0YS12LWFiOGQ3NjcxXTo6LXdlYmtpdC1zZWFyY2gtY2FuY2VsLWJ1dHRvbiB7XG4gIGRpc3BsYXk6IG5vbmU7XG59XG4uaW5wdXQtZmllbGRfX2lucHV0W2RhdGEtdi1hYjhkNzY3MV06Oi13ZWJraXQtc2VhcmNoLWRlY29yYXRpb24sIC5pbnB1dC1maWVsZF9faW5wdXRbZGF0YS12LWFiOGQ3NjcxXTo6LXdlYmtpdC1zZWFyY2gtcmVzdWx0cy1idXR0b24sIC5pbnB1dC1maWVsZF9faW5wdXRbZGF0YS12LWFiOGQ3NjcxXTo6LXdlYmtpdC1zZWFyY2gtcmVzdWx0cy1kZWNvcmF0aW9uLCAuaW5wdXQtZmllbGRfX2lucHV0W2RhdGEtdi1hYjhkNzY3MV06Oi1tcy1jbGVhciB7XG4gIGRpc3BsYXk6IG5vbmU7XG59XG4uaW5wdXQtZmllbGRfX2lucHV0W2RhdGEtdi1hYjhkNzY3MV06YWN0aXZlOm5vdChbZGlzYWJsZWRdKSwgLmlucHV0LWZpZWxkX19pbnB1dFtkYXRhLXYtYWI4ZDc2NzFdOmZvY3VzOm5vdChbZGlzYWJsZWRdKSB7XG4gIC0taW5wdXQtYm9yZGVyLWNvbG9yOiB2YXIoLS1jb2xvci1tYWluLXRleHQpO1xufVxuLmlucHV0LWZpZWxkX19pbnB1dDpmb2N1cyArIC5pbnB1dC1maWVsZF9fbGFiZWxbZGF0YS12LWFiOGQ3NjcxXSwgLmlucHV0LWZpZWxkX19pbnB1dDpob3Zlcjpub3QoOnBsYWNlaG9sZGVyLXNob3duKSArIC5pbnB1dC1maWVsZF9fbGFiZWxbZGF0YS12LWFiOGQ3NjcxXSB7XG4gIGNvbG9yOiB2YXIoLS1jb2xvci1tYWluLXRleHQpO1xufVxuLmlucHV0LWZpZWxkX19pbnB1dFtkYXRhLXYtYWI4ZDc2NzFdOmZvY3VzIHtcbiAgY3Vyc29yOiB0ZXh0O1xufVxuLmlucHV0LWZpZWxkX19pbnB1dFtkYXRhLXYtYWI4ZDc2NzFdOmRpc2FibGVkIHtcbiAgY3Vyc29yOiBkZWZhdWx0O1xufVxuLmlucHV0LWZpZWxkX19pbnB1dFtkYXRhLXYtYWI4ZDc2NzFdOmZvY3VzLXZpc2libGUge1xuICBib3gtc2hhZG93OiB1bnNldCAhaW1wb3J0YW50O1xufVxuLmlucHV0LWZpZWxkX19pbnB1dC0tc3VjY2Vzc1tkYXRhLXYtYWI4ZDc2NzFdIHtcbiAgYm9yZGVyLWNvbG9yOiB2YXIoLS1jb2xvci1ib3JkZXItc3VjY2VzcywgdmFyKC0tY29sb3Itc3VjY2VzcykpICFpbXBvcnRhbnQ7XG59XG4uaW5wdXQtZmllbGRfX2lucHV0LS1zdWNjZXNzW2RhdGEtdi1hYjhkNzY3MV06Zm9jdXMtdmlzaWJsZSB7XG4gIGJveC1zaGFkb3c6IHJnYigyNDgsIDI1MCwgMjUyKSAwcHggMHB4IDBweCAycHgsIHZhcigtLWNvbG9yLXByaW1hcnktZWxlbWVudCkgMHB4IDBweCAwcHggNHB4LCByZ2JhKDAsIDAsIDAsIDAuMDUpIDBweCAxcHggMnB4IDBweDtcbn1cbi5pbnB1dC1maWVsZF9faW5wdXQtLWVycm9yW2RhdGEtdi1hYjhkNzY3MV0sIC5pbnB1dC1maWVsZF9faW5wdXRbZGF0YS12LWFiOGQ3NjcxXTp1c2VyLWludmFsaWQge1xuICBib3JkZXItY29sb3I6IHZhcigtLWNvbG9yLWJvcmRlci1lcnJvciwgdmFyKC0tY29sb3ItZXJyb3IpKSAhaW1wb3J0YW50O1xufVxuLmlucHV0LWZpZWxkX19pbnB1dC0tZXJyb3JbZGF0YS12LWFiOGQ3NjcxXTpmb2N1cy12aXNpYmxlLCAuaW5wdXQtZmllbGRfX2lucHV0W2RhdGEtdi1hYjhkNzY3MV06dXNlci1pbnZhbGlkOmZvY3VzLXZpc2libGUge1xuICBib3gtc2hhZG93OiByZ2IoMjQ4LCAyNTAsIDI1MikgMHB4IDBweCAwcHggMnB4LCB2YXIoLS1jb2xvci1wcmltYXJ5LWVsZW1lbnQpIDBweCAwcHggMHB4IDRweCwgcmdiYSgwLCAwLCAwLCAwLjA1KSAwcHggMXB4IDJweCAwcHg7XG59XG4uaW5wdXQtZmllbGQ6bm90KC5pbnB1dC1maWVsZC0tbGFiZWwtb3V0c2lkZSkgLmlucHV0LWZpZWxkX19pbnB1dFtkYXRhLXYtYWI4ZDc2NzFdOm5vdCg6Zm9jdXMpOjpwbGFjZWhvbGRlciB7XG4gIG9wYWNpdHk6IDA7XG59XG4uaW5wdXQtZmllbGRfX2xhYmVsW2RhdGEtdi1hYjhkNzY3MV0ge1xuICAtLWlucHV0LWxhYmVsLWZvbnQtc2l6ZTogdmFyKC0tZGVmYXVsdC1mb250LXNpemUpO1xuICBwb3NpdGlvbjogYWJzb2x1dGU7XG4gIG1hcmdpbi1pbmxpbmU6IHZhcigtLWlucHV0LXBhZGRpbmctc3RhcnQpIHZhcigtLWlucHV0LXBhZGRpbmctZW5kKTtcbiAgbWF4LXdpZHRoOiBmaXQtY29udGVudDtcbiAgZm9udC1zaXplOiB2YXIoLS1pbnB1dC1sYWJlbC1mb250LXNpemUpO1xuICBpbnNldC1ibG9jay1zdGFydDogY2FsYygodmFyKC0tZGVmYXVsdC1jbGlja2FibGUtYXJlYSkgLSAxbGgpIC8gMik7XG4gIGluc2V0LWlubGluZTogdmFyKC0tYm9yZGVyLXdpZHRoLWlucHV0LWZvY3VzZWQsIDJweCk7XG4gIGNvbG9yOiB2YXIoLS1jb2xvci10ZXh0LW1heGNvbnRyYXN0KTtcbiAgd2hpdGUtc3BhY2U6IG5vd3JhcDtcbiAgb3ZlcmZsb3c6IGhpZGRlbjtcbiAgdGV4dC1vdmVyZmxvdzogZWxsaXBzaXM7XG4gIHBvaW50ZXItZXZlbnRzOiBub25lO1xuICB0cmFuc2l0aW9uOiBoZWlnaHQgdmFyKC0tYW5pbWF0aW9uLXF1aWNrKSwgaW5zZXQtYmxvY2stc3RhcnQgdmFyKC0tYW5pbWF0aW9uLXF1aWNrKSwgZm9udC1zaXplIHZhcigtLWFuaW1hdGlvbi1xdWljayksIGNvbG9yIHZhcigtLWFuaW1hdGlvbi1xdWljayksIGJhY2tncm91bmQtY29sb3IgdmFyKC0tYW5pbWF0aW9uLXF1aWNrKSB2YXIoLS1hbmltYXRpb24tc2xvdyk7XG59XG4uaW5wdXQtZmllbGRfX2lucHV0OmZvY3VzICsgLmlucHV0LWZpZWxkX19sYWJlbFtkYXRhLXYtYWI4ZDc2NzFdLCAuaW5wdXQtZmllbGRfX2lucHV0Om5vdCg6cGxhY2Vob2xkZXItc2hvd24pICsgLmlucHV0LWZpZWxkX19sYWJlbFtkYXRhLXYtYWI4ZDc2NzFdIHtcbiAgLS1pbnB1dC1sYWJlbC1mb250LXNpemU6IDEzcHg7XG4gIGxpbmUtaGVpZ2h0OiAxLjU7XG4gIGluc2V0LWJsb2NrLXN0YXJ0OiBjYWxjKC0xLjUgKiB2YXIoLS1pbnB1dC1sYWJlbC1mb250LXNpemUpIC8gMik7XG4gIGZvbnQtd2VpZ2h0OiA1MDA7XG4gIGJvcmRlci1yYWRpdXM6IHZhcigtLWRlZmF1bHQtZ3JpZC1iYXNlbGluZSkgdmFyKC0tZGVmYXVsdC1ncmlkLWJhc2VsaW5lKSAwIDA7XG4gIGJhY2tncm91bmQtY29sb3I6IHZhcigtLWNvbG9yLW1haW4tYmFja2dyb3VuZCk7XG4gIHBhZGRpbmctaW5saW5lOiB2YXIoLS1kZWZhdWx0LWdyaWQtYmFzZWxpbmUpO1xuICBtYXJnaW4taW5saW5lOiBjYWxjKHZhcigtLWlucHV0LXBhZGRpbmctc3RhcnQpIC0gdmFyKC0tZGVmYXVsdC1ncmlkLWJhc2VsaW5lKSkgY2FsYyh2YXIoLS1pbnB1dC1wYWRkaW5nLWVuZCkgLSB2YXIoLS1kZWZhdWx0LWdyaWQtYmFzZWxpbmUpKTtcbiAgdHJhbnNpdGlvbjogaGVpZ2h0IHZhcigtLWFuaW1hdGlvbi1xdWljayksIGluc2V0LWJsb2NrLXN0YXJ0IHZhcigtLWFuaW1hdGlvbi1xdWljayksIGZvbnQtc2l6ZSB2YXIoLS1hbmltYXRpb24tcXVpY2spLCBjb2xvciB2YXIoLS1hbmltYXRpb24tcXVpY2spO1xufVxuLmlucHV0LWZpZWxkX19pY29uW2RhdGEtdi1hYjhkNzY3MV0ge1xuICBwb3NpdGlvbjogYWJzb2x1dGU7XG4gIGhlaWdodDogdmFyKC0tZGVmYXVsdC1jbGlja2FibGUtYXJlYSk7XG4gIHdpZHRoOiB2YXIoLS1kZWZhdWx0LWNsaWNrYWJsZS1hcmVhKTtcbiAgZGlzcGxheTogZmxleDtcbiAgYWxpZ24taXRlbXM6IGNlbnRlcjtcbiAganVzdGlmeS1jb250ZW50OiBjZW50ZXI7XG4gIG9wYWNpdHk6IDAuNztcbiAgaW5zZXQtYmxvY2stZW5kOiAwO1xufVxuLmlucHV0LWZpZWxkX19pY29uLS1sZWFkaW5nW2RhdGEtdi1hYjhkNzY3MV0ge1xuICBpbnNldC1pbmxpbmUtc3RhcnQ6IDBweDtcbn1cbi5pbnB1dC1maWVsZF9faWNvbi0tdHJhaWxpbmdbZGF0YS12LWFiOGQ3NjcxXSB7XG4gIGluc2V0LWlubGluZS1lbmQ6IDBweDtcbn1cbi5pbnB1dC1maWVsZF9fdHJhaWxpbmctYnV0dG9uW2RhdGEtdi1hYjhkNzY3MV0ge1xuICAtLWJ1dHRvbi1zaXplOiBjYWxjKHZhcigtLWRlZmF1bHQtY2xpY2thYmxlLWFyZWEpIC0gMiAqIHZhcigtLWJvcmRlci13aWR0aC1pbnB1dC1mb2N1c2VkLCAycHgpKSAhaW1wb3J0YW50O1xuICAtLWJ1dHRvbi1yYWRpdXM6IGNhbGModmFyKC0taW5wdXQtYm9yZGVyLXJhZGl1cykgLSB2YXIoLS1ib3JkZXItd2lkdGgtaW5wdXQtZm9jdXNlZCwgMnB4KSk7XG59XG4uaW5wdXQtZmllbGRfX3RyYWlsaW5nLWJ1dHRvbi5idXR0b24tdnVlW2RhdGEtdi1hYjhkNzY3MV0ge1xuICBwb3NpdGlvbjogYWJzb2x1dGU7XG4gIHRvcDogdmFyKC0tYm9yZGVyLXdpZHRoLWlucHV0LWZvY3VzZWQsIDJweCk7XG4gIGluc2V0LWlubGluZS1lbmQ6IHZhcigtLWJvcmRlci13aWR0aC1pbnB1dC1mb2N1c2VkLCAycHgpO1xufVxuLmlucHV0LWZpZWxkX190cmFpbGluZy1idXR0b24uYnV0dG9uLXZ1ZVtkYXRhLXYtYWI4ZDc2NzFdOmZvY3VzLXZpc2libGUge1xuICBib3gtc2hhZG93OiBub25lICFpbXBvcnRhbnQ7XG59XG4uaW5wdXQtZmllbGRfX2hlbHBlci10ZXh0LW1lc3NhZ2VbZGF0YS12LWFiOGQ3NjcxXSB7XG4gIHBhZGRpbmctYmxvY2s6IDRweDtcbiAgcGFkZGluZy1pbmxpbmU6IHZhcigtLWJvcmRlci1yYWRpdXMtbGFyZ2UpO1xuICBkaXNwbGF5OiBmbGV4O1xuICBhbGlnbi1pdGVtczogY2VudGVyO1xuICBjb2xvcjogdmFyKC0tY29sb3ItdGV4dC1tYXhjb250cmFzdCk7XG59XG4uaW5wdXQtZmllbGRfX2hlbHBlci10ZXh0LW1lc3NhZ2VfX2ljb25bZGF0YS12LWFiOGQ3NjcxXSB7XG4gIG1hcmdpbi1pbmxpbmUtZW5kOiA4cHg7XG59XG4uaW5wdXQtZmllbGRfX2hlbHBlci10ZXh0LW1lc3NhZ2UtLWVycm9yW2RhdGEtdi1hYjhkNzY3MV0ge1xuICBjb2xvcjogdmFyKC0tY29sb3ItdGV4dC1lcnJvciwgdmFyKC0tY29sb3ItZXJyb3IpKTtcbn1cbi5pbnB1dC1maWVsZC0tZXJyb3IgLmlucHV0LWZpZWxkX19pbnB1dFtkYXRhLXYtYWI4ZDc2NzFdLCAuaW5wdXQtZmllbGRfX2lucHV0W2RhdGEtdi1hYjhkNzY3MV06dXNlci1pbnZhbGlkIHtcbiAgLS1pbnB1dC1ib3JkZXItY29sb3I6IHZhcigtLWNvbG9yLWJvcmRlci1lcnJvciwgdmFyKC0tY29sb3ItZXJyb3IpKSAhaW1wb3J0YW50O1xufVxuLmlucHV0LWZpZWxkLS1lcnJvciAuaW5wdXQtZmllbGRfX2lucHV0W2RhdGEtdi1hYjhkNzY3MV06Zm9jdXMtdmlzaWJsZSwgLmlucHV0LWZpZWxkX19pbnB1dFtkYXRhLXYtYWI4ZDc2NzFdOnVzZXItaW52YWxpZDpmb2N1cy12aXNpYmxlIHtcbiAgYm94LXNoYWRvdzogcmdiKDI0OCwgMjUwLCAyNTIpIDBweCAwcHggMHB4IDJweCwgdmFyKC0tY29sb3ItcHJpbWFyeS1lbGVtZW50KSAwcHggMHB4IDBweCA0cHgsIHJnYmEoMCwgMCwgMCwgMC4wNSkgMHB4IDFweCAycHggMHB4O1xufVxuLmlucHV0LWZpZWxkLS1zdWNjZXNzIC5pbnB1dC1maWVsZF9faW5wdXRbZGF0YS12LWFiOGQ3NjcxXSB7XG4gIC0taW5wdXQtYm9yZGVyLWNvbG9yOiB2YXIoLS1jb2xvci1ib3JkZXItc3VjY2VzcywgdmFyKC0tY29sb3Itc3VjY2VzcykpICFpbXBvcnRhbnQ7XG59XG4uaW5wdXQtZmllbGQtLXN1Y2Nlc3MgLmlucHV0LWZpZWxkX19pbnB1dFtkYXRhLXYtYWI4ZDc2NzFdOmZvY3VzLXZpc2libGUge1xuICBib3gtc2hhZG93OiByZ2IoMjQ4LCAyNTAsIDI1MikgMHB4IDBweCAwcHggMnB4LCB2YXIoLS1jb2xvci1wcmltYXJ5LWVsZW1lbnQpIDBweCAwcHggMHB4IDRweCwgcmdiYSgwLCAwLCAwLCAwLjA1KSAwcHggMXB4IDJweCAwcHg7XG59Il0sInNvdXJjZVJvb3QiOiIifQ== */</style><style>.vue-password-confirmation {
display: flex;
flex-direction: column;
margin-inline: 6px;
margin-block-end: 6px;
gap: 10px 0;
}
.vue-password-confirmation__form {
display: flex;
flex-direction: column;
gap: 8px 0;
padding: 2px;
}
.vue-password-confirmation__submit {
align-self: end;
}
/*# sourceMappingURL=data:application/json;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIndlYnBhY2s6Ly8uL25vZGVfbW9kdWxlcy9AbmV4dGNsb3VkL3Bhc3N3b3JkLWNvbmZpcm1hdGlvbi9kaXN0L3N0eWxlLmNzcyJdLCJuYW1lcyI6W10sIm1hcHBpbmdzIjoiQUFBQTtFQUNFLGFBQWE7RUFDYixzQkFBc0I7RUFDdEIsa0JBQWtCO0VBQ2xCLHFCQUFxQjtFQUNyQixXQUFXO0FBQ2I7QUFDQTtFQUNFLGFBQWE7RUFDYixzQkFBc0I7RUFDdEIsVUFBVTtFQUNWLFlBQVk7QUFDZDtBQUNBO0VBQ0UsZUFBZTtBQUNqQiIsInNvdXJjZXNDb250ZW50IjpbIi52dWUtcGFzc3dvcmQtY29uZmlybWF0aW9uIHtcbiAgZGlzcGxheTogZmxleDtcbiAgZmxleC1kaXJlY3Rpb246IGNvbHVtbjtcbiAgbWFyZ2luLWlubGluZTogNnB4O1xuICBtYXJnaW4tYmxvY2stZW5kOiA2cHg7XG4gIGdhcDogMTBweCAwO1xufVxuLnZ1ZS1wYXNzd29yZC1jb25maXJtYXRpb25fX2Zvcm0ge1xuICBkaXNwbGF5OiBmbGV4O1xuICBmbGV4LWRpcmVjdGlvbjogY29sdW1uO1xuICBnYXA6IDhweCAwO1xuICBwYWRkaW5nOiAycHg7XG59XG4udnVlLXBhc3N3b3JkLWNvbmZpcm1hdGlvbl9fc3VibWl0IHtcbiAgYWxpZ24tc2VsZjogZW5kO1xufSJdLCJzb3VyY2VSb290IjoiIn0= */</style><style>/**
* SPDX-FileCopyrightText: 2019 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/**
* SPDX-FileCopyrightText: 2021 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/*
* Ensure proper alignment of the vue material icons
*/
.material-design-icon[data-v-c3123941] {
display: flex;
align-self: center;
justify-self: center;
align-items: center;
justify-content: center;
}
.empty-content[data-v-c3123941] {
display: flex;
align-items: center;
flex-direction: column;
justify-content: center;
/* In case of using in a flex container - flex in advance */
flex-grow: 1;
padding: var(--default-grid-baseline);
}
.modal-wrapper .empty-content[data-v-c3123941] {
margin-top: 5vh;
margin-bottom: 5vh;
}
.empty-content__icon[data-v-c3123941] {
display: flex;
align-items: center;
justify-content: center;
width: 64px;
height: 64px;
margin: 0 auto 15px;
opacity: 0.4;
background-repeat: no-repeat;
background-position: center;
background-size: 64px;
}
.empty-content__icon[data-v-c3123941] svg {
width: 64px !important;
height: 64px !important;
max-width: 64px !important;
max-height: 64px !important;
}
.empty-content__name[data-v-c3123941] {
margin-bottom: 10px;
text-align: center;
font-weight: bold;
font-size: 20px;
line-height: 30px;
}
.empty-content__description[data-v-c3123941] {
color: var(--color-text-maxcontrast);
text-align: center;
text-wrap-style: balance;
}
.empty-content__action[data-v-c3123941] {
margin-top: 8px;
}
.modal-wrapper .empty-content__action[data-v-c3123941] {
margin-top: 20px;
display: flex;
}
/*# sourceMappingURL=data:application/json;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIndlYnBhY2s6Ly8uL25vZGVfbW9kdWxlcy9AbmV4dGNsb3VkL3Z1ZS9kaXN0L2Fzc2V0cy9OY0VtcHR5Q29udGVudC1DVUZjX0Rkcy5jc3MiXSwibmFtZXMiOltdLCJtYXBwaW5ncyI6IkFBQUE7OztFQUdFO0FBQ0Y7OztFQUdFO0FBQ0Y7O0NBRUM7QUFDRDtFQUNFLGFBQWE7RUFDYixrQkFBa0I7RUFDbEIsb0JBQW9CO0VBQ3BCLG1CQUFtQjtFQUNuQix1QkFBdUI7QUFDekI7QUFDQTtFQUNFLGFBQWE7RUFDYixtQkFBbUI7RUFDbkIsc0JBQXNCO0VBQ3RCLHVCQUF1QjtFQUN2QiwyREFBMkQ7RUFDM0QsWUFBWTtFQUNaLHFDQUFxQztBQUN2QztBQUNBO0VBQ0UsZUFBZTtFQUNmLGtCQUFrQjtBQUNwQjtBQUNBO0VBQ0UsYUFBYTtFQUNiLG1CQUFtQjtFQUNuQix1QkFBdUI7RUFDdkIsV0FBVztFQUNYLFlBQVk7RUFDWixtQkFBbUI7RUFDbkIsWUFBWTtFQUNaLDRCQUE0QjtFQUM1QiwyQkFBMkI7RUFDM0IscUJBQXFCO0FBQ3ZCO0FBQ0E7RUFDRSxzQkFBc0I7RUFDdEIsdUJBQXVCO0VBQ3ZCLDBCQUEwQjtFQUMxQiwyQkFBMkI7QUFDN0I7QUFDQTtFQUNFLG1CQUFtQjtFQUNuQixrQkFBa0I7RUFDbEIsaUJBQWlCO0VBQ2pCLGVBQWU7RUFDZixpQkFBaUI7QUFDbkI7QUFDQTtFQUNFLG9DQUFvQztFQUNwQyxrQkFBa0I7RUFDbEIsd0JBQXdCO0FBQzFCO0FBQ0E7RUFDRSxlQUFlO0FBQ2pCO0FBQ0E7RUFDRSxnQkFBZ0I7RUFDaEIsYUFBYTtBQUNmIiwic291cmNlc0NvbnRlbnQiOlsiLyoqXG4gKiBTUERYLUZpbGVDb3B5cmlnaHRUZXh0OiAyMDE5IE5leHRjbG91ZCBHbWJIIGFuZCBOZXh0Y2xvdWQgY29udHJpYnV0b3JzXG4gKiBTUERYLUxpY2Vuc2UtSWRlbnRpZmllcjogQUdQTC0zLjAtb3ItbGF0ZXJcbiAqL1xuLyoqXG4gKiBTUERYLUZpbGVDb3B5cmlnaHRUZXh0OiAyMDIxIE5leHRjbG91ZCBHbWJIIGFuZCBOZXh0Y2xvdWQgY29udHJpYnV0b3JzXG4gKiBTUERYLUxpY2Vuc2UtSWRlbnRpZmllcjogQUdQTC0zLjAtb3ItbGF0ZXJcbiAqL1xuLypcbiogRW5zdXJlIHByb3BlciBhbGlnbm1lbnQgb2YgdGhlIHZ1ZSBtYXRlcmlhbCBpY29uc1xuKi9cbi5tYXRlcmlhbC1kZXNpZ24taWNvbltkYXRhLXYtYzMxMjM5NDFdIHtcbiAgZGlzcGxheTogZmxleDtcbiAgYWxpZ24tc2VsZjogY2VudGVyO1xuICBqdXN0aWZ5LXNlbGY6IGNlbnRlcjtcbiAgYWxpZ24taXRlbXM6IGNlbnRlcjtcbiAganVzdGlmeS1jb250ZW50OiBjZW50ZXI7XG59XG4uZW1wdHktY29udGVudFtkYXRhLXYtYzMxMjM5NDFdIHtcbiAgZGlzcGxheTogZmxleDtcbiAgYWxpZ24taXRlbXM6IGNlbnRlcjtcbiAgZmxleC1kaXJlY3Rpb246IGNvbHVtbjtcbiAganVzdGlmeS1jb250ZW50OiBjZW50ZXI7XG4gIC8qIEluIGNhc2Ugb2YgdXNpbmcgaW4gYSBmbGV4IGNvbnRhaW5lciAtIGZsZXggaW4gYWR2YW5jZSAqL1xuICBmbGV4LWdyb3c6IDE7XG4gIHBhZGRpbmc6IHZhcigtLWRlZmF1bHQtZ3JpZC1iYXNlbGluZSk7XG59XG4ubW9kYWwtd3JhcHBlciAuZW1wdHktY29udGVudFtkYXRhLXYtYzMxMjM5NDFdIHtcbiAgbWFyZ2luLXRvcDogNXZoO1xuICBtYXJnaW4tYm90dG9tOiA1dmg7XG59XG4uZW1wdHktY29udGVudF9faWNvbltkYXRhLXYtYzMxMjM5NDFdIHtcbiAgZGlzcGxheTogZmxleDtcbiAgYWxpZ24taXRlbXM6IGNlbnRlcjtcbiAganVzdGlmeS1jb250ZW50OiBjZW50ZXI7XG4gIHdpZHRoOiA2NHB4O1xuICBoZWlnaHQ6IDY0cHg7XG4gIG1hcmdpbjogMCBhdXRvIDE1cHg7XG4gIG9wYWNpdHk6IDAuNDtcbiAgYmFja2dyb3VuZC1yZXBlYXQ6IG5vLXJlcGVhdDtcbiAgYmFja2dyb3VuZC1wb3NpdGlvbjogY2VudGVyO1xuICBiYWNrZ3JvdW5kLXNpemU6IDY0cHg7XG59XG4uZW1wdHktY29udGVudF9faWNvbltkYXRhLXYtYzMxMjM5NDFdIHN2ZyB7XG4gIHdpZHRoOiA2NHB4ICFpbXBvcnRhbnQ7XG4gIGhlaWdodDogNjRweCAhaW1wb3J0YW50O1xuICBtYXgtd2lkdGg6IDY0cHggIWltcG9ydGFudDtcbiAgbWF4LWhlaWdodDogNjRweCAhaW1wb3J0YW50O1xufVxuLmVtcHR5LWNvbnRlbnRfX25hbWVbZGF0YS12LWMzMTIzOTQxXSB7XG4gIG1hcmdpbi1ib3R0b206IDEwcHg7XG4gIHRleHQtYWxpZ246IGNlbnRlcjtcbiAgZm9udC13ZWlnaHQ6IGJvbGQ7XG4gIGZvbnQtc2l6ZTogMjBweDtcbiAgbGluZS1oZWlnaHQ6IDMwcHg7XG59XG4uZW1wdHktY29udGVudF9fZGVzY3JpcHRpb25bZGF0YS12LWMzMTIzOTQxXSB7XG4gIGNvbG9yOiB2YXIoLS1jb2xvci10ZXh0LW1heGNvbnRyYXN0KTtcbiAgdGV4dC1hbGlnbjogY2VudGVyO1xuICB0ZXh0LXdyYXAtc3R5bGU6IGJhbGFuY2U7XG59XG4uZW1wdHktY29udGVudF9fYWN0aW9uW2RhdGEtdi1jMzEyMzk0MV0ge1xuICBtYXJnaW4tdG9wOiA4cHg7XG59XG4ubW9kYWwtd3JhcHBlciAuZW1wdHktY29udGVudF9fYWN0aW9uW2RhdGEtdi1jMzEyMzk0MV0ge1xuICBtYXJnaW4tdG9wOiAyMHB4O1xuICBkaXNwbGF5OiBmbGV4O1xufSJdLCJzb3VyY2VSb290IjoiIn0= */</style><style>/**
* SPDX-FileCopyrightText: 2019 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/**
* SPDX-FileCopyrightText: 2021 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/*
* Ensure proper alignment of the vue material icons
*/
.material-design-icon[data-v-07bfaab0] {
display: flex;
align-self: center;
justify-self: center;
align-items: center;
justify-content: center;
}
.mention-bubble--primary .mention-bubble__content[data-v-07bfaab0] {
color: var(--color-primary-element-text);
background-color: var(--color-primary-element);
}
.mention-bubble__wrapper[data-v-07bfaab0] {
position: relative;
max-width: 150px;
height: 18px;
vertical-align: text-bottom;
display: inline-flex;
align-items: center;
}
.mention-bubble__content[data-v-07bfaab0] {
display: inline-flex;
overflow: hidden;
align-items: center;
max-width: 100%;
height: 20px;
-webkit-user-select: none;
user-select: none;
padding-inline: 2px 6px;
border-radius: 10px;
background-color: var(--color-background-dark);
}
.mention-bubble__icon[data-v-07bfaab0] {
position: relative;
width: 16px;
height: 16px;
border-radius: 8px;
background-color: var(--color-background-darker);
background-repeat: no-repeat;
background-position: center;
background-size: 12px;
}
.mention-bubble__icon--with-avatar[data-v-07bfaab0] {
color: inherit;
background-size: cover;
}
.mention-bubble__title[data-v-07bfaab0] {
overflow: hidden;
margin-inline-start: 2px;
white-space: nowrap;
text-overflow: ellipsis;
}
.mention-bubble__title[data-v-07bfaab0]::before {
content: attr(title);
}
.mention-bubble__select[data-v-07bfaab0] {
position: absolute;
z-index: -1;
inset-inline-start: -100vw;
width: 1px;
height: 1px;
overflow: hidden;
}
/*# sourceMappingURL=data:application/json;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIndlYnBhY2s6Ly8uL25vZGVfbW9kdWxlcy9AbmV4dGNsb3VkL3Z1ZS9kaXN0L2Fzc2V0cy9OY01lbnRpb25CdWJibGUtQ2F6dFg5UHYuY3NzIl0sIm5hbWVzIjpbXSwibWFwcGluZ3MiOiJBQUFBOzs7RUFHRTtBQUNGOzs7RUFHRTtBQUNGOztDQUVDO0FBQ0Q7RUFDRSxhQUFhO0VBQ2Isa0JBQWtCO0VBQ2xCLG9CQUFvQjtFQUNwQixtQkFBbUI7RUFDbkIsdUJBQXVCO0FBQ3pCO0FBQ0E7RUFDRSx3Q0FBd0M7RUFDeEMsOENBQThDO0FBQ2hEO0FBQ0E7RUFDRSxrQkFBa0I7RUFDbEIsZ0JBQWdCO0VBQ2hCLFlBQVk7RUFDWiwyQkFBMkI7RUFDM0Isb0JBQW9CO0VBQ3BCLG1CQUFtQjtBQUNyQjtBQUNBO0VBQ0Usb0JBQW9CO0VBQ3BCLGdCQUFnQjtFQUNoQixtQkFBbUI7RUFDbkIsZUFBZTtFQUNmLFlBQVk7RUFDWix5QkFBeUI7RUFDekIsaUJBQWlCO0VBQ2pCLHVCQUF1QjtFQUN2QixtQkFBbUI7RUFDbkIsOENBQThDO0FBQ2hEO0FBQ0E7RUFDRSxrQkFBa0I7RUFDbEIsV0FBVztFQUNYLFlBQVk7RUFDWixrQkFBa0I7RUFDbEIsZ0RBQWdEO0VBQ2hELDRCQUE0QjtFQUM1QiwyQkFBMkI7RUFDM0IscUJBQXFCO0FBQ3ZCO0FBQ0E7RUFDRSxjQUFjO0VBQ2Qsc0JBQXNCO0FBQ3hCO0FBQ0E7RUFDRSxnQkFBZ0I7RUFDaEIsd0JBQXdCO0VBQ3hCLG1CQUFtQjtFQUNuQix1QkFBdUI7QUFDekI7QUFDQTtFQUNFLG9CQUFvQjtBQUN0QjtBQUNBO0VBQ0Usa0JBQWtCO0VBQ2xCLFdBQVc7RUFDWCwwQkFBMEI7RUFDMUIsVUFBVTtFQUNWLFdBQVc7RUFDWCxnQkFBZ0I7QUFDbEIiLCJzb3VyY2VzQ29udGVudCI6WyIvKipcbiAqIFNQRFgtRmlsZUNvcHlyaWdodFRleHQ6IDIwMTkgTmV4dGNsb3VkIEdtYkggYW5kIE5leHRjbG91ZCBjb250cmlidXRvcnNcbiAqIFNQRFgtTGljZW5zZS1JZGVudGlmaWVyOiBBR1BMLTMuMC1vci1sYXRlclxuICovXG4vKipcbiAqIFNQRFgtRmlsZUNvcHlyaWdodFRleHQ6IDIwMjEgTmV4dGNsb3VkIEdtYkggYW5kIE5leHRjbG91ZCBjb250cmlidXRvcnNcbiAqIFNQRFgtTGljZW5zZS1JZGVudGlmaWVyOiBBR1BMLTMuMC1vci1sYXRlclxuICovXG4vKlxuKiBFbnN1cmUgcHJvcGVyIGFsaWdubWVudCBvZiB0aGUgdnVlIG1hdGVyaWFsIGljb25zXG4qL1xuLm1hdGVyaWFsLWRlc2lnbi1pY29uW2RhdGEtdi0wN2JmYWFiMF0ge1xuICBkaXNwbGF5OiBmbGV4O1xuICBhbGlnbi1zZWxmOiBjZW50ZXI7XG4gIGp1c3RpZnktc2VsZjogY2VudGVyO1xuICBhbGlnbi1pdGVtczogY2VudGVyO1xuICBqdXN0aWZ5LWNvbnRlbnQ6IGNlbnRlcjtcbn1cbi5tZW50aW9uLWJ1YmJsZS0tcHJpbWFyeSAubWVudGlvbi1idWJibGVfX2NvbnRlbnRbZGF0YS12LTA3YmZhYWIwXSB7XG4gIGNvbG9yOiB2YXIoLS1jb2xvci1wcmltYXJ5LWVsZW1lbnQtdGV4dCk7XG4gIGJhY2tncm91bmQtY29sb3I6IHZhcigtLWNvbG9yLXByaW1hcnktZWxlbWVudCk7XG59XG4ubWVudGlvbi1idWJibGVfX3dyYXBwZXJbZGF0YS12LTA3YmZhYWIwXSB7XG4gIHBvc2l0aW9uOiByZWxhdGl2ZTtcbiAgbWF4LXdpZHRoOiAxNTBweDtcbiAgaGVpZ2h0OiAxOHB4O1xuICB2ZXJ0aWNhbC1hbGlnbjogdGV4dC1ib3R0b207XG4gIGRpc3BsYXk6IGlubGluZS1mbGV4O1xuICBhbGlnbi1pdGVtczogY2VudGVyO1xufVxuLm1lbnRpb24tYnViYmxlX19jb250ZW50W2RhdGEtdi0wN2JmYWFiMF0ge1xuICBkaXNwbGF5OiBpbmxpbmUtZmxleDtcbiAgb3ZlcmZsb3c6IGhpZGRlbjtcbiAgYWxpZ24taXRlbXM6IGNlbnRlcjtcbiAgbWF4LXdpZHRoOiAxMDAlO1xuICBoZWlnaHQ6IDIwcHg7XG4gIC13ZWJraXQtdXNlci1zZWxlY3Q6IG5vbmU7XG4gIHVzZXItc2VsZWN0OiBub25lO1xuICBwYWRkaW5nLWlubGluZTogMnB4IDZweDtcbiAgYm9yZGVyLXJhZGl1czogMTBweDtcbiAgYmFja2dyb3VuZC1jb2xvcjogdmFyKC0tY29sb3ItYmFja2dyb3VuZC1kYXJrKTtcbn1cbi5tZW50aW9uLWJ1YmJsZV9faWNvbltkYXRhLXYtMDdiZmFhYjBdIHtcbiAgcG9zaXRpb246IHJlbGF0aXZlO1xuICB3aWR0aDogMTZweDtcbiAgaGVpZ2h0OiAxNnB4O1xuICBib3JkZXItcmFkaXVzOiA4cHg7XG4gIGJhY2tncm91bmQtY29sb3I6IHZhcigtLWNvbG9yLWJhY2tncm91bmQtZGFya2VyKTtcbiAgYmFja2dyb3VuZC1yZXBlYXQ6IG5vLXJlcGVhdDtcbiAgYmFja2dyb3VuZC1wb3NpdGlvbjogY2VudGVyO1xuICBiYWNrZ3JvdW5kLXNpemU6IDEycHg7XG59XG4ubWVudGlvbi1idWJibGVfX2ljb24tLXdpdGgtYXZhdGFyW2RhdGEtdi0wN2JmYWFiMF0ge1xuICBjb2xvcjogaW5oZXJpdDtcbiAgYmFja2dyb3VuZC1zaXplOiBjb3Zlcjtcbn1cbi5tZW50aW9uLWJ1YmJsZV9fdGl0bGVbZGF0YS12LTA3YmZhYWIwXSB7XG4gIG92ZXJmbG93OiBoaWRkZW47XG4gIG1hcmdpbi1pbmxpbmUtc3RhcnQ6IDJweDtcbiAgd2hpdGUtc3BhY2U6IG5vd3JhcDtcbiAgdGV4dC1vdmVyZmxvdzogZWxsaXBzaXM7XG59XG4ubWVudGlvbi1idWJibGVfX3RpdGxlW2RhdGEtdi0wN2JmYWFiMF06OmJlZm9yZSB7XG4gIGNvbnRlbnQ6IGF0dHIodGl0bGUpO1xufVxuLm1lbnRpb24tYnViYmxlX19zZWxlY3RbZGF0YS12LTA3YmZhYWIwXSB7XG4gIHBvc2l0aW9uOiBhYnNvbHV0ZTtcbiAgei1pbmRleDogLTE7XG4gIGluc2V0LWlubGluZS1zdGFydDogLTEwMHZ3O1xuICB3aWR0aDogMXB4O1xuICBoZWlnaHQ6IDFweDtcbiAgb3ZlcmZsb3c6IGhpZGRlbjtcbn0iXSwic291cmNlUm9vdCI6IiJ9 */</style><style>/**
* SPDX-FileCopyrightText: 2019 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/**
* SPDX-FileCopyrightText: 2021 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/*
* Ensure proper alignment of the vue material icons
*/
.material-design-icon[data-v-f00deac7] {
display: flex;
align-self: center;
justify-self: center;
align-items: center;
justify-content: center;
}

/*!
* SPDX-FileCopyrightText: 2024 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
.header-menu[data-v-f00deac7] {
position: relative;
width: var(--header-height);
height: var(--header-height);
}
.header-menu .header-menu__trigger[data-v-f00deac7] {
--button-size: var(--header-height) !important;
height: var(--header-height);
opacity: 0.85;
filter: none !important;
color: var(--color-background-plain-text, var(--color-primary-text)) !important;
}
.header-menu .header-menu__trigger[data-v-f00deac7]:focus-visible {
outline: none !important;
box-shadow: none !important;
}
.header-menu .header-menu__trigger[data-v-f00deac7] .button-vue__icon svg,
.header-menu .header-menu__trigger[data-v-f00deac7] .button-vue__icon:not(:has(svg)) {
mask: var(--header-menu-icon-mask, none);
}
.header-menu--opened .header-menu__trigger[data-v-f00deac7], .header-menu__trigger[data-v-f00deac7]:hover, .header-menu__trigger[data-v-f00deac7]:focus, .header-menu__trigger[data-v-f00deac7]:active {
opacity: 1;
}
@media only screen and (max-width: 512px) {
.header-menu[data-v-f00deac7] {
width: var(--default-clickable-area);
}
.header-menu .header-menu__trigger[data-v-f00deac7] {
--button-size: var(--default-clickable-area) !important;
}
}
.header-menu__wrapper[data-v-f00deac7] {
position: fixed;
z-index: 2000;
top: var(--header-height);
inset-inline-end: 0;
box-sizing: border-box;
margin: 0 8px;
border-radius: 0 0 var(--border-radius) var(--border-radius);
border-radius: var(--border-radius-large);
background-color: var(--color-main-background);
filter: drop-shadow(0 1px 5px var(--color-box-shadow));
}
.header-menu__carret[data-v-f00deac7] {
position: absolute;
z-index: 2001;
bottom: 0;
inset-inline-start: calc(50% - 10px);
width: 0;
height: 0;
content: " ";
pointer-events: none;
border: 10px solid transparent;
border-bottom-color: var(--color-main-background);
}
.header-menu__content[data-v-f00deac7] {
overflow: auto;
width: 350px;
max-width: calc(100vw - 16px);
min-height: calc(var(--default-clickable-area) * 1.5);
max-height: calc(100vh - var(--header-height) * 2);
}
.header-menu__content[data-v-f00deac7] .empty-content {
margin: 12vh 10px;
}
/*# sourceMappingURL=data:application/json;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIndlYnBhY2s6Ly8uL25vZGVfbW9kdWxlcy9AbmV4dGNsb3VkL3Z1ZS9kaXN0L2Fzc2V0cy9OY0hlYWRlck1lbnUtQmtwbUVhM00uY3NzIl0sIm5hbWVzIjpbXSwibWFwcGluZ3MiOiJBQUFBOzs7RUFHRTtBQUNGOzs7RUFHRTtBQUNGOztDQUVDO0FBQ0Q7RUFDRSxhQUFhO0VBQ2Isa0JBQWtCO0VBQ2xCLG9CQUFvQjtFQUNwQixtQkFBbUI7RUFDbkIsdUJBQXVCO0FBQ3pCOztBQUVBOzs7RUFHRTtBQUNGO0VBQ0Usa0JBQWtCO0VBQ2xCLDJCQUEyQjtFQUMzQiw0QkFBNEI7QUFDOUI7QUFDQTtFQUNFLDhDQUE4QztFQUM5Qyw0QkFBNEI7RUFDNUIsYUFBYTtFQUNiLHVCQUF1QjtFQUN2QiwrRUFBK0U7QUFDakY7QUFDQTtFQUNFLHdCQUF3QjtFQUN4QiwyQkFBMkI7QUFDN0I7QUFDQTs7RUFFRSx3Q0FBd0M7QUFDMUM7QUFDQTtFQUNFLFVBQVU7QUFDWjtBQUNBO0FBQ0E7SUFDSSxvQ0FBb0M7QUFDeEM7QUFDQTtJQUNJLHVEQUF1RDtBQUMzRDtBQUNBO0FBQ0E7RUFDRSxlQUFlO0VBQ2YsYUFBYTtFQUNiLHlCQUF5QjtFQUN6QixtQkFBbUI7RUFDbkIsc0JBQXNCO0VBQ3RCLGFBQWE7RUFDYiw0REFBNEQ7RUFDNUQseUNBQXlDO0VBQ3pDLDhDQUE4QztFQUM5QyxzREFBc0Q7QUFDeEQ7QUFDQTtFQUNFLGtCQUFrQjtFQUNsQixhQUFhO0VBQ2IsU0FBUztFQUNULG9DQUFvQztFQUNwQyxRQUFRO0VBQ1IsU0FBUztFQUNULFlBQVk7RUFDWixvQkFBb0I7RUFDcEIsOEJBQThCO0VBQzlCLGlEQUFpRDtBQUNuRDtBQUNBO0VBQ0UsY0FBYztFQUNkLFlBQVk7RUFDWiw2QkFBNkI7RUFDN0IscURBQXFEO0VBQ3JELGtEQUFrRDtBQUNwRDtBQUNBO0VBQ0UsaUJBQWlCO0FBQ25CIiwic291cmNlc0NvbnRlbnQiOlsiLyoqXG4gKiBTUERYLUZpbGVDb3B5cmlnaHRUZXh0OiAyMDE5IE5leHRjbG91ZCBHbWJIIGFuZCBOZXh0Y2xvdWQgY29udHJpYnV0b3JzXG4gKiBTUERYLUxpY2Vuc2UtSWRlbnRpZmllcjogQUdQTC0zLjAtb3ItbGF0ZXJcbiAqL1xuLyoqXG4gKiBTUERYLUZpbGVDb3B5cmlnaHRUZXh0OiAyMDIxIE5leHRjbG91ZCBHbWJIIGFuZCBOZXh0Y2xvdWQgY29udHJpYnV0b3JzXG4gKiBTUERYLUxpY2Vuc2UtSWRlbnRpZmllcjogQUdQTC0zLjAtb3ItbGF0ZXJcbiAqL1xuLypcbiogRW5zdXJlIHByb3BlciBhbGlnbm1lbnQgb2YgdGhlIHZ1ZSBtYXRlcmlhbCBpY29uc1xuKi9cbi5tYXRlcmlhbC1kZXNpZ24taWNvbltkYXRhLXYtZjAwZGVhYzddIHtcbiAgZGlzcGxheTogZmxleDtcbiAgYWxpZ24tc2VsZjogY2VudGVyO1xuICBqdXN0aWZ5LXNlbGY6IGNlbnRlcjtcbiAgYWxpZ24taXRlbXM6IGNlbnRlcjtcbiAganVzdGlmeS1jb250ZW50OiBjZW50ZXI7XG59XG5cbi8qIVxuICogU1BEWC1GaWxlQ29weXJpZ2h0VGV4dDogMjAyNCBOZXh0Y2xvdWQgR21iSCBhbmQgTmV4dGNsb3VkIGNvbnRyaWJ1dG9yc1xuICogU1BEWC1MaWNlbnNlLUlkZW50aWZpZXI6IEFHUEwtMy4wLW9yLWxhdGVyXG4gKi9cbi5oZWFkZXItbWVudVtkYXRhLXYtZjAwZGVhYzddIHtcbiAgcG9zaXRpb246IHJlbGF0aXZlO1xuICB3aWR0aDogdmFyKC0taGVhZGVyLWhlaWdodCk7XG4gIGhlaWdodDogdmFyKC0taGVhZGVyLWhlaWdodCk7XG59XG4uaGVhZGVyLW1lbnUgLmhlYWRlci1tZW51X190cmlnZ2VyW2RhdGEtdi1mMDBkZWFjN10ge1xuICAtLWJ1dHRvbi1zaXplOiB2YXIoLS1oZWFkZXItaGVpZ2h0KSAhaW1wb3J0YW50O1xuICBoZWlnaHQ6IHZhcigtLWhlYWRlci1oZWlnaHQpO1xuICBvcGFjaXR5OiAwLjg1O1xuICBmaWx0ZXI6IG5vbmUgIWltcG9ydGFudDtcbiAgY29sb3I6IHZhcigtLWNvbG9yLWJhY2tncm91bmQtcGxhaW4tdGV4dCwgdmFyKC0tY29sb3ItcHJpbWFyeS10ZXh0KSkgIWltcG9ydGFudDtcbn1cbi5oZWFkZXItbWVudSAuaGVhZGVyLW1lbnVfX3RyaWdnZXJbZGF0YS12LWYwMGRlYWM3XTpmb2N1cy12aXNpYmxlIHtcbiAgb3V0bGluZTogbm9uZSAhaW1wb3J0YW50O1xuICBib3gtc2hhZG93OiBub25lICFpbXBvcnRhbnQ7XG59XG4uaGVhZGVyLW1lbnUgLmhlYWRlci1tZW51X190cmlnZ2VyW2RhdGEtdi1mMDBkZWFjN10gLmJ1dHRvbi12dWVfX2ljb24gc3ZnLFxuLmhlYWRlci1tZW51IC5oZWFkZXItbWVudV9fdHJpZ2dlcltkYXRhLXYtZjAwZGVhYzddIC5idXR0b24tdnVlX19pY29uOm5vdCg6aGFzKHN2ZykpIHtcbiAgbWFzazogdmFyKC0taGVhZGVyLW1lbnUtaWNvbi1tYXNrLCBub25lKTtcbn1cbi5oZWFkZXItbWVudS0tb3BlbmVkIC5oZWFkZXItbWVudV9fdHJpZ2dlcltkYXRhLXYtZjAwZGVhYzddLCAuaGVhZGVyLW1lbnVfX3RyaWdnZXJbZGF0YS12LWYwMGRlYWM3XTpob3ZlciwgLmhlYWRlci1tZW51X190cmlnZ2VyW2RhdGEtdi1mMDBkZWFjN106Zm9jdXMsIC5oZWFkZXItbWVudV9fdHJpZ2dlcltkYXRhLXYtZjAwZGVhYzddOmFjdGl2ZSB7XG4gIG9wYWNpdHk6IDE7XG59XG5AbWVkaWEgb25seSBzY3JlZW4gYW5kIChtYXgtd2lkdGg6IDUxMnB4KSB7XG4uaGVhZGVyLW1lbnVbZGF0YS12LWYwMGRlYWM3XSB7XG4gICAgd2lkdGg6IHZhcigtLWRlZmF1bHQtY2xpY2thYmxlLWFyZWEpO1xufVxuLmhlYWRlci1tZW51IC5oZWFkZXItbWVudV9fdHJpZ2dlcltkYXRhLXYtZjAwZGVhYzddIHtcbiAgICAtLWJ1dHRvbi1zaXplOiB2YXIoLS1kZWZhdWx0LWNsaWNrYWJsZS1hcmVhKSAhaW1wb3J0YW50O1xufVxufVxuLmhlYWRlci1tZW51X193cmFwcGVyW2RhdGEtdi1mMDBkZWFjN10ge1xuICBwb3NpdGlvbjogZml4ZWQ7XG4gIHotaW5kZXg6IDIwMDA7XG4gIHRvcDogdmFyKC0taGVhZGVyLWhlaWdodCk7XG4gIGluc2V0LWlubGluZS1lbmQ6IDA7XG4gIGJveC1zaXppbmc6IGJvcmRlci1ib3g7XG4gIG1hcmdpbjogMCA4cHg7XG4gIGJvcmRlci1yYWRpdXM6IDAgMCB2YXIoLS1ib3JkZXItcmFkaXVzKSB2YXIoLS1ib3JkZXItcmFkaXVzKTtcbiAgYm9yZGVyLXJhZGl1czogdmFyKC0tYm9yZGVyLXJhZGl1cy1sYXJnZSk7XG4gIGJhY2tncm91bmQtY29sb3I6IHZhcigtLWNvbG9yLW1haW4tYmFja2dyb3VuZCk7XG4gIGZpbHRlcjogZHJvcC1zaGFkb3coMCAxcHggNXB4IHZhcigtLWNvbG9yLWJveC1zaGFkb3cpKTtcbn1cbi5oZWFkZXItbWVudV9fY2FycmV0W2RhdGEtdi1mMDBkZWFjN10ge1xuICBwb3NpdGlvbjogYWJzb2x1dGU7XG4gIHotaW5kZXg6IDIwMDE7XG4gIGJvdHRvbTogMDtcbiAgaW5zZXQtaW5saW5lLXN0YXJ0OiBjYWxjKDUwJSAtIDEwcHgpO1xuICB3aWR0aDogMDtcbiAgaGVpZ2h0OiAwO1xuICBjb250ZW50OiBcIiBcIjtcbiAgcG9pbnRlci1ldmVudHM6IG5vbmU7XG4gIGJvcmRlcjogMTBweCBzb2xpZCB0cmFuc3BhcmVudDtcbiAgYm9yZGVyLWJvdHRvbS1jb2xvcjogdmFyKC0tY29sb3ItbWFpbi1iYWNrZ3JvdW5kKTtcbn1cbi5oZWFkZXItbWVudV9fY29udGVudFtkYXRhLXYtZjAwZGVhYzddIHtcbiAgb3ZlcmZsb3c6IGF1dG87XG4gIHdpZHRoOiAzNTBweDtcbiAgbWF4LXdpZHRoOiBjYWxjKDEwMHZ3IC0gMTZweCk7XG4gIG1pbi1oZWlnaHQ6IGNhbGModmFyKC0tZGVmYXVsdC1jbGlja2FibGUtYXJlYSkgKiAxLjUpO1xuICBtYXgtaGVpZ2h0OiBjYWxjKDEwMHZoIC0gdmFyKC0taGVhZGVyLWhlaWdodCkgKiAyKTtcbn1cbi5oZWFkZXItbWVudV9fY29udGVudFtkYXRhLXYtZjAwZGVhYzddIC5lbXB0eS1jb250ZW50IHtcbiAgbWFyZ2luOiAxMnZoIDEwcHg7XG59Il0sInNvdXJjZVJvb3QiOiIifQ== */</style><style>/**
* SPDX-FileCopyrightText: 2019 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/**
* SPDX-FileCopyrightText: 2021 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/*
* Ensure proper alignment of the vue material icons
*/
.material-design-icon[data-v-86e09254] {
display: flex;
align-self: center;
justify-self: center;
align-items: center;
justify-content: center;
}

/**
* SPDX-FileCopyrightText: 2019 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
li.action[data-v-86e09254]:hover, li.action.active[data-v-86e09254] {
border-radius: 6px;
padding: 0;
}
li.action[data-v-86e09254]:hover {
background-color: var(--color-background-hover);
}
.action-link[data-v-86e09254] {
display: flex;
align-items: flex-start;
width: 100%;
height: auto;
margin: 0;
padding: 0;
padding-inline-end: calc((var(--default-clickable-area) - 16px) / 2);
box-sizing: border-box;
cursor: pointer;
white-space: nowrap;
color: var(--color-main-text);
border: 0;
border-radius: 0;
background-color: transparent;
box-shadow: none;
font-weight: normal;
font-size: var(--default-font-size);
line-height: var(--default-clickable-area);
}
.action-link > span[data-v-86e09254] {
cursor: pointer;
white-space: nowrap;
}
.action-link__icon[data-v-86e09254] {
width: var(--default-clickable-area);
height: var(--default-clickable-area);
opacity: 1;
background-position: calc((var(--default-clickable-area) - 16px) / 2) center;
background-size: 16px;
background-repeat: no-repeat;
}
.action-link[data-v-86e09254] .material-design-icon {
width: var(--default-clickable-area);
height: var(--default-clickable-area);
opacity: 1;
}
.action-link[data-v-86e09254] .material-design-icon .material-design-icon__svg {
vertical-align: middle;
}
.action-link__longtext-wrapper[data-v-86e09254], .action-link__longtext[data-v-86e09254] {
max-width: 220px;
line-height: 1.6em;
padding: calc((var(--default-clickable-area) - 1.6em) / 2) 0;
cursor: pointer;
text-align: start;
overflow: hidden;
text-overflow: ellipsis;
}
.action-link__longtext[data-v-86e09254] {
cursor: pointer;
white-space: pre-wrap !important;
}
.action-link__name[data-v-86e09254] {
font-weight: bold;
text-overflow: ellipsis;
overflow: hidden;
white-space: nowrap;
max-width: 100%;
display: block;
}
.action-link__description[data-v-86e09254] {
display: block;
white-space: pre-wrap;
font-size: var(--font-size-small);
line-height: var(--default-line-height);
color: var(--color-text-maxcontrast);
cursor: pointer;
}
.action-link__menu-icon[data-v-86e09254] {
margin-inline: auto calc((var(--default-clickable-area) - 16px) / 2 * -1);
}
/*# sourceMappingURL=data:application/json;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIndlYnBhY2s6Ly8uL25vZGVfbW9kdWxlcy9AbmV4dGNsb3VkL3Z1ZS9kaXN0L2Fzc2V0cy9OY0FjdGlvbkxpbmstQnRwSklidkkuY3NzIl0sIm5hbWVzIjpbXSwibWFwcGluZ3MiOiJBQUFBOzs7RUFHRTtBQUNGOzs7RUFHRTtBQUNGOztDQUVDO0FBQ0Q7RUFDRSxhQUFhO0VBQ2Isa0JBQWtCO0VBQ2xCLG9CQUFvQjtFQUNwQixtQkFBbUI7RUFDbkIsdUJBQXVCO0FBQ3pCOztBQUVBOzs7RUFHRTtBQUNGO0VBQ0Usa0JBQWtCO0VBQ2xCLFVBQVU7QUFDWjtBQUNBO0VBQ0UsK0NBQStDO0FBQ2pEO0FBQ0E7RUFDRSxhQUFhO0VBQ2IsdUJBQXVCO0VBQ3ZCLFdBQVc7RUFDWCxZQUFZO0VBQ1osU0FBUztFQUNULFVBQVU7RUFDVixvRUFBb0U7RUFDcEUsc0JBQXNCO0VBQ3RCLGVBQWU7RUFDZixtQkFBbUI7RUFDbkIsNkJBQTZCO0VBQzdCLFNBQVM7RUFDVCxnQkFBZ0I7RUFDaEIsNkJBQTZCO0VBQzdCLGdCQUFnQjtFQUNoQixtQkFBbUI7RUFDbkIsbUNBQW1DO0VBQ25DLDBDQUEwQztBQUM1QztBQUNBO0VBQ0UsZUFBZTtFQUNmLG1CQUFtQjtBQUNyQjtBQUNBO0VBQ0Usb0NBQW9DO0VBQ3BDLHFDQUFxQztFQUNyQyxVQUFVO0VBQ1YsNEVBQTRFO0VBQzVFLHFCQUFxQjtFQUNyQiw0QkFBNEI7QUFDOUI7QUFDQTtFQUNFLG9DQUFvQztFQUNwQyxxQ0FBcUM7RUFDckMsVUFBVTtBQUNaO0FBQ0E7RUFDRSxzQkFBc0I7QUFDeEI7QUFDQTtFQUNFLGdCQUFnQjtFQUNoQixrQkFBa0I7RUFDbEIsNERBQTREO0VBQzVELGVBQWU7RUFDZixpQkFBaUI7RUFDakIsZ0JBQWdCO0VBQ2hCLHVCQUF1QjtBQUN6QjtBQUNBO0VBQ0UsZUFBZTtFQUNmLGdDQUFnQztBQUNsQztBQUNBO0VBQ0UsaUJBQWlCO0VBQ2pCLHVCQUF1QjtFQUN2QixnQkFBZ0I7RUFDaEIsbUJBQW1CO0VBQ25CLGVBQWU7RUFDZixjQUFjO0FBQ2hCO0FBQ0E7RUFDRSxjQUFjO0VBQ2QscUJBQXFCO0VBQ3JCLGlDQUFpQztFQUNqQyx1Q0FBdUM7RUFDdkMsb0NBQW9DO0VBQ3BDLGVBQWU7QUFDakI7QUFDQTtFQUNFLHlFQUF5RTtBQUMzRSIsInNvdXJjZXNDb250ZW50IjpbIi8qKlxuICogU1BEWC1GaWxlQ29weXJpZ2h0VGV4dDogMjAxOSBOZXh0Y2xvdWQgR21iSCBhbmQgTmV4dGNsb3VkIGNvbnRyaWJ1dG9yc1xuICogU1BEWC1MaWNlbnNlLUlkZW50aWZpZXI6IEFHUEwtMy4wLW9yLWxhdGVyXG4gKi9cbi8qKlxuICogU1BEWC1GaWxlQ29weXJpZ2h0VGV4dDogMjAyMSBOZXh0Y2xvdWQgR21iSCBhbmQgTmV4dGNsb3VkIGNvbnRyaWJ1dG9yc1xuICogU1BEWC1MaWNlbnNlLUlkZW50aWZpZXI6IEFHUEwtMy4wLW9yLWxhdGVyXG4gKi9cbi8qXG4qIEVuc3VyZSBwcm9wZXIgYWxpZ25tZW50IG9mIHRoZSB2dWUgbWF0ZXJpYWwgaWNvbnNcbiovXG4ubWF0ZXJpYWwtZGVzaWduLWljb25bZGF0YS12LTg2ZTA5MjU0XSB7XG4gIGRpc3BsYXk6IGZsZXg7XG4gIGFsaWduLXNlbGY6IGNlbnRlcjtcbiAganVzdGlmeS1zZWxmOiBjZW50ZXI7XG4gIGFsaWduLWl0ZW1zOiBjZW50ZXI7XG4gIGp1c3RpZnktY29udGVudDogY2VudGVyO1xufVxuXG4vKipcbiAqIFNQRFgtRmlsZUNvcHlyaWdodFRleHQ6IDIwMTkgTmV4dGNsb3VkIEdtYkggYW5kIE5leHRjbG91ZCBjb250cmlidXRvcnNcbiAqIFNQRFgtTGljZW5zZS1JZGVudGlmaWVyOiBBR1BMLTMuMC1vci1sYXRlclxuICovXG5saS5hY3Rpb25bZGF0YS12LTg2ZTA5MjU0XTpob3ZlciwgbGkuYWN0aW9uLmFjdGl2ZVtkYXRhLXYtODZlMDkyNTRdIHtcbiAgYm9yZGVyLXJhZGl1czogNnB4O1xuICBwYWRkaW5nOiAwO1xufVxubGkuYWN0aW9uW2RhdGEtdi04NmUwOTI1NF06aG92ZXIge1xuICBiYWNrZ3JvdW5kLWNvbG9yOiB2YXIoLS1jb2xvci1iYWNrZ3JvdW5kLWhvdmVyKTtcbn1cbi5hY3Rpb24tbGlua1tkYXRhLXYtODZlMDkyNTRdIHtcbiAgZGlzcGxheTogZmxleDtcbiAgYWxpZ24taXRlbXM6IGZsZXgtc3RhcnQ7XG4gIHdpZHRoOiAxMDAlO1xuICBoZWlnaHQ6IGF1dG87XG4gIG1hcmdpbjogMDtcbiAgcGFkZGluZzogMDtcbiAgcGFkZGluZy1pbmxpbmUtZW5kOiBjYWxjKCh2YXIoLS1kZWZhdWx0LWNsaWNrYWJsZS1hcmVhKSAtIDE2cHgpIC8gMik7XG4gIGJveC1zaXppbmc6IGJvcmRlci1ib3g7XG4gIGN1cnNvcjogcG9pbnRlcjtcbiAgd2hpdGUtc3BhY2U6IG5vd3JhcDtcbiAgY29sb3I6IHZhcigtLWNvbG9yLW1haW4tdGV4dCk7XG4gIGJvcmRlcjogMDtcbiAgYm9yZGVyLXJhZGl1czogMDtcbiAgYmFja2dyb3VuZC1jb2xvcjogdHJhbnNwYXJlbnQ7XG4gIGJveC1zaGFkb3c6IG5vbmU7XG4gIGZvbnQtd2VpZ2h0OiBub3JtYWw7XG4gIGZvbnQtc2l6ZTogdmFyKC0tZGVmYXVsdC1mb250LXNpemUpO1xuICBsaW5lLWhlaWdodDogdmFyKC0tZGVmYXVsdC1jbGlja2FibGUtYXJlYSk7XG59XG4uYWN0aW9uLWxpbmsgPiBzcGFuW2RhdGEtdi04NmUwOTI1NF0ge1xuICBjdXJzb3I6IHBvaW50ZXI7XG4gIHdoaXRlLXNwYWNlOiBub3dyYXA7XG59XG4uYWN0aW9uLWxpbmtfX2ljb25bZGF0YS12LTg2ZTA5MjU0XSB7XG4gIHdpZHRoOiB2YXIoLS1kZWZhdWx0LWNsaWNrYWJsZS1hcmVhKTtcbiAgaGVpZ2h0OiB2YXIoLS1kZWZhdWx0LWNsaWNrYWJsZS1hcmVhKTtcbiAgb3BhY2l0eTogMTtcbiAgYmFja2dyb3VuZC1wb3NpdGlvbjogY2FsYygodmFyKC0tZGVmYXVsdC1jbGlja2FibGUtYXJlYSkgLSAxNnB4KSAvIDIpIGNlbnRlcjtcbiAgYmFja2dyb3VuZC1zaXplOiAxNnB4O1xuICBiYWNrZ3JvdW5kLXJlcGVhdDogbm8tcmVwZWF0O1xufVxuLmFjdGlvbi1saW5rW2RhdGEtdi04NmUwOTI1NF0gLm1hdGVyaWFsLWRlc2lnbi1pY29uIHtcbiAgd2lkdGg6IHZhcigtLWRlZmF1bHQtY2xpY2thYmxlLWFyZWEpO1xuICBoZWlnaHQ6IHZhcigtLWRlZmF1bHQtY2xpY2thYmxlLWFyZWEpO1xuICBvcGFjaXR5OiAxO1xufVxuLmFjdGlvbi1saW5rW2RhdGEtdi04NmUwOTI1NF0gLm1hdGVyaWFsLWRlc2lnbi1pY29uIC5tYXRlcmlhbC1kZXNpZ24taWNvbl9fc3ZnIHtcbiAgdmVydGljYWwtYWxpZ246IG1pZGRsZTtcbn1cbi5hY3Rpb24tbGlua19fbG9uZ3RleHQtd3JhcHBlcltkYXRhLXYtODZlMDkyNTRdLCAuYWN0aW9uLWxpbmtfX2xvbmd0ZXh0W2RhdGEtdi04NmUwOTI1NF0ge1xuICBtYXgtd2lkdGg6IDIyMHB4O1xuICBsaW5lLWhlaWdodDogMS42ZW07XG4gIHBhZGRpbmc6IGNhbGMoKHZhcigtLWRlZmF1bHQtY2xpY2thYmxlLWFyZWEpIC0gMS42ZW0pIC8gMikgMDtcbiAgY3Vyc29yOiBwb2ludGVyO1xuICB0ZXh0LWFsaWduOiBzdGFydDtcbiAgb3ZlcmZsb3c6IGhpZGRlbjtcbiAgdGV4dC1vdmVyZmxvdzogZWxsaXBzaXM7XG59XG4uYWN0aW9uLWxpbmtfX2xvbmd0ZXh0W2RhdGEtdi04NmUwOTI1NF0ge1xuICBjdXJzb3I6IHBvaW50ZXI7XG4gIHdoaXRlLXNwYWNlOiBwcmUtd3JhcCAhaW1wb3J0YW50O1xufVxuLmFjdGlvbi1saW5rX19uYW1lW2RhdGEtdi04NmUwOTI1NF0ge1xuICBmb250LXdlaWdodDogYm9sZDtcbiAgdGV4dC1vdmVyZmxvdzogZWxsaXBzaXM7XG4gIG92ZXJmbG93OiBoaWRkZW47XG4gIHdoaXRlLXNwYWNlOiBub3dyYXA7XG4gIG1heC13aWR0aDogMTAwJTtcbiAgZGlzcGxheTogYmxvY2s7XG59XG4uYWN0aW9uLWxpbmtfX2Rlc2NyaXB0aW9uW2RhdGEtdi04NmUwOTI1NF0ge1xuICBkaXNwbGF5OiBibG9jaztcbiAgd2hpdGUtc3BhY2U6IHByZS13cmFwO1xuICBmb250LXNpemU6IHZhcigtLWZvbnQtc2l6ZS1zbWFsbCk7XG4gIGxpbmUtaGVpZ2h0OiB2YXIoLS1kZWZhdWx0LWxpbmUtaGVpZ2h0KTtcbiAgY29sb3I6IHZhcigtLWNvbG9yLXRleHQtbWF4Y29udHJhc3QpO1xuICBjdXJzb3I6IHBvaW50ZXI7XG59XG4uYWN0aW9uLWxpbmtfX21lbnUtaWNvbltkYXRhLXYtODZlMDkyNTRdIHtcbiAgbWFyZ2luLWlubGluZTogYXV0byBjYWxjKCh2YXIoLS1kZWZhdWx0LWNsaWNrYWJsZS1hcmVhKSAtIDE2cHgpIC8gMiAqIC0xKTtcbn0iXSwic291cmNlUm9vdCI6IiJ9 */</style><style>/**
* SPDX-FileCopyrightText: 2019 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/**
* SPDX-FileCopyrightText: 2021 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/*
* Ensure proper alignment of the vue material icons
*/
.material-design-icon[data-v-2fe7eb92] {
display: flex;
align-self: center;
justify-self: center;
align-items: center;
justify-content: center;
}

/**
* SPDX-FileCopyrightText: 2019 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
li.action[data-v-2fe7eb92]:hover, li.action.active[data-v-2fe7eb92] {
border-radius: 6px;
padding: 0;
}
li.action[data-v-2fe7eb92]:hover {
background-color: var(--color-background-hover);
}
.action-text[data-v-2fe7eb92] {
display: flex;
align-items: flex-start;
width: 100%;
height: auto;
margin: 0;
padding: 0;
padding-inline-end: calc((var(--default-clickable-area) - 16px) / 2);
box-sizing: border-box;
cursor: pointer;
white-space: nowrap;
color: var(--color-main-text);
border: 0;
border-radius: 0;
background-color: transparent;
box-shadow: none;
font-weight: normal;
font-size: var(--default-font-size);
line-height: var(--default-clickable-area);
}
.action-text > span[data-v-2fe7eb92] {
cursor: pointer;
white-space: nowrap;
}
.action-text__icon[data-v-2fe7eb92] {
width: var(--default-clickable-area);
height: var(--default-clickable-area);
opacity: 1;
background-position: calc((var(--default-clickable-area) - 16px) / 2) center;
background-size: 16px;
background-repeat: no-repeat;
}
.action-text[data-v-2fe7eb92] .material-design-icon {
width: var(--default-clickable-area);
height: var(--default-clickable-area);
opacity: 1;
}
.action-text[data-v-2fe7eb92] .material-design-icon .material-design-icon__svg {
vertical-align: middle;
}
.action-text__longtext-wrapper[data-v-2fe7eb92], .action-text__longtext[data-v-2fe7eb92] {
max-width: 220px;
line-height: 1.6em;
padding: calc((var(--default-clickable-area) - 1.6em) / 2) 0;
cursor: pointer;
text-align: start;
overflow: hidden;
text-overflow: ellipsis;
}
.action-text__longtext[data-v-2fe7eb92] {
cursor: pointer;
white-space: pre-wrap !important;
}
.action-text__name[data-v-2fe7eb92] {
font-weight: bold;
text-overflow: ellipsis;
overflow: hidden;
white-space: nowrap;
max-width: 100%;
display: block;
}
.action-text__description[data-v-2fe7eb92] {
display: block;
white-space: pre-wrap;
font-size: var(--font-size-small);
line-height: var(--default-line-height);
color: var(--color-text-maxcontrast);
cursor: pointer;
}
.action-text__menu-icon[data-v-2fe7eb92] {
margin-inline: auto calc((var(--default-clickable-area) - 16px) / 2 * -1);
}
.action--disabled[data-v-2fe7eb92] {
pointer-events: none;
opacity: 0.5;
}
.action--disabled[data-v-2fe7eb92]:hover, .action--disabled[data-v-2fe7eb92]:focus {
cursor: default;
opacity: 0.5;
}
.action--disabled *[data-v-2fe7eb92] {
opacity: 1 !important;
}
.action-text[data-v-2fe7eb92],
.action-text span[data-v-2fe7eb92] {
cursor: default;
}
/*# sourceMappingURL=data:application/json;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIndlYnBhY2s6Ly8uL25vZGVfbW9kdWxlcy9AbmV4dGNsb3VkL3Z1ZS9kaXN0L2Fzc2V0cy9OY0FjdGlvblRleHQtSU1Pa250UGkuY3NzIl0sIm5hbWVzIjpbXSwibWFwcGluZ3MiOiJBQUFBOzs7RUFHRTtBQUNGOzs7RUFHRTtBQUNGOztDQUVDO0FBQ0Q7RUFDRSxhQUFhO0VBQ2Isa0JBQWtCO0VBQ2xCLG9CQUFvQjtFQUNwQixtQkFBbUI7RUFDbkIsdUJBQXVCO0FBQ3pCOztBQUVBOzs7RUFHRTtBQUNGO0VBQ0Usa0JBQWtCO0VBQ2xCLFVBQVU7QUFDWjtBQUNBO0VBQ0UsK0NBQStDO0FBQ2pEO0FBQ0E7RUFDRSxhQUFhO0VBQ2IsdUJBQXVCO0VBQ3ZCLFdBQVc7RUFDWCxZQUFZO0VBQ1osU0FBUztFQUNULFVBQVU7RUFDVixvRUFBb0U7RUFDcEUsc0JBQXNCO0VBQ3RCLGVBQWU7RUFDZixtQkFBbUI7RUFDbkIsNkJBQTZCO0VBQzdCLFNBQVM7RUFDVCxnQkFBZ0I7RUFDaEIsNkJBQTZCO0VBQzdCLGdCQUFnQjtFQUNoQixtQkFBbUI7RUFDbkIsbUNBQW1DO0VBQ25DLDBDQUEwQztBQUM1QztBQUNBO0VBQ0UsZUFBZTtFQUNmLG1CQUFtQjtBQUNyQjtBQUNBO0VBQ0Usb0NBQW9DO0VBQ3BDLHFDQUFxQztFQUNyQyxVQUFVO0VBQ1YsNEVBQTRFO0VBQzVFLHFCQUFxQjtFQUNyQiw0QkFBNEI7QUFDOUI7QUFDQTtFQUNFLG9DQUFvQztFQUNwQyxxQ0FBcUM7RUFDckMsVUFBVTtBQUNaO0FBQ0E7RUFDRSxzQkFBc0I7QUFDeEI7QUFDQTtFQUNFLGdCQUFnQjtFQUNoQixrQkFBa0I7RUFDbEIsNERBQTREO0VBQzVELGVBQWU7RUFDZixpQkFBaUI7RUFDakIsZ0JBQWdCO0VBQ2hCLHVCQUF1QjtBQUN6QjtBQUNBO0VBQ0UsZUFBZTtFQUNmLGdDQUFnQztBQUNsQztBQUNBO0VBQ0UsaUJBQWlCO0VBQ2pCLHVCQUF1QjtFQUN2QixnQkFBZ0I7RUFDaEIsbUJBQW1CO0VBQ25CLGVBQWU7RUFDZixjQUFjO0FBQ2hCO0FBQ0E7RUFDRSxjQUFjO0VBQ2QscUJBQXFCO0VBQ3JCLGlDQUFpQztFQUNqQyx1Q0FBdUM7RUFDdkMsb0NBQW9DO0VBQ3BDLGVBQWU7QUFDakI7QUFDQTtFQUNFLHlFQUF5RTtBQUMzRTtBQUNBO0VBQ0Usb0JBQW9CO0VBQ3BCLFlBQVk7QUFDZDtBQUNBO0VBQ0UsZUFBZTtFQUNmLFlBQVk7QUFDZDtBQUNBO0VBQ0UscUJBQXFCO0FBQ3ZCO0FBQ0E7O0VBRUUsZUFBZTtBQUNqQiIsInNvdXJjZXNDb250ZW50IjpbIi8qKlxuICogU1BEWC1GaWxlQ29weXJpZ2h0VGV4dDogMjAxOSBOZXh0Y2xvdWQgR21iSCBhbmQgTmV4dGNsb3VkIGNvbnRyaWJ1dG9yc1xuICogU1BEWC1MaWNlbnNlLUlkZW50aWZpZXI6IEFHUEwtMy4wLW9yLWxhdGVyXG4gKi9cbi8qKlxuICogU1BEWC1GaWxlQ29weXJpZ2h0VGV4dDogMjAyMSBOZXh0Y2xvdWQgR21iSCBhbmQgTmV4dGNsb3VkIGNvbnRyaWJ1dG9yc1xuICogU1BEWC1MaWNlbnNlLUlkZW50aWZpZXI6IEFHUEwtMy4wLW9yLWxhdGVyXG4gKi9cbi8qXG4qIEVuc3VyZSBwcm9wZXIgYWxpZ25tZW50IG9mIHRoZSB2dWUgbWF0ZXJpYWwgaWNvbnNcbiovXG4ubWF0ZXJpYWwtZGVzaWduLWljb25bZGF0YS12LTJmZTdlYjkyXSB7XG4gIGRpc3BsYXk6IGZsZXg7XG4gIGFsaWduLXNlbGY6IGNlbnRlcjtcbiAganVzdGlmeS1zZWxmOiBjZW50ZXI7XG4gIGFsaWduLWl0ZW1zOiBjZW50ZXI7XG4gIGp1c3RpZnktY29udGVudDogY2VudGVyO1xufVxuXG4vKipcbiAqIFNQRFgtRmlsZUNvcHlyaWdodFRleHQ6IDIwMTkgTmV4dGNsb3VkIEdtYkggYW5kIE5leHRjbG91ZCBjb250cmlidXRvcnNcbiAqIFNQRFgtTGljZW5zZS1JZGVudGlmaWVyOiBBR1BMLTMuMC1vci1sYXRlclxuICovXG5saS5hY3Rpb25bZGF0YS12LTJmZTdlYjkyXTpob3ZlciwgbGkuYWN0aW9uLmFjdGl2ZVtkYXRhLXYtMmZlN2ViOTJdIHtcbiAgYm9yZGVyLXJhZGl1czogNnB4O1xuICBwYWRkaW5nOiAwO1xufVxubGkuYWN0aW9uW2RhdGEtdi0yZmU3ZWI5Ml06aG92ZXIge1xuICBiYWNrZ3JvdW5kLWNvbG9yOiB2YXIoLS1jb2xvci1iYWNrZ3JvdW5kLWhvdmVyKTtcbn1cbi5hY3Rpb24tdGV4dFtkYXRhLXYtMmZlN2ViOTJdIHtcbiAgZGlzcGxheTogZmxleDtcbiAgYWxpZ24taXRlbXM6IGZsZXgtc3RhcnQ7XG4gIHdpZHRoOiAxMDAlO1xuICBoZWlnaHQ6IGF1dG87XG4gIG1hcmdpbjogMDtcbiAgcGFkZGluZzogMDtcbiAgcGFkZGluZy1pbmxpbmUtZW5kOiBjYWxjKCh2YXIoLS1kZWZhdWx0LWNsaWNrYWJsZS1hcmVhKSAtIDE2cHgpIC8gMik7XG4gIGJveC1zaXppbmc6IGJvcmRlci1ib3g7XG4gIGN1cnNvcjogcG9pbnRlcjtcbiAgd2hpdGUtc3BhY2U6IG5vd3JhcDtcbiAgY29sb3I6IHZhcigtLWNvbG9yLW1haW4tdGV4dCk7XG4gIGJvcmRlcjogMDtcbiAgYm9yZGVyLXJhZGl1czogMDtcbiAgYmFja2dyb3VuZC1jb2xvcjogdHJhbnNwYXJlbnQ7XG4gIGJveC1zaGFkb3c6IG5vbmU7XG4gIGZvbnQtd2VpZ2h0OiBub3JtYWw7XG4gIGZvbnQtc2l6ZTogdmFyKC0tZGVmYXVsdC1mb250LXNpemUpO1xuICBsaW5lLWhlaWdodDogdmFyKC0tZGVmYXVsdC1jbGlja2FibGUtYXJlYSk7XG59XG4uYWN0aW9uLXRleHQgPiBzcGFuW2RhdGEtdi0yZmU3ZWI5Ml0ge1xuICBjdXJzb3I6IHBvaW50ZXI7XG4gIHdoaXRlLXNwYWNlOiBub3dyYXA7XG59XG4uYWN0aW9uLXRleHRfX2ljb25bZGF0YS12LTJmZTdlYjkyXSB7XG4gIHdpZHRoOiB2YXIoLS1kZWZhdWx0LWNsaWNrYWJsZS1hcmVhKTtcbiAgaGVpZ2h0OiB2YXIoLS1kZWZhdWx0LWNsaWNrYWJsZS1hcmVhKTtcbiAgb3BhY2l0eTogMTtcbiAgYmFja2dyb3VuZC1wb3NpdGlvbjogY2FsYygodmFyKC0tZGVmYXVsdC1jbGlja2FibGUtYXJlYSkgLSAxNnB4KSAvIDIpIGNlbnRlcjtcbiAgYmFja2dyb3VuZC1zaXplOiAxNnB4O1xuICBiYWNrZ3JvdW5kLXJlcGVhdDogbm8tcmVwZWF0O1xufVxuLmFjdGlvbi10ZXh0W2RhdGEtdi0yZmU3ZWI5Ml0gLm1hdGVyaWFsLWRlc2lnbi1pY29uIHtcbiAgd2lkdGg6IHZhcigtLWRlZmF1bHQtY2xpY2thYmxlLWFyZWEpO1xuICBoZWlnaHQ6IHZhcigtLWRlZmF1bHQtY2xpY2thYmxlLWFyZWEpO1xuICBvcGFjaXR5OiAxO1xufVxuLmFjdGlvbi10ZXh0W2RhdGEtdi0yZmU3ZWI5Ml0gLm1hdGVyaWFsLWRlc2lnbi1pY29uIC5tYXRlcmlhbC1kZXNpZ24taWNvbl9fc3ZnIHtcbiAgdmVydGljYWwtYWxpZ246IG1pZGRsZTtcbn1cbi5hY3Rpb24tdGV4dF9fbG9uZ3RleHQtd3JhcHBlcltkYXRhLXYtMmZlN2ViOTJdLCAuYWN0aW9uLXRleHRfX2xvbmd0ZXh0W2RhdGEtdi0yZmU3ZWI5Ml0ge1xuICBtYXgtd2lkdGg6IDIyMHB4O1xuICBsaW5lLWhlaWdodDogMS42ZW07XG4gIHBhZGRpbmc6IGNhbGMoKHZhcigtLWRlZmF1bHQtY2xpY2thYmxlLWFyZWEpIC0gMS42ZW0pIC8gMikgMDtcbiAgY3Vyc29yOiBwb2ludGVyO1xuICB0ZXh0LWFsaWduOiBzdGFydDtcbiAgb3ZlcmZsb3c6IGhpZGRlbjtcbiAgdGV4dC1vdmVyZmxvdzogZWxsaXBzaXM7XG59XG4uYWN0aW9uLXRleHRfX2xvbmd0ZXh0W2RhdGEtdi0yZmU3ZWI5Ml0ge1xuICBjdXJzb3I6IHBvaW50ZXI7XG4gIHdoaXRlLXNwYWNlOiBwcmUtd3JhcCAhaW1wb3J0YW50O1xufVxuLmFjdGlvbi10ZXh0X19uYW1lW2RhdGEtdi0yZmU3ZWI5Ml0ge1xuICBmb250LXdlaWdodDogYm9sZDtcbiAgdGV4dC1vdmVyZmxvdzogZWxsaXBzaXM7XG4gIG92ZXJmbG93OiBoaWRkZW47XG4gIHdoaXRlLXNwYWNlOiBub3dyYXA7XG4gIG1heC13aWR0aDogMTAwJTtcbiAgZGlzcGxheTogYmxvY2s7XG59XG4uYWN0aW9uLXRleHRfX2Rlc2NyaXB0aW9uW2RhdGEtdi0yZmU3ZWI5Ml0ge1xuICBkaXNwbGF5OiBibG9jaztcbiAgd2hpdGUtc3BhY2U6IHByZS13cmFwO1xuICBmb250LXNpemU6IHZhcigtLWZvbnQtc2l6ZS1zbWFsbCk7XG4gIGxpbmUtaGVpZ2h0OiB2YXIoLS1kZWZhdWx0LWxpbmUtaGVpZ2h0KTtcbiAgY29sb3I6IHZhcigtLWNvbG9yLXRleHQtbWF4Y29udHJhc3QpO1xuICBjdXJzb3I6IHBvaW50ZXI7XG59XG4uYWN0aW9uLXRleHRfX21lbnUtaWNvbltkYXRhLXYtMmZlN2ViOTJdIHtcbiAgbWFyZ2luLWlubGluZTogYXV0byBjYWxjKCh2YXIoLS1kZWZhdWx0LWNsaWNrYWJsZS1hcmVhKSAtIDE2cHgpIC8gMiAqIC0xKTtcbn1cbi5hY3Rpb24tLWRpc2FibGVkW2RhdGEtdi0yZmU3ZWI5Ml0ge1xuICBwb2ludGVyLWV2ZW50czogbm9uZTtcbiAgb3BhY2l0eTogMC41O1xufVxuLmFjdGlvbi0tZGlzYWJsZWRbZGF0YS12LTJmZTdlYjkyXTpob3ZlciwgLmFjdGlvbi0tZGlzYWJsZWRbZGF0YS12LTJmZTdlYjkyXTpmb2N1cyB7XG4gIGN1cnNvcjogZGVmYXVsdDtcbiAgb3BhY2l0eTogMC41O1xufVxuLmFjdGlvbi0tZGlzYWJsZWQgKltkYXRhLXYtMmZlN2ViOTJdIHtcbiAgb3BhY2l0eTogMSAhaW1wb3J0YW50O1xufVxuLmFjdGlvbi10ZXh0W2RhdGEtdi0yZmU3ZWI5Ml0sXG4uYWN0aW9uLXRleHQgc3BhbltkYXRhLXYtMmZlN2ViOTJdIHtcbiAgY3Vyc29yOiBkZWZhdWx0O1xufSJdLCJzb3VyY2VSb290IjoiIn0= */</style><style>/**
* SPDX-FileCopyrightText: 2019 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/**
* SPDX-FileCopyrightText: 2021 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/*
* Ensure proper alignment of the vue material icons
*/
.material-design-icon[data-v-5b4c6c71] {
display: flex;
align-self: center;
justify-self: center;
align-items: center;
justify-content: center;
}

/**
* SPDX-FileCopyrightText: 2019 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
li.action[data-v-5b4c6c71]:hover, li.action.active[data-v-5b4c6c71] {
border-radius: 6px;
padding: 0;
}
li.action[data-v-5b4c6c71]:hover {
background-color: var(--color-background-hover);
}
.action--disabled[data-v-5b4c6c71] {
pointer-events: none;
opacity: 0.5;
}
.action--disabled[data-v-5b4c6c71]:hover, .action--disabled[data-v-5b4c6c71]:focus {
cursor: default;
opacity: 0.5;
}
.action--disabled *[data-v-5b4c6c71] {
opacity: 1 !important;
}
.action-button[data-v-5b4c6c71] {
display: flex;
align-items: flex-start;
width: 100%;
height: auto;
margin: 0;
padding: 0;
padding-inline-end: calc((var(--default-clickable-area) - 16px) / 2);
box-sizing: border-box;
cursor: pointer;
white-space: nowrap;
color: var(--color-main-text);
border: 0;
border-radius: 0;
background-color: transparent;
box-shadow: none;
font-weight: normal;
font-size: var(--default-font-size);
line-height: var(--default-clickable-area);
}
.action-button > span[data-v-5b4c6c71] {
cursor: pointer;
white-space: nowrap;
}
.action-button__icon[data-v-5b4c6c71] {
width: var(--default-clickable-area);
height: var(--default-clickable-area);
opacity: 1;
background-position: calc((var(--default-clickable-area) - 16px) / 2) center;
background-size: 16px;
background-repeat: no-repeat;
}
.action-button[data-v-5b4c6c71] .material-design-icon {
width: var(--default-clickable-area);
height: var(--default-clickable-area);
opacity: 1;
}
.action-button[data-v-5b4c6c71] .material-design-icon .material-design-icon__svg {
vertical-align: middle;
}
.action-button__longtext-wrapper[data-v-5b4c6c71], .action-button__longtext[data-v-5b4c6c71] {
max-width: 220px;
line-height: 1.6em;
padding: calc((var(--default-clickable-area) - 1.6em) / 2) 0;
cursor: pointer;
text-align: start;
overflow: hidden;
text-overflow: ellipsis;
}
.action-button__longtext[data-v-5b4c6c71] {
cursor: pointer;
white-space: pre-wrap !important;
}
.action-button__name[data-v-5b4c6c71] {
font-weight: bold;
text-overflow: ellipsis;
overflow: hidden;
white-space: nowrap;
max-width: 100%;
display: block;
}
.action-button__description[data-v-5b4c6c71] {
display: block;
white-space: pre-wrap;
font-size: var(--font-size-small);
line-height: var(--default-line-height);
color: var(--color-text-maxcontrast);
cursor: pointer;
}
.action-button__menu-icon[data-v-5b4c6c71] {
margin-inline: auto calc((var(--default-clickable-area) - 16px) / 2 * -1);
}
.action-button__pressed-icon[data-v-5b4c6c71] {
margin-inline: auto calc((var(--default-clickable-area) - 16px) / 2 * -1);
}
.action-button *[data-v-5b4c6c71] {
cursor: pointer;
}
/*# sourceMappingURL=data:application/json;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIndlYnBhY2s6Ly8uL25vZGVfbW9kdWxlcy9AbmV4dGNsb3VkL3Z1ZS9kaXN0L2Fzc2V0cy9OY0FjdGlvbkJ1dHRvbi1DRzRWOWI1Yi5jc3MiXSwibmFtZXMiOltdLCJtYXBwaW5ncyI6IkFBQUE7OztFQUdFO0FBQ0Y7OztFQUdFO0FBQ0Y7O0NBRUM7QUFDRDtFQUNFLGFBQWE7RUFDYixrQkFBa0I7RUFDbEIsb0JBQW9CO0VBQ3BCLG1CQUFtQjtFQUNuQix1QkFBdUI7QUFDekI7O0FBRUE7OztFQUdFO0FBQ0Y7RUFDRSxrQkFBa0I7RUFDbEIsVUFBVTtBQUNaO0FBQ0E7RUFDRSwrQ0FBK0M7QUFDakQ7QUFDQTtFQUNFLG9CQUFvQjtFQUNwQixZQUFZO0FBQ2Q7QUFDQTtFQUNFLGVBQWU7RUFDZixZQUFZO0FBQ2Q7QUFDQTtFQUNFLHFCQUFxQjtBQUN2QjtBQUNBO0VBQ0UsYUFBYTtFQUNiLHVCQUF1QjtFQUN2QixXQUFXO0VBQ1gsWUFBWTtFQUNaLFNBQVM7RUFDVCxVQUFVO0VBQ1Ysb0VBQW9FO0VBQ3BFLHNCQUFzQjtFQUN0QixlQUFlO0VBQ2YsbUJBQW1CO0VBQ25CLDZCQUE2QjtFQUM3QixTQUFTO0VBQ1QsZ0JBQWdCO0VBQ2hCLDZCQUE2QjtFQUM3QixnQkFBZ0I7RUFDaEIsbUJBQW1CO0VBQ25CLG1DQUFtQztFQUNuQywwQ0FBMEM7QUFDNUM7QUFDQTtFQUNFLGVBQWU7RUFDZixtQkFBbUI7QUFDckI7QUFDQTtFQUNFLG9DQUFvQztFQUNwQyxxQ0FBcUM7RUFDckMsVUFBVTtFQUNWLDRFQUE0RTtFQUM1RSxxQkFBcUI7RUFDckIsNEJBQTRCO0FBQzlCO0FBQ0E7RUFDRSxvQ0FBb0M7RUFDcEMscUNBQXFDO0VBQ3JDLFVBQVU7QUFDWjtBQUNBO0VBQ0Usc0JBQXNCO0FBQ3hCO0FBQ0E7RUFDRSxnQkFBZ0I7RUFDaEIsa0JBQWtCO0VBQ2xCLDREQUE0RDtFQUM1RCxlQUFlO0VBQ2YsaUJBQWlCO0VBQ2pCLGdCQUFnQjtFQUNoQix1QkFBdUI7QUFDekI7QUFDQTtFQUNFLGVBQWU7RUFDZixnQ0FBZ0M7QUFDbEM7QUFDQTtFQUNFLGlCQUFpQjtFQUNqQix1QkFBdUI7RUFDdkIsZ0JBQWdCO0VBQ2hCLG1CQUFtQjtFQUNuQixlQUFlO0VBQ2YsY0FBYztBQUNoQjtBQUNBO0VBQ0UsY0FBYztFQUNkLHFCQUFxQjtFQUNyQixpQ0FBaUM7RUFDakMsdUNBQXVDO0VBQ3ZDLG9DQUFvQztFQUNwQyxlQUFlO0FBQ2pCO0FBQ0E7RUFDRSx5RUFBeUU7QUFDM0U7QUFDQTtFQUNFLHlFQUF5RTtBQUMzRTtBQUNBO0VBQ0UsZUFBZTtBQUNqQiIsInNvdXJjZXNDb250ZW50IjpbIi8qKlxuICogU1BEWC1GaWxlQ29weXJpZ2h0VGV4dDogMjAxOSBOZXh0Y2xvdWQgR21iSCBhbmQgTmV4dGNsb3VkIGNvbnRyaWJ1dG9yc1xuICogU1BEWC1MaWNlbnNlLUlkZW50aWZpZXI6IEFHUEwtMy4wLW9yLWxhdGVyXG4gKi9cbi8qKlxuICogU1BEWC1GaWxlQ29weXJpZ2h0VGV4dDogMjAyMSBOZXh0Y2xvdWQgR21iSCBhbmQgTmV4dGNsb3VkIGNvbnRyaWJ1dG9yc1xuICogU1BEWC1MaWNlbnNlLUlkZW50aWZpZXI6IEFHUEwtMy4wLW9yLWxhdGVyXG4gKi9cbi8qXG4qIEVuc3VyZSBwcm9wZXIgYWxpZ25tZW50IG9mIHRoZSB2dWUgbWF0ZXJpYWwgaWNvbnNcbiovXG4ubWF0ZXJpYWwtZGVzaWduLWljb25bZGF0YS12LTViNGM2YzcxXSB7XG4gIGRpc3BsYXk6IGZsZXg7XG4gIGFsaWduLXNlbGY6IGNlbnRlcjtcbiAganVzdGlmeS1zZWxmOiBjZW50ZXI7XG4gIGFsaWduLWl0ZW1zOiBjZW50ZXI7XG4gIGp1c3RpZnktY29udGVudDogY2VudGVyO1xufVxuXG4vKipcbiAqIFNQRFgtRmlsZUNvcHlyaWdodFRleHQ6IDIwMTkgTmV4dGNsb3VkIEdtYkggYW5kIE5leHRjbG91ZCBjb250cmlidXRvcnNcbiAqIFNQRFgtTGljZW5zZS1JZGVudGlmaWVyOiBBR1BMLTMuMC1vci1sYXRlclxuICovXG5saS5hY3Rpb25bZGF0YS12LTViNGM2YzcxXTpob3ZlciwgbGkuYWN0aW9uLmFjdGl2ZVtkYXRhLXYtNWI0YzZjNzFdIHtcbiAgYm9yZGVyLXJhZGl1czogNnB4O1xuICBwYWRkaW5nOiAwO1xufVxubGkuYWN0aW9uW2RhdGEtdi01YjRjNmM3MV06aG92ZXIge1xuICBiYWNrZ3JvdW5kLWNvbG9yOiB2YXIoLS1jb2xvci1iYWNrZ3JvdW5kLWhvdmVyKTtcbn1cbi5hY3Rpb24tLWRpc2FibGVkW2RhdGEtdi01YjRjNmM3MV0ge1xuICBwb2ludGVyLWV2ZW50czogbm9uZTtcbiAgb3BhY2l0eTogMC41O1xufVxuLmFjdGlvbi0tZGlzYWJsZWRbZGF0YS12LTViNGM2YzcxXTpob3ZlciwgLmFjdGlvbi0tZGlzYWJsZWRbZGF0YS12LTViNGM2YzcxXTpmb2N1cyB7XG4gIGN1cnNvcjogZGVmYXVsdDtcbiAgb3BhY2l0eTogMC41O1xufVxuLmFjdGlvbi0tZGlzYWJsZWQgKltkYXRhLXYtNWI0YzZjNzFdIHtcbiAgb3BhY2l0eTogMSAhaW1wb3J0YW50O1xufVxuLmFjdGlvbi1idXR0b25bZGF0YS12LTViNGM2YzcxXSB7XG4gIGRpc3BsYXk6IGZsZXg7XG4gIGFsaWduLWl0ZW1zOiBmbGV4LXN0YXJ0O1xuICB3aWR0aDogMTAwJTtcbiAgaGVpZ2h0OiBhdXRvO1xuICBtYXJnaW46IDA7XG4gIHBhZGRpbmc6IDA7XG4gIHBhZGRpbmctaW5saW5lLWVuZDogY2FsYygodmFyKC0tZGVmYXVsdC1jbGlja2FibGUtYXJlYSkgLSAxNnB4KSAvIDIpO1xuICBib3gtc2l6aW5nOiBib3JkZXItYm94O1xuICBjdXJzb3I6IHBvaW50ZXI7XG4gIHdoaXRlLXNwYWNlOiBub3dyYXA7XG4gIGNvbG9yOiB2YXIoLS1jb2xvci1tYWluLXRleHQpO1xuICBib3JkZXI6IDA7XG4gIGJvcmRlci1yYWRpdXM6IDA7XG4gIGJhY2tncm91bmQtY29sb3I6IHRyYW5zcGFyZW50O1xuICBib3gtc2hhZG93OiBub25lO1xuICBmb250LXdlaWdodDogbm9ybWFsO1xuICBmb250LXNpemU6IHZhcigtLWRlZmF1bHQtZm9udC1zaXplKTtcbiAgbGluZS1oZWlnaHQ6IHZhcigtLWRlZmF1bHQtY2xpY2thYmxlLWFyZWEpO1xufVxuLmFjdGlvbi1idXR0b24gPiBzcGFuW2RhdGEtdi01YjRjNmM3MV0ge1xuICBjdXJzb3I6IHBvaW50ZXI7XG4gIHdoaXRlLXNwYWNlOiBub3dyYXA7XG59XG4uYWN0aW9uLWJ1dHRvbl9faWNvbltkYXRhLXYtNWI0YzZjNzFdIHtcbiAgd2lkdGg6IHZhcigtLWRlZmF1bHQtY2xpY2thYmxlLWFyZWEpO1xuICBoZWlnaHQ6IHZhcigtLWRlZmF1bHQtY2xpY2thYmxlLWFyZWEpO1xuICBvcGFjaXR5OiAxO1xuICBiYWNrZ3JvdW5kLXBvc2l0aW9uOiBjYWxjKCh2YXIoLS1kZWZhdWx0LWNsaWNrYWJsZS1hcmVhKSAtIDE2cHgpIC8gMikgY2VudGVyO1xuICBiYWNrZ3JvdW5kLXNpemU6IDE2cHg7XG4gIGJhY2tncm91bmQtcmVwZWF0OiBuby1yZXBlYXQ7XG59XG4uYWN0aW9uLWJ1dHRvbltkYXRhLXYtNWI0YzZjNzFdIC5tYXRlcmlhbC1kZXNpZ24taWNvbiB7XG4gIHdpZHRoOiB2YXIoLS1kZWZhdWx0LWNsaWNrYWJsZS1hcmVhKTtcbiAgaGVpZ2h0OiB2YXIoLS1kZWZhdWx0LWNsaWNrYWJsZS1hcmVhKTtcbiAgb3BhY2l0eTogMTtcbn1cbi5hY3Rpb24tYnV0dG9uW2RhdGEtdi01YjRjNmM3MV0gLm1hdGVyaWFsLWRlc2lnbi1pY29uIC5tYXRlcmlhbC1kZXNpZ24taWNvbl9fc3ZnIHtcbiAgdmVydGljYWwtYWxpZ246IG1pZGRsZTtcbn1cbi5hY3Rpb24tYnV0dG9uX19sb25ndGV4dC13cmFwcGVyW2RhdGEtdi01YjRjNmM3MV0sIC5hY3Rpb24tYnV0dG9uX19sb25ndGV4dFtkYXRhLXYtNWI0YzZjNzFdIHtcbiAgbWF4LXdpZHRoOiAyMjBweDtcbiAgbGluZS1oZWlnaHQ6IDEuNmVtO1xuICBwYWRkaW5nOiBjYWxjKCh2YXIoLS1kZWZhdWx0LWNsaWNrYWJsZS1hcmVhKSAtIDEuNmVtKSAvIDIpIDA7XG4gIGN1cnNvcjogcG9pbnRlcjtcbiAgdGV4dC1hbGlnbjogc3RhcnQ7XG4gIG92ZXJmbG93OiBoaWRkZW47XG4gIHRleHQtb3ZlcmZsb3c6IGVsbGlwc2lzO1xufVxuLmFjdGlvbi1idXR0b25fX2xvbmd0ZXh0W2RhdGEtdi01YjRjNmM3MV0ge1xuICBjdXJzb3I6IHBvaW50ZXI7XG4gIHdoaXRlLXNwYWNlOiBwcmUtd3JhcCAhaW1wb3J0YW50O1xufVxuLmFjdGlvbi1idXR0b25fX25hbWVbZGF0YS12LTViNGM2YzcxXSB7XG4gIGZvbnQtd2VpZ2h0OiBib2xkO1xuICB0ZXh0LW92ZXJmbG93OiBlbGxpcHNpcztcbiAgb3ZlcmZsb3c6IGhpZGRlbjtcbiAgd2hpdGUtc3BhY2U6IG5vd3JhcDtcbiAgbWF4LXdpZHRoOiAxMDAlO1xuICBkaXNwbGF5OiBibG9jaztcbn1cbi5hY3Rpb24tYnV0dG9uX19kZXNjcmlwdGlvbltkYXRhLXYtNWI0YzZjNzFdIHtcbiAgZGlzcGxheTogYmxvY2s7XG4gIHdoaXRlLXNwYWNlOiBwcmUtd3JhcDtcbiAgZm9udC1zaXplOiB2YXIoLS1mb250LXNpemUtc21hbGwpO1xuICBsaW5lLWhlaWdodDogdmFyKC0tZGVmYXVsdC1saW5lLWhlaWdodCk7XG4gIGNvbG9yOiB2YXIoLS1jb2xvci10ZXh0LW1heGNvbnRyYXN0KTtcbiAgY3Vyc29yOiBwb2ludGVyO1xufVxuLmFjdGlvbi1idXR0b25fX21lbnUtaWNvbltkYXRhLXYtNWI0YzZjNzFdIHtcbiAgbWFyZ2luLWlubGluZTogYXV0byBjYWxjKCh2YXIoLS1kZWZhdWx0LWNsaWNrYWJsZS1hcmVhKSAtIDE2cHgpIC8gMiAqIC0xKTtcbn1cbi5hY3Rpb24tYnV0dG9uX19wcmVzc2VkLWljb25bZGF0YS12LTViNGM2YzcxXSB7XG4gIG1hcmdpbi1pbmxpbmU6IGF1dG8gY2FsYygodmFyKC0tZGVmYXVsdC1jbGlja2FibGUtYXJlYSkgLSAxNnB4KSAvIDIgKiAtMSk7XG59XG4uYWN0aW9uLWJ1dHRvbiAqW2RhdGEtdi01YjRjNmM3MV0ge1xuICBjdXJzb3I6IHBvaW50ZXI7XG59Il0sInNvdXJjZVJvb3QiOiIifQ== */</style><style>/**
* SPDX-FileCopyrightText: 2019 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/**
* SPDX-FileCopyrightText: 2021 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/*
* Ensure proper alignment of the vue material icons
*/
.material-design-icon[data-v-a4de1e87] {
display: flex;
align-self: center;
justify-self: center;
align-items: center;
justify-content: center;
}
.avatardiv[data-v-a4de1e87] {
position: relative;
display: inline-block;
width: var(--avatar-size);
height: var(--avatar-size);
}
.avatardiv--unknown[data-v-a4de1e87] {
position: relative;
background-color: var(--color-main-background);
white-space: normal;
}
.avatardiv[data-v-a4de1e87]:not(.avatardiv--unknown) {
background-color: var(--color-main-background) !important;
box-shadow: 0 0 5px rgba(0, 0, 0, 0.05) inset;
}
.avatardiv--with-menu[data-v-a4de1e87] {
cursor: pointer;
}
.avatardiv--with-menu .action-item[data-v-a4de1e87] {
position: absolute;
top: 0;
left: 0;
}
.avatardiv--with-menu[data-v-a4de1e87] .action-item__menutoggle {
cursor: pointer;
opacity: 0;
}
.avatardiv--with-menu[data-v-a4de1e87]:focus-within .action-item__menutoggle, .avatardiv--with-menu[data-v-a4de1e87]:hover .action-item__menutoggle, .avatardiv--with-menu.avatardiv--with-menu-loading[data-v-a4de1e87] .action-item__menutoggle {
opacity: 1;
}
.avatardiv--with-menu:focus-within img[data-v-a4de1e87], .avatardiv--with-menu:hover img[data-v-a4de1e87], .avatardiv--with-menu.avatardiv--with-menu-loading img[data-v-a4de1e87] {
opacity: 0.3;
}
.avatardiv--with-menu[data-v-a4de1e87] .action-item__menutoggle,
.avatardiv--with-menu img[data-v-a4de1e87] {
transition: opacity var(--animation-quick);
}
.avatardiv--with-menu[data-v-a4de1e87]  .button-vue,
.avatardiv--with-menu[data-v-a4de1e87]  .button-vue__icon {
height: var(--avatar-size);
min-height: var(--avatar-size);
width: var(--avatar-size) !important;
min-width: var(--avatar-size);
}
.avatardiv--with-menu[data-v-a4de1e87] >  .button-vue, .avatardiv--with-menu[data-v-a4de1e87] >  .action-item .button-vue {
--button-radius: calc(var(--avatar-size) / 2);
}
.avatardiv .avatardiv__initials-wrapper[data-v-a4de1e87] {
display: block;
height: var(--avatar-size);
width: var(--avatar-size);
background-color: var(--color-main-background);
border-radius: calc(var(--avatar-size) / 2);
}
.avatardiv .avatardiv__initials-wrapper .avatardiv__initials[data-v-a4de1e87] {
position: absolute;
top: 0;
left: 0;
display: block;
width: 100%;
text-align: center;
font-weight: normal;
}
.avatardiv img[data-v-a4de1e87] {
width: 100%;
height: 100%;
object-fit: cover;
}
.avatardiv .material-design-icon[data-v-a4de1e87] {
width: var(--avatar-size);
height: var(--avatar-size);
}
.avatardiv .avatardiv__user-status[data-v-a4de1e87] {
--avatar-status-size-orbital: calc(var(--avatar-size) * (1 - 1 / sqrt(2)));
--avatar-status-size-min: var(--font-size-small);
--avatar-status-size: max(var(--avatar-status-size-orbital), var(--avatar-status-size-min));
box-sizing: border-box;
position: absolute;
inset-inline-end: 0;
inset-block-end: 0;
height: var(--avatar-status-size);
width: var(--avatar-status-size);
line-height: 1;
font-size: calc(var(--avatar-status-size) / 1.2);
background-color: var(--color-main-background);
background-repeat: no-repeat;
background-size: var(--avatar-status-size);
background-position: center;
border-radius: 50%;
display: flex;
align-items: center;
justify-content: center;
}
.acli:hover .avatardiv .avatardiv__user-status[data-v-a4de1e87] {
border-color: var(--color-background-hover);
background-color: var(--color-background-hover);
}
.acli.active .avatardiv .avatardiv__user-status[data-v-a4de1e87] {
border-color: var(--color-primary-element-light);
background-color: var(--color-primary-element-light);
}
.avatardiv .avatardiv__user-status--icon[data-v-a4de1e87] {
border: none;
background-color: transparent;
}
.avatardiv .popovermenu-wrapper[data-v-a4de1e87] {
position: relative;
display: inline-block;
}
.avatar-class-icon[data-v-a4de1e87] {
display: block;
border-radius: calc(var(--avatar-size) / 2);
background-color: var(--color-background-darker);
height: 100%;
}
/*# sourceMappingURL=data:application/json;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIndlYnBhY2s6Ly8uL25vZGVfbW9kdWxlcy9AbmV4dGNsb3VkL3Z1ZS9kaXN0L2Fzc2V0cy9OY0F2YXRhci1DSzlpcHNqRi5jc3MiXSwibmFtZXMiOltdLCJtYXBwaW5ncyI6IkFBQUE7OztFQUdFO0FBQ0Y7OztFQUdFO0FBQ0Y7O0NBRUM7QUFDRDtFQUNFLGFBQWE7RUFDYixrQkFBa0I7RUFDbEIsb0JBQW9CO0VBQ3BCLG1CQUFtQjtFQUNuQix1QkFBdUI7QUFDekI7QUFDQTtFQUNFLGtCQUFrQjtFQUNsQixxQkFBcUI7RUFDckIseUJBQXlCO0VBQ3pCLDBCQUEwQjtBQUM1QjtBQUNBO0VBQ0Usa0JBQWtCO0VBQ2xCLDhDQUE4QztFQUM5QyxtQkFBbUI7QUFDckI7QUFDQTtFQUNFLHlEQUF5RDtFQUN6RCw2Q0FBNkM7QUFDL0M7QUFDQTtFQUNFLGVBQWU7QUFDakI7QUFDQTtFQUNFLGtCQUFrQjtFQUNsQixNQUFNO0VBQ04sT0FBTztBQUNUO0FBQ0E7RUFDRSxlQUFlO0VBQ2YsVUFBVTtBQUNaO0FBQ0E7RUFDRSxVQUFVO0FBQ1o7QUFDQTtFQUNFLFlBQVk7QUFDZDtBQUNBOztFQUVFLDBDQUEwQztBQUM1QztBQUNBOztFQUVFLDBCQUEwQjtFQUMxQiw4QkFBOEI7RUFDOUIsb0NBQW9DO0VBQ3BDLDZCQUE2QjtBQUMvQjtBQUNBO0VBQ0UsNkNBQTZDO0FBQy9DO0FBQ0E7RUFDRSxjQUFjO0VBQ2QsMEJBQTBCO0VBQzFCLHlCQUF5QjtFQUN6Qiw4Q0FBOEM7RUFDOUMsMkNBQTJDO0FBQzdDO0FBQ0E7RUFDRSxrQkFBa0I7RUFDbEIsTUFBTTtFQUNOLE9BQU87RUFDUCxjQUFjO0VBQ2QsV0FBVztFQUNYLGtCQUFrQjtFQUNsQixtQkFBbUI7QUFDckI7QUFDQTtFQUNFLFdBQVc7RUFDWCxZQUFZO0VBQ1osaUJBQWlCO0FBQ25CO0FBQ0E7RUFDRSx5QkFBeUI7RUFDekIsMEJBQTBCO0FBQzVCO0FBQ0E7RUFDRSwwRUFBMEU7RUFDMUUsZ0RBQWdEO0VBQ2hELDJGQUEyRjtFQUMzRixzQkFBc0I7RUFDdEIsa0JBQWtCO0VBQ2xCLG1CQUFtQjtFQUNuQixrQkFBa0I7RUFDbEIsaUNBQWlDO0VBQ2pDLGdDQUFnQztFQUNoQyxjQUFjO0VBQ2QsZ0RBQWdEO0VBQ2hELDhDQUE4QztFQUM5Qyw0QkFBNEI7RUFDNUIsMENBQTBDO0VBQzFDLDJCQUEyQjtFQUMzQixrQkFBa0I7RUFDbEIsYUFBYTtFQUNiLG1CQUFtQjtFQUNuQix1QkFBdUI7QUFDekI7QUFDQTtFQUNFLDJDQUEyQztFQUMzQywrQ0FBK0M7QUFDakQ7QUFDQTtFQUNFLGdEQUFnRDtFQUNoRCxvREFBb0Q7QUFDdEQ7QUFDQTtFQUNFLFlBQVk7RUFDWiw2QkFBNkI7QUFDL0I7QUFDQTtFQUNFLGtCQUFrQjtFQUNsQixxQkFBcUI7QUFDdkI7QUFDQTtFQUNFLGNBQWM7RUFDZCwyQ0FBMkM7RUFDM0MsZ0RBQWdEO0VBQ2hELFlBQVk7QUFDZCIsInNvdXJjZXNDb250ZW50IjpbIi8qKlxuICogU1BEWC1GaWxlQ29weXJpZ2h0VGV4dDogMjAxOSBOZXh0Y2xvdWQgR21iSCBhbmQgTmV4dGNsb3VkIGNvbnRyaWJ1dG9yc1xuICogU1BEWC1MaWNlbnNlLUlkZW50aWZpZXI6IEFHUEwtMy4wLW9yLWxhdGVyXG4gKi9cbi8qKlxuICogU1BEWC1GaWxlQ29weXJpZ2h0VGV4dDogMjAyMSBOZXh0Y2xvdWQgR21iSCBhbmQgTmV4dGNsb3VkIGNvbnRyaWJ1dG9yc1xuICogU1BEWC1MaWNlbnNlLUlkZW50aWZpZXI6IEFHUEwtMy4wLW9yLWxhdGVyXG4gKi9cbi8qXG4qIEVuc3VyZSBwcm9wZXIgYWxpZ25tZW50IG9mIHRoZSB2dWUgbWF0ZXJpYWwgaWNvbnNcbiovXG4ubWF0ZXJpYWwtZGVzaWduLWljb25bZGF0YS12LWE0ZGUxZTg3XSB7XG4gIGRpc3BsYXk6IGZsZXg7XG4gIGFsaWduLXNlbGY6IGNlbnRlcjtcbiAganVzdGlmeS1zZWxmOiBjZW50ZXI7XG4gIGFsaWduLWl0ZW1zOiBjZW50ZXI7XG4gIGp1c3RpZnktY29udGVudDogY2VudGVyO1xufVxuLmF2YXRhcmRpdltkYXRhLXYtYTRkZTFlODddIHtcbiAgcG9zaXRpb246IHJlbGF0aXZlO1xuICBkaXNwbGF5OiBpbmxpbmUtYmxvY2s7XG4gIHdpZHRoOiB2YXIoLS1hdmF0YXItc2l6ZSk7XG4gIGhlaWdodDogdmFyKC0tYXZhdGFyLXNpemUpO1xufVxuLmF2YXRhcmRpdi0tdW5rbm93bltkYXRhLXYtYTRkZTFlODddIHtcbiAgcG9zaXRpb246IHJlbGF0aXZlO1xuICBiYWNrZ3JvdW5kLWNvbG9yOiB2YXIoLS1jb2xvci1tYWluLWJhY2tncm91bmQpO1xuICB3aGl0ZS1zcGFjZTogbm9ybWFsO1xufVxuLmF2YXRhcmRpdltkYXRhLXYtYTRkZTFlODddOm5vdCguYXZhdGFyZGl2LS11bmtub3duKSB7XG4gIGJhY2tncm91bmQtY29sb3I6IHZhcigtLWNvbG9yLW1haW4tYmFja2dyb3VuZCkgIWltcG9ydGFudDtcbiAgYm94LXNoYWRvdzogMCAwIDVweCByZ2JhKDAsIDAsIDAsIDAuMDUpIGluc2V0O1xufVxuLmF2YXRhcmRpdi0td2l0aC1tZW51W2RhdGEtdi1hNGRlMWU4N10ge1xuICBjdXJzb3I6IHBvaW50ZXI7XG59XG4uYXZhdGFyZGl2LS13aXRoLW1lbnUgLmFjdGlvbi1pdGVtW2RhdGEtdi1hNGRlMWU4N10ge1xuICBwb3NpdGlvbjogYWJzb2x1dGU7XG4gIHRvcDogMDtcbiAgbGVmdDogMDtcbn1cbi5hdmF0YXJkaXYtLXdpdGgtbWVudVtkYXRhLXYtYTRkZTFlODddIC5hY3Rpb24taXRlbV9fbWVudXRvZ2dsZSB7XG4gIGN1cnNvcjogcG9pbnRlcjtcbiAgb3BhY2l0eTogMDtcbn1cbi5hdmF0YXJkaXYtLXdpdGgtbWVudVtkYXRhLXYtYTRkZTFlODddOmZvY3VzLXdpdGhpbiAuYWN0aW9uLWl0ZW1fX21lbnV0b2dnbGUsIC5hdmF0YXJkaXYtLXdpdGgtbWVudVtkYXRhLXYtYTRkZTFlODddOmhvdmVyIC5hY3Rpb24taXRlbV9fbWVudXRvZ2dsZSwgLmF2YXRhcmRpdi0td2l0aC1tZW51LmF2YXRhcmRpdi0td2l0aC1tZW51LWxvYWRpbmdbZGF0YS12LWE0ZGUxZTg3XSAuYWN0aW9uLWl0ZW1fX21lbnV0b2dnbGUge1xuICBvcGFjaXR5OiAxO1xufVxuLmF2YXRhcmRpdi0td2l0aC1tZW51OmZvY3VzLXdpdGhpbiBpbWdbZGF0YS12LWE0ZGUxZTg3XSwgLmF2YXRhcmRpdi0td2l0aC1tZW51OmhvdmVyIGltZ1tkYXRhLXYtYTRkZTFlODddLCAuYXZhdGFyZGl2LS13aXRoLW1lbnUuYXZhdGFyZGl2LS13aXRoLW1lbnUtbG9hZGluZyBpbWdbZGF0YS12LWE0ZGUxZTg3XSB7XG4gIG9wYWNpdHk6IDAuMztcbn1cbi5hdmF0YXJkaXYtLXdpdGgtbWVudVtkYXRhLXYtYTRkZTFlODddIC5hY3Rpb24taXRlbV9fbWVudXRvZ2dsZSxcbi5hdmF0YXJkaXYtLXdpdGgtbWVudSBpbWdbZGF0YS12LWE0ZGUxZTg3XSB7XG4gIHRyYW5zaXRpb246IG9wYWNpdHkgdmFyKC0tYW5pbWF0aW9uLXF1aWNrKTtcbn1cbi5hdmF0YXJkaXYtLXdpdGgtbWVudVtkYXRhLXYtYTRkZTFlODddICAuYnV0dG9uLXZ1ZSxcbi5hdmF0YXJkaXYtLXdpdGgtbWVudVtkYXRhLXYtYTRkZTFlODddICAuYnV0dG9uLXZ1ZV9faWNvbiB7XG4gIGhlaWdodDogdmFyKC0tYXZhdGFyLXNpemUpO1xuICBtaW4taGVpZ2h0OiB2YXIoLS1hdmF0YXItc2l6ZSk7XG4gIHdpZHRoOiB2YXIoLS1hdmF0YXItc2l6ZSkgIWltcG9ydGFudDtcbiAgbWluLXdpZHRoOiB2YXIoLS1hdmF0YXItc2l6ZSk7XG59XG4uYXZhdGFyZGl2LS13aXRoLW1lbnVbZGF0YS12LWE0ZGUxZTg3XSA+ICAuYnV0dG9uLXZ1ZSwgLmF2YXRhcmRpdi0td2l0aC1tZW51W2RhdGEtdi1hNGRlMWU4N10gPiAgLmFjdGlvbi1pdGVtIC5idXR0b24tdnVlIHtcbiAgLS1idXR0b24tcmFkaXVzOiBjYWxjKHZhcigtLWF2YXRhci1zaXplKSAvIDIpO1xufVxuLmF2YXRhcmRpdiAuYXZhdGFyZGl2X19pbml0aWFscy13cmFwcGVyW2RhdGEtdi1hNGRlMWU4N10ge1xuICBkaXNwbGF5OiBibG9jaztcbiAgaGVpZ2h0OiB2YXIoLS1hdmF0YXItc2l6ZSk7XG4gIHdpZHRoOiB2YXIoLS1hdmF0YXItc2l6ZSk7XG4gIGJhY2tncm91bmQtY29sb3I6IHZhcigtLWNvbG9yLW1haW4tYmFja2dyb3VuZCk7XG4gIGJvcmRlci1yYWRpdXM6IGNhbGModmFyKC0tYXZhdGFyLXNpemUpIC8gMik7XG59XG4uYXZhdGFyZGl2IC5hdmF0YXJkaXZfX2luaXRpYWxzLXdyYXBwZXIgLmF2YXRhcmRpdl9faW5pdGlhbHNbZGF0YS12LWE0ZGUxZTg3XSB7XG4gIHBvc2l0aW9uOiBhYnNvbHV0ZTtcbiAgdG9wOiAwO1xuICBsZWZ0OiAwO1xuICBkaXNwbGF5OiBibG9jaztcbiAgd2lkdGg6IDEwMCU7XG4gIHRleHQtYWxpZ246IGNlbnRlcjtcbiAgZm9udC13ZWlnaHQ6IG5vcm1hbDtcbn1cbi5hdmF0YXJkaXYgaW1nW2RhdGEtdi1hNGRlMWU4N10ge1xuICB3aWR0aDogMTAwJTtcbiAgaGVpZ2h0OiAxMDAlO1xuICBvYmplY3QtZml0OiBjb3Zlcjtcbn1cbi5hdmF0YXJkaXYgLm1hdGVyaWFsLWRlc2lnbi1pY29uW2RhdGEtdi1hNGRlMWU4N10ge1xuICB3aWR0aDogdmFyKC0tYXZhdGFyLXNpemUpO1xuICBoZWlnaHQ6IHZhcigtLWF2YXRhci1zaXplKTtcbn1cbi5hdmF0YXJkaXYgLmF2YXRhcmRpdl9fdXNlci1zdGF0dXNbZGF0YS12LWE0ZGUxZTg3XSB7XG4gIC0tYXZhdGFyLXN0YXR1cy1zaXplLW9yYml0YWw6IGNhbGModmFyKC0tYXZhdGFyLXNpemUpICogKDEgLSAxIC8gc3FydCgyKSkpO1xuICAtLWF2YXRhci1zdGF0dXMtc2l6ZS1taW46IHZhcigtLWZvbnQtc2l6ZS1zbWFsbCk7XG4gIC0tYXZhdGFyLXN0YXR1cy1zaXplOiBtYXgodmFyKC0tYXZhdGFyLXN0YXR1cy1zaXplLW9yYml0YWwpLCB2YXIoLS1hdmF0YXItc3RhdHVzLXNpemUtbWluKSk7XG4gIGJveC1zaXppbmc6IGJvcmRlci1ib3g7XG4gIHBvc2l0aW9uOiBhYnNvbHV0ZTtcbiAgaW5zZXQtaW5saW5lLWVuZDogMDtcbiAgaW5zZXQtYmxvY2stZW5kOiAwO1xuICBoZWlnaHQ6IHZhcigtLWF2YXRhci1zdGF0dXMtc2l6ZSk7XG4gIHdpZHRoOiB2YXIoLS1hdmF0YXItc3RhdHVzLXNpemUpO1xuICBsaW5lLWhlaWdodDogMTtcbiAgZm9udC1zaXplOiBjYWxjKHZhcigtLWF2YXRhci1zdGF0dXMtc2l6ZSkgLyAxLjIpO1xuICBiYWNrZ3JvdW5kLWNvbG9yOiB2YXIoLS1jb2xvci1tYWluLWJhY2tncm91bmQpO1xuICBiYWNrZ3JvdW5kLXJlcGVhdDogbm8tcmVwZWF0O1xuICBiYWNrZ3JvdW5kLXNpemU6IHZhcigtLWF2YXRhci1zdGF0dXMtc2l6ZSk7XG4gIGJhY2tncm91bmQtcG9zaXRpb246IGNlbnRlcjtcbiAgYm9yZGVyLXJhZGl1czogNTAlO1xuICBkaXNwbGF5OiBmbGV4O1xuICBhbGlnbi1pdGVtczogY2VudGVyO1xuICBqdXN0aWZ5LWNvbnRlbnQ6IGNlbnRlcjtcbn1cbi5hY2xpOmhvdmVyIC5hdmF0YXJkaXYgLmF2YXRhcmRpdl9fdXNlci1zdGF0dXNbZGF0YS12LWE0ZGUxZTg3XSB7XG4gIGJvcmRlci1jb2xvcjogdmFyKC0tY29sb3ItYmFja2dyb3VuZC1ob3Zlcik7XG4gIGJhY2tncm91bmQtY29sb3I6IHZhcigtLWNvbG9yLWJhY2tncm91bmQtaG92ZXIpO1xufVxuLmFjbGkuYWN0aXZlIC5hdmF0YXJkaXYgLmF2YXRhcmRpdl9fdXNlci1zdGF0dXNbZGF0YS12LWE0ZGUxZTg3XSB7XG4gIGJvcmRlci1jb2xvcjogdmFyKC0tY29sb3ItcHJpbWFyeS1lbGVtZW50LWxpZ2h0KTtcbiAgYmFja2dyb3VuZC1jb2xvcjogdmFyKC0tY29sb3ItcHJpbWFyeS1lbGVtZW50LWxpZ2h0KTtcbn1cbi5hdmF0YXJkaXYgLmF2YXRhcmRpdl9fdXNlci1zdGF0dXMtLWljb25bZGF0YS12LWE0ZGUxZTg3XSB7XG4gIGJvcmRlcjogbm9uZTtcbiAgYmFja2dyb3VuZC1jb2xvcjogdHJhbnNwYXJlbnQ7XG59XG4uYXZhdGFyZGl2IC5wb3BvdmVybWVudS13cmFwcGVyW2RhdGEtdi1hNGRlMWU4N10ge1xuICBwb3NpdGlvbjogcmVsYXRpdmU7XG4gIGRpc3BsYXk6IGlubGluZS1ibG9jaztcbn1cbi5hdmF0YXItY2xhc3MtaWNvbltkYXRhLXYtYTRkZTFlODddIHtcbiAgZGlzcGxheTogYmxvY2s7XG4gIGJvcmRlci1yYWRpdXM6IGNhbGModmFyKC0tYXZhdGFyLXNpemUpIC8gMik7XG4gIGJhY2tncm91bmQtY29sb3I6IHZhcigtLWNvbG9yLWJhY2tncm91bmQtZGFya2VyKTtcbiAgaGVpZ2h0OiAxMDAlO1xufSJdLCJzb3VyY2VSb290IjoiIn0= */</style><style>/**
* SPDX-FileCopyrightText: 2019 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/**
* SPDX-FileCopyrightText: 2021 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/*
* Ensure proper alignment of the vue material icons
*/
.material-design-icon[data-v-86b73d39] {
display: flex;
align-self: center;
justify-self: center;
align-items: center;
justify-content: center;
}
.user-status-icon[data-v-86b73d39] {
--user-status-color-online: #2D7B41;
--user-status-color-busy: #DB0606;
--user-status-color-away: #C88800;
--user-status-color-offline: #6B6B6B;
display: flex;
justify-content: center;
align-items: center;
}
.user-status-icon--invisible[data-v-86b73d39] {
filter: var(--background-invert-if-dark);
}
.user-status-icon[data-v-86b73d39] svg {
width: 100%;
height: 100%;
}
/*# sourceMappingURL=data:application/json;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIndlYnBhY2s6Ly8uL25vZGVfbW9kdWxlcy9AbmV4dGNsb3VkL3Z1ZS9kaXN0L2Fzc2V0cy9OY1VzZXJTdGF0dXNJY29uLUJ3OHlNRk1QLmNzcyJdLCJuYW1lcyI6W10sIm1hcHBpbmdzIjoiQUFBQTs7O0VBR0U7QUFDRjs7O0VBR0U7QUFDRjs7Q0FFQztBQUNEO0VBQ0UsYUFBYTtFQUNiLGtCQUFrQjtFQUNsQixvQkFBb0I7RUFDcEIsbUJBQW1CO0VBQ25CLHVCQUF1QjtBQUN6QjtBQUNBO0VBQ0UsbUNBQW1DO0VBQ25DLGlDQUFpQztFQUNqQyxpQ0FBaUM7RUFDakMsb0NBQW9DO0VBQ3BDLGFBQWE7RUFDYix1QkFBdUI7RUFDdkIsbUJBQW1CO0FBQ3JCO0FBQ0E7RUFDRSx3Q0FBd0M7QUFDMUM7QUFDQTtFQUNFLFdBQVc7RUFDWCxZQUFZO0FBQ2QiLCJzb3VyY2VzQ29udGVudCI6WyIvKipcbiAqIFNQRFgtRmlsZUNvcHlyaWdodFRleHQ6IDIwMTkgTmV4dGNsb3VkIEdtYkggYW5kIE5leHRjbG91ZCBjb250cmlidXRvcnNcbiAqIFNQRFgtTGljZW5zZS1JZGVudGlmaWVyOiBBR1BMLTMuMC1vci1sYXRlclxuICovXG4vKipcbiAqIFNQRFgtRmlsZUNvcHlyaWdodFRleHQ6IDIwMjEgTmV4dGNsb3VkIEdtYkggYW5kIE5leHRjbG91ZCBjb250cmlidXRvcnNcbiAqIFNQRFgtTGljZW5zZS1JZGVudGlmaWVyOiBBR1BMLTMuMC1vci1sYXRlclxuICovXG4vKlxuKiBFbnN1cmUgcHJvcGVyIGFsaWdubWVudCBvZiB0aGUgdnVlIG1hdGVyaWFsIGljb25zXG4qL1xuLm1hdGVyaWFsLWRlc2lnbi1pY29uW2RhdGEtdi04NmI3M2QzOV0ge1xuICBkaXNwbGF5OiBmbGV4O1xuICBhbGlnbi1zZWxmOiBjZW50ZXI7XG4gIGp1c3RpZnktc2VsZjogY2VudGVyO1xuICBhbGlnbi1pdGVtczogY2VudGVyO1xuICBqdXN0aWZ5LWNvbnRlbnQ6IGNlbnRlcjtcbn1cbi51c2VyLXN0YXR1cy1pY29uW2RhdGEtdi04NmI3M2QzOV0ge1xuICAtLXVzZXItc3RhdHVzLWNvbG9yLW9ubGluZTogIzJEN0I0MTtcbiAgLS11c2VyLXN0YXR1cy1jb2xvci1idXN5OiAjREIwNjA2O1xuICAtLXVzZXItc3RhdHVzLWNvbG9yLWF3YXk6ICNDODg4MDA7XG4gIC0tdXNlci1zdGF0dXMtY29sb3Itb2ZmbGluZTogIzZCNkI2QjtcbiAgZGlzcGxheTogZmxleDtcbiAganVzdGlmeS1jb250ZW50OiBjZW50ZXI7XG4gIGFsaWduLWl0ZW1zOiBjZW50ZXI7XG59XG4udXNlci1zdGF0dXMtaWNvbi0taW52aXNpYmxlW2RhdGEtdi04NmI3M2QzOV0ge1xuICBmaWx0ZXI6IHZhcigtLWJhY2tncm91bmQtaW52ZXJ0LWlmLWRhcmspO1xufVxuLnVzZXItc3RhdHVzLWljb25bZGF0YS12LTg2YjczZDM5XSBzdmcge1xuICB3aWR0aDogMTAwJTtcbiAgaGVpZ2h0OiAxMDAlO1xufSJdLCJzb3VyY2VSb290IjoiIn0= */</style><style>/**
* SPDX-FileCopyrightText: 2019 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/**
* SPDX-FileCopyrightText: 2021 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/*
* Ensure proper alignment of the vue material icons
*/
.material-design-icon[data-v-4dae1ff7] {
display: flex;
align-self: center;
justify-self: center;
align-items: center;
justify-content: center;
}

/**
* SPDX-FileCopyrightText: 2019 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
li.action[data-v-4dae1ff7]:hover, li.action.active[data-v-4dae1ff7] {
border-radius: 6px;
padding: 0;
}
li.action[data-v-4dae1ff7]:hover {
background-color: var(--color-background-hover);
}
.action-router[data-v-4dae1ff7] {
display: flex;
align-items: flex-start;
width: 100%;
height: auto;
margin: 0;
padding: 0;
padding-inline-end: calc((var(--default-clickable-area) - 16px) / 2);
box-sizing: border-box;
cursor: pointer;
white-space: nowrap;
color: var(--color-main-text);
border: 0;
border-radius: 0;
background-color: transparent;
box-shadow: none;
font-weight: normal;
font-size: var(--default-font-size);
line-height: var(--default-clickable-area);
}
.action-router > span[data-v-4dae1ff7] {
cursor: pointer;
white-space: nowrap;
}
.action-router__icon[data-v-4dae1ff7] {
width: var(--default-clickable-area);
height: var(--default-clickable-area);
opacity: 1;
background-position: calc((var(--default-clickable-area) - 16px) / 2) center;
background-size: 16px;
background-repeat: no-repeat;
}
.action-router[data-v-4dae1ff7] .material-design-icon {
width: var(--default-clickable-area);
height: var(--default-clickable-area);
opacity: 1;
}
.action-router[data-v-4dae1ff7] .material-design-icon .material-design-icon__svg {
vertical-align: middle;
}
.action-router__longtext-wrapper[data-v-4dae1ff7], .action-router__longtext[data-v-4dae1ff7] {
max-width: 220px;
line-height: 1.6em;
padding: calc((var(--default-clickable-area) - 1.6em) / 2) 0;
cursor: pointer;
text-align: start;
overflow: hidden;
text-overflow: ellipsis;
}
.action-router__longtext[data-v-4dae1ff7] {
cursor: pointer;
white-space: pre-wrap !important;
}
.action-router__name[data-v-4dae1ff7] {
font-weight: bold;
text-overflow: ellipsis;
overflow: hidden;
white-space: nowrap;
max-width: 100%;
display: block;
}
.action-router__description[data-v-4dae1ff7] {
display: block;
white-space: pre-wrap;
font-size: var(--font-size-small);
line-height: var(--default-line-height);
color: var(--color-text-maxcontrast);
cursor: pointer;
}
.action-router__menu-icon[data-v-4dae1ff7] {
margin-inline: auto calc((var(--default-clickable-area) - 16px) / 2 * -1);
}
.action--disabled[data-v-4dae1ff7] {
pointer-events: none;
opacity: 0.5;
}
.action--disabled[data-v-4dae1ff7]:hover, .action--disabled[data-v-4dae1ff7]:focus {
cursor: default;
opacity: 0.5;
}
.action--disabled *[data-v-4dae1ff7] {
opacity: 1 !important;
}
/*# sourceMappingURL=data:application/json;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIndlYnBhY2s6Ly8uL25vZGVfbW9kdWxlcy9AbmV4dGNsb3VkL3Z1ZS9kaXN0L2Fzc2V0cy9OY0FjdGlvblJvdXRlci1CcHY1WXd4cS5jc3MiXSwibmFtZXMiOltdLCJtYXBwaW5ncyI6IkFBQUE7OztFQUdFO0FBQ0Y7OztFQUdFO0FBQ0Y7O0NBRUM7QUFDRDtFQUNFLGFBQWE7RUFDYixrQkFBa0I7RUFDbEIsb0JBQW9CO0VBQ3BCLG1CQUFtQjtFQUNuQix1QkFBdUI7QUFDekI7O0FBRUE7OztFQUdFO0FBQ0Y7RUFDRSxrQkFBa0I7RUFDbEIsVUFBVTtBQUNaO0FBQ0E7RUFDRSwrQ0FBK0M7QUFDakQ7QUFDQTtFQUNFLGFBQWE7RUFDYix1QkFBdUI7RUFDdkIsV0FBVztFQUNYLFlBQVk7RUFDWixTQUFTO0VBQ1QsVUFBVTtFQUNWLG9FQUFvRTtFQUNwRSxzQkFBc0I7RUFDdEIsZUFBZTtFQUNmLG1CQUFtQjtFQUNuQiw2QkFBNkI7RUFDN0IsU0FBUztFQUNULGdCQUFnQjtFQUNoQiw2QkFBNkI7RUFDN0IsZ0JBQWdCO0VBQ2hCLG1CQUFtQjtFQUNuQixtQ0FBbUM7RUFDbkMsMENBQTBDO0FBQzVDO0FBQ0E7RUFDRSxlQUFlO0VBQ2YsbUJBQW1CO0FBQ3JCO0FBQ0E7RUFDRSxvQ0FBb0M7RUFDcEMscUNBQXFDO0VBQ3JDLFVBQVU7RUFDViw0RUFBNEU7RUFDNUUscUJBQXFCO0VBQ3JCLDRCQUE0QjtBQUM5QjtBQUNBO0VBQ0Usb0NBQW9DO0VBQ3BDLHFDQUFxQztFQUNyQyxVQUFVO0FBQ1o7QUFDQTtFQUNFLHNCQUFzQjtBQUN4QjtBQUNBO0VBQ0UsZ0JBQWdCO0VBQ2hCLGtCQUFrQjtFQUNsQiw0REFBNEQ7RUFDNUQsZUFBZTtFQUNmLGlCQUFpQjtFQUNqQixnQkFBZ0I7RUFDaEIsdUJBQXVCO0FBQ3pCO0FBQ0E7RUFDRSxlQUFlO0VBQ2YsZ0NBQWdDO0FBQ2xDO0FBQ0E7RUFDRSxpQkFBaUI7RUFDakIsdUJBQXVCO0VBQ3ZCLGdCQUFnQjtFQUNoQixtQkFBbUI7RUFDbkIsZUFBZTtFQUNmLGNBQWM7QUFDaEI7QUFDQTtFQUNFLGNBQWM7RUFDZCxxQkFBcUI7RUFDckIsaUNBQWlDO0VBQ2pDLHVDQUF1QztFQUN2QyxvQ0FBb0M7RUFDcEMsZUFBZTtBQUNqQjtBQUNBO0VBQ0UseUVBQXlFO0FBQzNFO0FBQ0E7RUFDRSxvQkFBb0I7RUFDcEIsWUFBWTtBQUNkO0FBQ0E7RUFDRSxlQUFlO0VBQ2YsWUFBWTtBQUNkO0FBQ0E7RUFDRSxxQkFBcUI7QUFDdkIiLCJzb3VyY2VzQ29udGVudCI6WyIvKipcbiAqIFNQRFgtRmlsZUNvcHlyaWdodFRleHQ6IDIwMTkgTmV4dGNsb3VkIEdtYkggYW5kIE5leHRjbG91ZCBjb250cmlidXRvcnNcbiAqIFNQRFgtTGljZW5zZS1JZGVudGlmaWVyOiBBR1BMLTMuMC1vci1sYXRlclxuICovXG4vKipcbiAqIFNQRFgtRmlsZUNvcHlyaWdodFRleHQ6IDIwMjEgTmV4dGNsb3VkIEdtYkggYW5kIE5leHRjbG91ZCBjb250cmlidXRvcnNcbiAqIFNQRFgtTGljZW5zZS1JZGVudGlmaWVyOiBBR1BMLTMuMC1vci1sYXRlclxuICovXG4vKlxuKiBFbnN1cmUgcHJvcGVyIGFsaWdubWVudCBvZiB0aGUgdnVlIG1hdGVyaWFsIGljb25zXG4qL1xuLm1hdGVyaWFsLWRlc2lnbi1pY29uW2RhdGEtdi00ZGFlMWZmN10ge1xuICBkaXNwbGF5OiBmbGV4O1xuICBhbGlnbi1zZWxmOiBjZW50ZXI7XG4gIGp1c3RpZnktc2VsZjogY2VudGVyO1xuICBhbGlnbi1pdGVtczogY2VudGVyO1xuICBqdXN0aWZ5LWNvbnRlbnQ6IGNlbnRlcjtcbn1cblxuLyoqXG4gKiBTUERYLUZpbGVDb3B5cmlnaHRUZXh0OiAyMDE5IE5leHRjbG91ZCBHbWJIIGFuZCBOZXh0Y2xvdWQgY29udHJpYnV0b3JzXG4gKiBTUERYLUxpY2Vuc2UtSWRlbnRpZmllcjogQUdQTC0zLjAtb3ItbGF0ZXJcbiAqL1xubGkuYWN0aW9uW2RhdGEtdi00ZGFlMWZmN106aG92ZXIsIGxpLmFjdGlvbi5hY3RpdmVbZGF0YS12LTRkYWUxZmY3XSB7XG4gIGJvcmRlci1yYWRpdXM6IDZweDtcbiAgcGFkZGluZzogMDtcbn1cbmxpLmFjdGlvbltkYXRhLXYtNGRhZTFmZjddOmhvdmVyIHtcbiAgYmFja2dyb3VuZC1jb2xvcjogdmFyKC0tY29sb3ItYmFja2dyb3VuZC1ob3Zlcik7XG59XG4uYWN0aW9uLXJvdXRlcltkYXRhLXYtNGRhZTFmZjddIHtcbiAgZGlzcGxheTogZmxleDtcbiAgYWxpZ24taXRlbXM6IGZsZXgtc3RhcnQ7XG4gIHdpZHRoOiAxMDAlO1xuICBoZWlnaHQ6IGF1dG87XG4gIG1hcmdpbjogMDtcbiAgcGFkZGluZzogMDtcbiAgcGFkZGluZy1pbmxpbmUtZW5kOiBjYWxjKCh2YXIoLS1kZWZhdWx0LWNsaWNrYWJsZS1hcmVhKSAtIDE2cHgpIC8gMik7XG4gIGJveC1zaXppbmc6IGJvcmRlci1ib3g7XG4gIGN1cnNvcjogcG9pbnRlcjtcbiAgd2hpdGUtc3BhY2U6IG5vd3JhcDtcbiAgY29sb3I6IHZhcigtLWNvbG9yLW1haW4tdGV4dCk7XG4gIGJvcmRlcjogMDtcbiAgYm9yZGVyLXJhZGl1czogMDtcbiAgYmFja2dyb3VuZC1jb2xvcjogdHJhbnNwYXJlbnQ7XG4gIGJveC1zaGFkb3c6IG5vbmU7XG4gIGZvbnQtd2VpZ2h0OiBub3JtYWw7XG4gIGZvbnQtc2l6ZTogdmFyKC0tZGVmYXVsdC1mb250LXNpemUpO1xuICBsaW5lLWhlaWdodDogdmFyKC0tZGVmYXVsdC1jbGlja2FibGUtYXJlYSk7XG59XG4uYWN0aW9uLXJvdXRlciA+IHNwYW5bZGF0YS12LTRkYWUxZmY3XSB7XG4gIGN1cnNvcjogcG9pbnRlcjtcbiAgd2hpdGUtc3BhY2U6IG5vd3JhcDtcbn1cbi5hY3Rpb24tcm91dGVyX19pY29uW2RhdGEtdi00ZGFlMWZmN10ge1xuICB3aWR0aDogdmFyKC0tZGVmYXVsdC1jbGlja2FibGUtYXJlYSk7XG4gIGhlaWdodDogdmFyKC0tZGVmYXVsdC1jbGlja2FibGUtYXJlYSk7XG4gIG9wYWNpdHk6IDE7XG4gIGJhY2tncm91bmQtcG9zaXRpb246IGNhbGMoKHZhcigtLWRlZmF1bHQtY2xpY2thYmxlLWFyZWEpIC0gMTZweCkgLyAyKSBjZW50ZXI7XG4gIGJhY2tncm91bmQtc2l6ZTogMTZweDtcbiAgYmFja2dyb3VuZC1yZXBlYXQ6IG5vLXJlcGVhdDtcbn1cbi5hY3Rpb24tcm91dGVyW2RhdGEtdi00ZGFlMWZmN10gLm1hdGVyaWFsLWRlc2lnbi1pY29uIHtcbiAgd2lkdGg6IHZhcigtLWRlZmF1bHQtY2xpY2thYmxlLWFyZWEpO1xuICBoZWlnaHQ6IHZhcigtLWRlZmF1bHQtY2xpY2thYmxlLWFyZWEpO1xuICBvcGFjaXR5OiAxO1xufVxuLmFjdGlvbi1yb3V0ZXJbZGF0YS12LTRkYWUxZmY3XSAubWF0ZXJpYWwtZGVzaWduLWljb24gLm1hdGVyaWFsLWRlc2lnbi1pY29uX19zdmcge1xuICB2ZXJ0aWNhbC1hbGlnbjogbWlkZGxlO1xufVxuLmFjdGlvbi1yb3V0ZXJfX2xvbmd0ZXh0LXdyYXBwZXJbZGF0YS12LTRkYWUxZmY3XSwgLmFjdGlvbi1yb3V0ZXJfX2xvbmd0ZXh0W2RhdGEtdi00ZGFlMWZmN10ge1xuICBtYXgtd2lkdGg6IDIyMHB4O1xuICBsaW5lLWhlaWdodDogMS42ZW07XG4gIHBhZGRpbmc6IGNhbGMoKHZhcigtLWRlZmF1bHQtY2xpY2thYmxlLWFyZWEpIC0gMS42ZW0pIC8gMikgMDtcbiAgY3Vyc29yOiBwb2ludGVyO1xuICB0ZXh0LWFsaWduOiBzdGFydDtcbiAgb3ZlcmZsb3c6IGhpZGRlbjtcbiAgdGV4dC1vdmVyZmxvdzogZWxsaXBzaXM7XG59XG4uYWN0aW9uLXJvdXRlcl9fbG9uZ3RleHRbZGF0YS12LTRkYWUxZmY3XSB7XG4gIGN1cnNvcjogcG9pbnRlcjtcbiAgd2hpdGUtc3BhY2U6IHByZS13cmFwICFpbXBvcnRhbnQ7XG59XG4uYWN0aW9uLXJvdXRlcl9fbmFtZVtkYXRhLXYtNGRhZTFmZjddIHtcbiAgZm9udC13ZWlnaHQ6IGJvbGQ7XG4gIHRleHQtb3ZlcmZsb3c6IGVsbGlwc2lzO1xuICBvdmVyZmxvdzogaGlkZGVuO1xuICB3aGl0ZS1zcGFjZTogbm93cmFwO1xuICBtYXgtd2lkdGg6IDEwMCU7XG4gIGRpc3BsYXk6IGJsb2NrO1xufVxuLmFjdGlvbi1yb3V0ZXJfX2Rlc2NyaXB0aW9uW2RhdGEtdi00ZGFlMWZmN10ge1xuICBkaXNwbGF5OiBibG9jaztcbiAgd2hpdGUtc3BhY2U6IHByZS13cmFwO1xuICBmb250LXNpemU6IHZhcigtLWZvbnQtc2l6ZS1zbWFsbCk7XG4gIGxpbmUtaGVpZ2h0OiB2YXIoLS1kZWZhdWx0LWxpbmUtaGVpZ2h0KTtcbiAgY29sb3I6IHZhcigtLWNvbG9yLXRleHQtbWF4Y29udHJhc3QpO1xuICBjdXJzb3I6IHBvaW50ZXI7XG59XG4uYWN0aW9uLXJvdXRlcl9fbWVudS1pY29uW2RhdGEtdi00ZGFlMWZmN10ge1xuICBtYXJnaW4taW5saW5lOiBhdXRvIGNhbGMoKHZhcigtLWRlZmF1bHQtY2xpY2thYmxlLWFyZWEpIC0gMTZweCkgLyAyICogLTEpO1xufVxuLmFjdGlvbi0tZGlzYWJsZWRbZGF0YS12LTRkYWUxZmY3XSB7XG4gIHBvaW50ZXItZXZlbnRzOiBub25lO1xuICBvcGFjaXR5OiAwLjU7XG59XG4uYWN0aW9uLS1kaXNhYmxlZFtkYXRhLXYtNGRhZTFmZjddOmhvdmVyLCAuYWN0aW9uLS1kaXNhYmxlZFtkYXRhLXYtNGRhZTFmZjddOmZvY3VzIHtcbiAgY3Vyc29yOiBkZWZhdWx0O1xuICBvcGFjaXR5OiAwLjU7XG59XG4uYWN0aW9uLS1kaXNhYmxlZCAqW2RhdGEtdi00ZGFlMWZmN10ge1xuICBvcGFjaXR5OiAxICFpbXBvcnRhbnQ7XG59Il0sInNvdXJjZVJvb3QiOiIifQ== */</style><style>.contact[data-v-f37b34f2]{display:flex;position:relative;align-items:center;padding:3px;padding-inline-start:10px}.contact__action__icon[data-v-f37b34f2]{width:20px;height:20px;padding:calc((var(--default-clickable-area) - 20px)/2);filter:var(--background-invert-if-dark)}.contact__avatar[data-v-f37b34f2]{display:inherit}.contact__body[data-v-f37b34f2]{flex-grow:1;padding-inline-start:10px;margin-inline-start:10px;min-width:0}.contact__body div[data-v-f37b34f2]{position:relative;width:100%;overflow-x:hidden;text-overflow:ellipsis;margin:-1px 0}.contact__body div[data-v-f37b34f2]:first-of-type{margin-top:0}.contact__body div[data-v-f37b34f2]:last-of-type{margin-bottom:0}.contact__body__last-message[data-v-f37b34f2],.contact__body__status-message[data-v-f37b34f2],.contact__body__email-address[data-v-f37b34f2]{color:var(--color-text-maxcontrast)}.contact__body[data-v-f37b34f2]:focus-visible{box-shadow:0 0 0 4px var(--color-main-background) !important;outline:2px solid var(--color-main-text) !important}.contact .other-actions[data-v-f37b34f2]{width:16px;height:16px;cursor:pointer}.contact .other-actions img[data-v-f37b34f2]{filter:var(--background-invert-if-dark)}.contact button.other-actions[data-v-f37b34f2]{width:44px}.contact button.other-actions[data-v-f37b34f2]:focus{border-color:rgba(0,0,0,0);box-shadow:0 0 0 2px var(--color-main-text)}.contact button.other-actions[data-v-f37b34f2]:focus-visible{border-radius:var(--border-radius-pill)}.contact .menu[data-v-f37b34f2]{top:47px;margin-inline-end:13px}.contact .popovermenu[data-v-f37b34f2]::after{inset-inline-end:2px}
/*# sourceMappingURL=data:application/json;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIndlYnBhY2s6Ly8uL2NvcmUvc3JjL2NvbXBvbmVudHMvQ29udGFjdHNNZW51L0NvbnRhY3QudnVlIl0sIm5hbWVzIjpbXSwibWFwcGluZ3MiOiJBQUNBLDBCQUNDLFlBQUEsQ0FDQSxpQkFBQSxDQUNBLGtCQUFBLENBQ0EsV0FBQSxDQUNBLHlCQUFBLENBR0Msd0NBQ0MsVUFBQSxDQUNBLFdBQUEsQ0FDQSxzREFBQSxDQUNBLHVDQUFBLENBSUYsa0NBQ0MsZUFBQSxDQUdELGdDQUNDLFdBQUEsQ0FDQSx5QkFBQSxDQUNBLHdCQUFBLENBQ0EsV0FBQSxDQUVBLG9DQUNDLGlCQUFBLENBQ0EsVUFBQSxDQUNBLGlCQUFBLENBQ0Esc0JBQUEsQ0FDQSxhQUFBLENBRUQsa0RBQ0MsWUFBQSxDQUVELGlEQUNDLGVBQUEsQ0FHRCw2SUFDQyxtQ0FBQSxDQUdELDhDQUNDLDREQUFBLENBQ0EsbURBQUEsQ0FJRix5Q0FDQyxVQUFBLENBQ0EsV0FBQSxDQUNBLGNBQUEsQ0FFQSw2Q0FDQyx1Q0FBQSxDQUlGLCtDQUNDLFVBQUEsQ0FFQSxxREFDQywwQkFBQSxDQUNBLDJDQUFBLENBR0QsNkRBQ0MsdUNBQUEsQ0FLRixnQ0FDQyxRQUFBLENBQ0Esc0JBQUEsQ0FHRCw4Q0FDQyxvQkFBQSIsInNvdXJjZXNDb250ZW50IjpbIlxuLmNvbnRhY3Qge1xuXHRkaXNwbGF5OiBmbGV4O1xuXHRwb3NpdGlvbjogcmVsYXRpdmU7XG5cdGFsaWduLWl0ZW1zOiBjZW50ZXI7XG5cdHBhZGRpbmc6IDNweDtcblx0cGFkZGluZy1pbmxpbmUtc3RhcnQ6IDEwcHg7XG5cblx0Jl9fYWN0aW9uIHtcblx0XHQmX19pY29uIHtcblx0XHRcdHdpZHRoOiAyMHB4O1xuXHRcdFx0aGVpZ2h0OiAyMHB4O1xuXHRcdFx0cGFkZGluZzogY2FsYygodmFyKC0tZGVmYXVsdC1jbGlja2FibGUtYXJlYSkgLSAyMHB4KSAvIDIpO1xuXHRcdFx0ZmlsdGVyOiB2YXIoLS1iYWNrZ3JvdW5kLWludmVydC1pZi1kYXJrKTtcblx0XHR9XG5cdH1cblxuXHQmX19hdmF0YXIge1xuXHRcdGRpc3BsYXk6IGluaGVyaXQ7XG5cdH1cblxuXHQmX19ib2R5IHtcblx0XHRmbGV4LWdyb3c6IDE7XG5cdFx0cGFkZGluZy1pbmxpbmUtc3RhcnQ6IDEwcHg7XG5cdFx0bWFyZ2luLWlubGluZS1zdGFydDogMTBweDtcblx0XHRtaW4td2lkdGg6IDA7XG5cblx0XHRkaXYge1xuXHRcdFx0cG9zaXRpb246IHJlbGF0aXZlO1xuXHRcdFx0d2lkdGg6IDEwMCU7XG5cdFx0XHRvdmVyZmxvdy14OiBoaWRkZW47XG5cdFx0XHR0ZXh0LW92ZXJmbG93OiBlbGxpcHNpcztcblx0XHRcdG1hcmdpbjogLTFweCAwO1xuXHRcdH1cblx0XHRkaXY6Zmlyc3Qtb2YtdHlwZSB7XG5cdFx0XHRtYXJnaW4tdG9wOiAwO1xuXHRcdH1cblx0XHRkaXY6bGFzdC1vZi10eXBlIHtcblx0XHRcdG1hcmdpbi1ib3R0b206IDA7XG5cdFx0fVxuXG5cdFx0Jl9fbGFzdC1tZXNzYWdlLCAmX19zdGF0dXMtbWVzc2FnZSwgJl9fZW1haWwtYWRkcmVzcyB7XG5cdFx0XHRjb2xvcjogdmFyKC0tY29sb3ItdGV4dC1tYXhjb250cmFzdCk7XG5cdFx0fVxuXG5cdFx0Jjpmb2N1cy12aXNpYmxlIHtcblx0XHRcdGJveC1zaGFkb3c6IDAgMCAwIDRweCB2YXIoLS1jb2xvci1tYWluLWJhY2tncm91bmQpICFpbXBvcnRhbnQ7XG5cdFx0XHRvdXRsaW5lOiAycHggc29saWQgdmFyKC0tY29sb3ItbWFpbi10ZXh0KSAhaW1wb3J0YW50O1xuXHRcdH1cblx0fVxuXG5cdC5vdGhlci1hY3Rpb25zIHtcblx0XHR3aWR0aDogMTZweDtcblx0XHRoZWlnaHQ6IDE2cHg7XG5cdFx0Y3Vyc29yOiBwb2ludGVyO1xuXG5cdFx0aW1nIHtcblx0XHRcdGZpbHRlcjogdmFyKC0tYmFja2dyb3VuZC1pbnZlcnQtaWYtZGFyayk7XG5cdFx0fVxuXHR9XG5cblx0YnV0dG9uLm90aGVyLWFjdGlvbnMge1xuXHRcdHdpZHRoOiA0NHB4O1xuXG5cdFx0Jjpmb2N1cyB7XG5cdFx0XHRib3JkZXItY29sb3I6IHRyYW5zcGFyZW50O1xuXHRcdFx0Ym94LXNoYWRvdzogMCAwIDAgMnB4IHZhcigtLWNvbG9yLW1haW4tdGV4dCk7XG5cdFx0fVxuXG5cdFx0Jjpmb2N1cy12aXNpYmxlIHtcblx0XHRcdGJvcmRlci1yYWRpdXM6IHZhcigtLWJvcmRlci1yYWRpdXMtcGlsbCk7XG5cdFx0fVxuXHR9XG5cblx0LyogYWN0aW9ucyBtZW51ICovXG5cdC5tZW51IHtcblx0XHR0b3A6IDQ3cHg7XG5cdFx0bWFyZ2luLWlubGluZS1lbmQ6IDEzcHg7XG5cdH1cblxuXHQucG9wb3Zlcm1lbnU6OmFmdGVyIHtcblx0XHRpbnNldC1pbmxpbmUtZW5kOiAycHg7XG5cdH1cbn1cbiJdLCJzb3VyY2VSb290IjoiIn0= */</style><style>.contactsmenu[data-v-003ce6ad]{overflow-y:hidden}.contactsmenu__trigger-icon[data-v-003ce6ad]{color:var(--color-background-plain-text) !important}.contactsmenu__menu[data-v-003ce6ad]{display:flex;flex-direction:column;overflow:hidden;height:328px;max-height:inherit}.contactsmenu__menu label[for=contactsmenu__menu__search][data-v-003ce6ad]{font-weight:bold;font-size:19px;margin-inline-start:13px}.contactsmenu__menu__search-container[data-v-003ce6ad]{padding:10px;display:flex;flex:row nowrap;column-gap:10px}.contactsmenu__menu__input-wrapper[data-v-003ce6ad]{z-index:2;top:0;flex-grow:1}.contactsmenu__menu__search[data-v-003ce6ad]{width:100%;height:34px;margin-top:0 !important}.contactsmenu__menu__content[data-v-003ce6ad]{overflow-y:auto;margin-top:10px;flex:1 1 auto}.contactsmenu__menu__content__footer[data-v-003ce6ad]{display:flex;flex-direction:column;align-items:center}.contactsmenu__menu a[data-v-003ce6ad]:focus-visible{box-shadow:inset 0 0 0 2px var(--color-main-text) !important}.contactsmenu[data-v-003ce6ad] .empty-content{margin:0 !important}
/*# sourceMappingURL=data:application/json;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIndlYnBhY2s6Ly8uL2NvcmUvc3JjL3ZpZXdzL0NvbnRhY3RzTWVudS52dWUiXSwibmFtZXMiOltdLCJtYXBwaW5ncyI6IkFBQ0EsK0JBQ0MsaUJBQUEsQ0FFQSw2Q0FDQyxtREFBQSxDQUdELHFDQUNDLFlBQUEsQ0FDQSxxQkFBQSxDQUNBLGVBQUEsQ0FDQSxZQUFBLENBQ0Esa0JBQUEsQ0FFQSwyRUFDQyxnQkFBQSxDQUNBLGNBQUEsQ0FDQSx3QkFBQSxDQUdELHVEQUNDLFlBQUEsQ0FDQSxZQUFBLENBQ0EsZUFBQSxDQUNBLGVBQUEsQ0FHRCxvREFDQyxTQUFBLENBQ0EsS0FBQSxDQUNBLFdBQUEsQ0FHRCw2Q0FDQyxVQUFBLENBQ0EsV0FBQSxDQUNBLHVCQUFBLENBR0QsOENBQ0MsZUFBQSxDQUNBLGVBQUEsQ0FDQSxhQUFBLENBRUEsc0RBQ0MsWUFBQSxDQUNBLHFCQUFBLENBQ0Esa0JBQUEsQ0FLRCxxREFDQyw0REFBQSxDQUtILDhDQUNDLG1CQUFBIiwic291cmNlc0NvbnRlbnQiOlsiXG4uY29udGFjdHNtZW51IHtcblx0b3ZlcmZsb3cteTogaGlkZGVuO1xuXG5cdCZfX3RyaWdnZXItaWNvbiB7XG5cdFx0Y29sb3I6IHZhcigtLWNvbG9yLWJhY2tncm91bmQtcGxhaW4tdGV4dCkgIWltcG9ydGFudDtcblx0fVxuXG5cdCZfX21lbnUge1xuXHRcdGRpc3BsYXk6IGZsZXg7XG5cdFx0ZmxleC1kaXJlY3Rpb246IGNvbHVtbjtcblx0XHRvdmVyZmxvdzogaGlkZGVuO1xuXHRcdGhlaWdodDogY2FsYyg1MHB4ICogNiArIDJweCArIDI2cHgpO1xuXHRcdG1heC1oZWlnaHQ6IGluaGVyaXQ7XG5cblx0XHRsYWJlbFtmb3I9XCJjb250YWN0c21lbnVfX21lbnVfX3NlYXJjaFwiXSB7XG5cdFx0XHRmb250LXdlaWdodDogYm9sZDtcblx0XHRcdGZvbnQtc2l6ZTogMTlweDtcblx0XHRcdG1hcmdpbi1pbmxpbmUtc3RhcnQ6IDEzcHg7XG5cdFx0fVxuXG5cdFx0Jl9fc2VhcmNoLWNvbnRhaW5lciB7XG5cdFx0XHRwYWRkaW5nOiAxMHB4O1xuXHRcdFx0ZGlzcGxheTogZmxleDtcblx0XHRcdGZsZXg6IHJvdyBub3dyYXA7XG5cdFx0XHRjb2x1bW4tZ2FwOiAxMHB4O1xuXHRcdH1cblxuXHRcdCZfX2lucHV0LXdyYXBwZXIge1xuXHRcdFx0ei1pbmRleDogMjtcblx0XHRcdHRvcDogMDtcblx0XHRcdGZsZXgtZ3JvdzogMTtcblx0XHR9XG5cblx0XHQmX19zZWFyY2gge1xuXHRcdFx0d2lkdGg6IDEwMCU7XG5cdFx0XHRoZWlnaHQ6IDM0cHg7XG5cdFx0XHRtYXJnaW4tdG9wOiAwIWltcG9ydGFudDtcblx0XHR9XG5cblx0XHQmX19jb250ZW50IHtcblx0XHRcdG92ZXJmbG93LXk6IGF1dG87XG5cdFx0XHRtYXJnaW4tdG9wOiAxMHB4O1xuXHRcdFx0ZmxleDogMSAxIGF1dG87XG5cblx0XHRcdCZfX2Zvb3RlciB7XG5cdFx0XHRcdGRpc3BsYXk6IGZsZXg7XG5cdFx0XHRcdGZsZXgtZGlyZWN0aW9uOiBjb2x1bW47XG5cdFx0XHRcdGFsaWduLWl0ZW1zOiBjZW50ZXI7XG5cdFx0XHR9XG5cdFx0fVxuXG5cdFx0YSB7XG5cdFx0XHQmOmZvY3VzLXZpc2libGUge1xuXHRcdFx0XHRib3gtc2hhZG93OiBpbnNldCAwIDAgMCAycHggdmFyKC0tY29sb3ItbWFpbi10ZXh0KSAhaW1wb3J0YW50OyAvLyBvdmVycmlkZSBydWxlIGluIGNvcmUvY3NzL2hlYWRlcnMuc2NzcyAjaGVhZGVyIGE6Zm9jdXMtdmlzaWJsZVxuXHRcdFx0fVxuXHRcdH1cblx0fVxuXG5cdDpkZWVwKC5lbXB0eS1jb250ZW50KSB7XG5cdFx0bWFyZ2luOiAwICFpbXBvcnRhbnQ7XG5cdH1cbn1cbiJdLCJzb3VyY2VSb290IjoiIn0= */</style><style>.app-menu-icon[data-v-c4aa27f0]{box-sizing:border-box;position:relative;height:20px;width:20px}.app-menu-icon__icon[data-v-c4aa27f0]{transition:margin .1s ease-in-out;height:20px;width:20px;filter:var(--background-image-invert-if-bright);mask:var(--header-menu-icon-mask)}.app-menu-icon__unread[data-v-c4aa27f0]{color:var(--color-text-error);position:absolute;inset-block-end:15px;inset-inline-end:-5px;transition:all .1s ease-in-out}
/*# sourceMappingURL=data:application/json;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIndlYnBhY2s6Ly8uL2NvcmUvc3JjL2NvbXBvbmVudHMvQXBwTWVudUljb24udnVlIl0sIm5hbWVzIjpbXSwibWFwcGluZ3MiOiJBQUlBLGdDQUNDLHFCQUFBLENBQ0EsaUJBQUEsQ0FFQSxXQVBXLENBUVgsVUFSVyxDQVVYLHNDQUNDLGlDQUFBLENBQ0EsV0FaVSxDQWFWLFVBYlUsQ0FjViwrQ0FBQSxDQUNBLGlDQUFBLENBR0Qsd0NBQ0MsNkJBQUEsQ0FDQSxpQkFBQSxDQUVBLG9CQUFBLENBQ0EscUJBQUEsQ0FDQSw4QkFBQSIsInNvdXJjZXNDb250ZW50IjpbIlxuJGljb24tc2l6ZTogMjBweDtcbiR1bnJlYWQtaW5kaWNhdG9yLXNpemU6IDEwcHg7XG5cbi5hcHAtbWVudS1pY29uIHtcblx0Ym94LXNpemluZzogYm9yZGVyLWJveDtcblx0cG9zaXRpb246IHJlbGF0aXZlO1xuXG5cdGhlaWdodDogJGljb24tc2l6ZTtcblx0d2lkdGg6ICRpY29uLXNpemU7XG5cblx0Jl9faWNvbiB7XG5cdFx0dHJhbnNpdGlvbjogbWFyZ2luIDAuMXMgZWFzZS1pbi1vdXQ7XG5cdFx0aGVpZ2h0OiAkaWNvbi1zaXplO1xuXHRcdHdpZHRoOiAkaWNvbi1zaXplO1xuXHRcdGZpbHRlcjogdmFyKC0tYmFja2dyb3VuZC1pbWFnZS1pbnZlcnQtaWYtYnJpZ2h0KTtcblx0XHRtYXNrOiB2YXIoLS1oZWFkZXItbWVudS1pY29uLW1hc2spO1xuXHR9XG5cblx0Jl9fdW5yZWFkIHtcblx0XHRjb2xvcjogdmFyKC0tY29sb3ItdGV4dC1lcnJvcik7XG5cdFx0cG9zaXRpb246IGFic29sdXRlO1xuXHRcdC8vIEFsaWduIHRoZSBkb3QgdG8gdGhlIHRvcCByaWdodCBjb3JuZXIgb2YgdGhlIGljb25cblx0XHRpbnNldC1ibG9jay1lbmQ6IGNhbGMoJGljb24tc2l6ZSArICgkdW5yZWFkLWluZGljYXRvci1zaXplIC8gLTIpKTtcblx0XHRpbnNldC1pbmxpbmUtZW5kOiBjYWxjKCR1bnJlYWQtaW5kaWNhdG9yLXNpemUgLyAtMik7XG5cdFx0dHJhbnNpdGlvbjogYWxsIDAuMXMgZWFzZS1pbi1vdXQ7XG5cdH1cbn1cbiJdLCJzb3VyY2VSb290IjoiIn0= */</style><style>.app-menu-entry[data-v-9736071a]{--app-menu-entry-font-size: 12px;width:var(--header-height);height:var(--header-height);position:relative}.app-menu-entry__link[data-v-9736071a]{position:relative;display:flex;flex-direction:column;align-items:center;justify-content:center;color:var(--color-background-plain-text);width:calc(100% - 4px);height:calc(100% - 4px);margin:2px}.app-menu-entry__label[data-v-9736071a]{opacity:0;position:absolute;font-size:var(--app-menu-entry-font-size);color:var(--color-background-plain-text);text-align:center;bottom:0;inset-inline-start:50%;top:50%;display:block;transform:translateX(-50%);max-width:100%;text-overflow:ellipsis;overflow:hidden;letter-spacing:-0.5px}body[dir=rtl] .app-menu-entry__label[data-v-9736071a]{transform:translateX(50%) !important}.app-menu-entry__icon[data-v-9736071a]{font-size:var(--app-menu-entry-font-size)}.app-menu-entry--active .app-menu-entry__label[data-v-9736071a]{font-weight:bolder}.app-menu-entry--active[data-v-9736071a]::before{content:" ";position:absolute;pointer-events:none;border-bottom-color:var(--color-main-background);transform:translateX(-50%);width:10px;height:5px;border-radius:3px;background-color:var(--color-background-plain-text);inset-inline-start:50%;bottom:8px;display:block;transition:all var(--animation-quick) ease-in-out;opacity:1}body[dir=rtl] .app-menu-entry--active[data-v-9736071a]::before{transform:translateX(50%) !important}.app-menu-entry__icon[data-v-9736071a],.app-menu-entry__label[data-v-9736071a]{transition:all var(--animation-quick) ease-in-out}.app-menu-entry:hover .app-menu-entry__label[data-v-9736071a],.app-menu-entry:focus-within .app-menu-entry__label[data-v-9736071a]{font-weight:bold}.app-menu-entry--truncated:hover .app-menu-entry__label[data-v-9736071a],.app-menu-entry--truncated:focus-within .app-menu-entry__label[data-v-9736071a]{max-width:calc(var(--header-height) + var(--app-menu-entry-growth))}.app-menu-entry--truncated:hover+.app-menu-entry .app-menu-entry__label[data-v-9736071a],.app-menu-entry--truncated:focus-within+.app-menu-entry .app-menu-entry__label[data-v-9736071a]{font-weight:normal;max-width:calc(var(--header-height) - var(--app-menu-entry-growth))}.app-menu-entry:has(+.app-menu-entry--truncated:hover) .app-menu-entry__label[data-v-9736071a],.app-menu-entry:has(+.app-menu-entry--truncated:focus-within) .app-menu-entry__label[data-v-9736071a]{font-weight:normal;max-width:calc(var(--header-height) - var(--app-menu-entry-growth))}
/*# sourceMappingURL=data:application/json;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIndlYnBhY2s6Ly8uL2NvcmUvc3JjL2NvbXBvbmVudHMvQXBwTWVudUVudHJ5LnZ1ZSJdLCJuYW1lcyI6W10sIm1hcHBpbmdzIjoiQUFDQSxpQ0FDQyxnQ0FBQSxDQUNBLDBCQUFBLENBQ0EsMkJBQUEsQ0FDQSxpQkFBQSxDQUVBLHVDQUNDLGlCQUFBLENBQ0EsWUFBQSxDQUNBLHFCQUFBLENBQ0Esa0JBQUEsQ0FDQSxzQkFBQSxDQUVBLHdDQUFBLENBRUEsc0JBQUEsQ0FDQSx1QkFBQSxDQUNBLFVBQUEsQ0FHRCx3Q0FDQyxTQUFBLENBQ0EsaUJBQUEsQ0FDQSx5Q0FBQSxDQUVBLHdDQUFBLENBQ0EsaUJBQUEsQ0FDQSxRQUFBLENBQ0Esc0JBQUEsQ0FDQSxPQUFBLENBQ0EsYUFBQSxDQUNBLDBCQUFBLENBQ0EsY0FBQSxDQUNBLHNCQUFBLENBQ0EsZUFBQSxDQUNBLHFCQUFBLENBRUQsc0RBQ0Msb0NBQUEsQ0FHRCx1Q0FDQyx5Q0FBQSxDQUtBLGdFQUNDLGtCQUFBLENBSUQsaURBQ0MsV0FBQSxDQUNBLGlCQUFBLENBQ0EsbUJBQUEsQ0FDQSxnREFBQSxDQUNBLDBCQUFBLENBQ0EsVUFBQSxDQUNBLFVBQUEsQ0FDQSxpQkFBQSxDQUNBLG1EQUFBLENBQ0Esc0JBQUEsQ0FDQSxVQUFBLENBQ0EsYUFBQSxDQUNBLGlEQUFBLENBQ0EsU0FBQSxDQUVELCtEQUNDLG9DQUFBLENBSUYsK0VBRUMsaURBQUEsQ0FJRCxtSUFFQyxnQkFBQSxDQU9BLHlKQUNDLG1FQUFBLENBS0EseUxBQ0Msa0JBQUEsQ0FDQSxtRUFBQSxDQVFGLHFNQUNDLGtCQUFBLENBQ0EsbUVBQUEiLCJzb3VyY2VzQ29udGVudCI6WyJcbi5hcHAtbWVudS1lbnRyeSB7XG5cdC0tYXBwLW1lbnUtZW50cnktZm9udC1zaXplOiAxMnB4O1xuXHR3aWR0aDogdmFyKC0taGVhZGVyLWhlaWdodCk7XG5cdGhlaWdodDogdmFyKC0taGVhZGVyLWhlaWdodCk7XG5cdHBvc2l0aW9uOiByZWxhdGl2ZTtcblxuXHQmX19saW5rIHtcblx0XHRwb3NpdGlvbjogcmVsYXRpdmU7XG5cdFx0ZGlzcGxheTogZmxleDtcblx0XHRmbGV4LWRpcmVjdGlvbjogY29sdW1uO1xuXHRcdGFsaWduLWl0ZW1zOiBjZW50ZXI7XG5cdFx0anVzdGlmeS1jb250ZW50OiBjZW50ZXI7XG5cdFx0Ly8gU2V0IGNvbG9yIGFzIHRoaXMgaXMgc2hvd24gZGlyZWN0bHkgb24gdGhlIGJhY2tncm91bmRcblx0XHRjb2xvcjogdmFyKC0tY29sb3ItYmFja2dyb3VuZC1wbGFpbi10ZXh0KTtcblx0XHQvLyBNYWtlIHNwYWNlIGZvciBmb2N1cy12aXNpYmxlIG91dGxpbmVcblx0XHR3aWR0aDogY2FsYygxMDAlIC0gNHB4KTtcblx0XHRoZWlnaHQ6IGNhbGMoMTAwJSAtIDRweCk7XG5cdFx0bWFyZ2luOiAycHg7XG5cdH1cblxuXHQmX19sYWJlbCB7XG5cdFx0b3BhY2l0eTogMDtcblx0XHRwb3NpdGlvbjogYWJzb2x1dGU7XG5cdFx0Zm9udC1zaXplOiB2YXIoLS1hcHAtbWVudS1lbnRyeS1mb250LXNpemUpO1xuXHRcdC8vIHRoaXMgaXMgc2hvd24gZGlyZWN0bHkgb24gdGhlIGJhY2tncm91bmRcblx0XHRjb2xvcjogdmFyKC0tY29sb3ItYmFja2dyb3VuZC1wbGFpbi10ZXh0KTtcblx0XHR0ZXh0LWFsaWduOiBjZW50ZXI7XG5cdFx0Ym90dG9tOiAwO1xuXHRcdGluc2V0LWlubGluZS1zdGFydDogNTAlO1xuXHRcdHRvcDogNTAlO1xuXHRcdGRpc3BsYXk6IGJsb2NrO1xuXHRcdHRyYW5zZm9ybTogdHJhbnNsYXRlWCgtNTAlKTtcblx0XHRtYXgtd2lkdGg6IDEwMCU7XG5cdFx0dGV4dC1vdmVyZmxvdzogZWxsaXBzaXM7XG5cdFx0b3ZlcmZsb3c6IGhpZGRlbjtcblx0XHRsZXR0ZXItc3BhY2luZzogLTAuNXB4O1xuXHR9XG5cdGJvZHlbZGlyPXJ0bF0gJl9fbGFiZWwge1xuXHRcdHRyYW5zZm9ybTogdHJhbnNsYXRlWCg1MCUpICFpbXBvcnRhbnQ7XG5cdH1cblxuXHQmX19pY29uIHtcblx0XHRmb250LXNpemU6IHZhcigtLWFwcC1tZW51LWVudHJ5LWZvbnQtc2l6ZSk7XG5cdH1cblxuXHQmLS1hY3RpdmUge1xuXHRcdC8vIFdoZW4gaG92ZXIgb3IgZm9jdXMsIHNob3cgdGhlIGxhYmVsIGFuZCBtYWtlIGl0IGJvbGRlciB0aGFuIHRoZSBvdGhlciBlbnRyaWVzXG5cdFx0LmFwcC1tZW51LWVudHJ5X19sYWJlbCB7XG5cdFx0XHRmb250LXdlaWdodDogYm9sZGVyO1xuXHRcdH1cblxuXHRcdC8vIFdoZW4gYWN0aXZlIHNob3cgYSBsaW5lIGJlbG93IHRoZSBlbnRyeSBhcyBhbiBcImFjdGl2ZVwiIGluZGljYXRvclxuXHRcdCY6OmJlZm9yZSB7XG5cdFx0XHRjb250ZW50OiBcIiBcIjtcblx0XHRcdHBvc2l0aW9uOiBhYnNvbHV0ZTtcblx0XHRcdHBvaW50ZXItZXZlbnRzOiBub25lO1xuXHRcdFx0Ym9yZGVyLWJvdHRvbS1jb2xvcjogdmFyKC0tY29sb3ItbWFpbi1iYWNrZ3JvdW5kKTtcblx0XHRcdHRyYW5zZm9ybTogdHJhbnNsYXRlWCgtNTAlKTtcblx0XHRcdHdpZHRoOiAxMHB4O1xuXHRcdFx0aGVpZ2h0OiA1cHg7XG5cdFx0XHRib3JkZXItcmFkaXVzOiAzcHg7XG5cdFx0XHRiYWNrZ3JvdW5kLWNvbG9yOiB2YXIoLS1jb2xvci1iYWNrZ3JvdW5kLXBsYWluLXRleHQpO1xuXHRcdFx0aW5zZXQtaW5saW5lLXN0YXJ0OiA1MCU7XG5cdFx0XHRib3R0b206IDhweDtcblx0XHRcdGRpc3BsYXk6IGJsb2NrO1xuXHRcdFx0dHJhbnNpdGlvbjogYWxsIHZhcigtLWFuaW1hdGlvbi1xdWljaykgZWFzZS1pbi1vdXQ7XG5cdFx0XHRvcGFjaXR5OiAxO1xuXHRcdH1cblx0XHRib2R5W2Rpcj1ydGxdICY6OmJlZm9yZSB7XG5cdFx0XHR0cmFuc2Zvcm06IHRyYW5zbGF0ZVgoNTAlKSAhaW1wb3J0YW50O1xuXHRcdH1cblx0fVxuXG5cdCZfX2ljb24sXG5cdCZfX2xhYmVsIHtcblx0XHR0cmFuc2l0aW9uOiBhbGwgdmFyKC0tYW5pbWF0aW9uLXF1aWNrKSBlYXNlLWluLW91dDtcblx0fVxuXG5cdC8vIE1ha2UgdGhlIGhvdmVyZWQgZW50cnkgYm9sZCB0byBzZWUgdGhhdCBpdCBpcyBob3ZlcmVkXG5cdCY6aG92ZXIgLmFwcC1tZW51LWVudHJ5X19sYWJlbCxcblx0Jjpmb2N1cy13aXRoaW4gLmFwcC1tZW51LWVudHJ5X19sYWJlbCB7XG5cdFx0Zm9udC13ZWlnaHQ6IGJvbGQ7XG5cdH1cblxuXHQvLyBBZGp1c3QgdGhlIHdpZHRoIHdoZW4gYW4gZW50cnkgaXMgZm9jdXNzZWRcblx0Ly8gVGhlIGZvY3Vzc2VkIC8gaG92ZXJlZCBlbnRyeSBzaG91bGQgZ3Jvdywgd2hpbGUgYm90aCBuZWlnaGJvcnMgbmVlZCB0byBzaHJpbmtcblx0Ji0tdHJ1bmNhdGVkOmhvdmVyLFxuXHQmLS10cnVuY2F0ZWQ6Zm9jdXMtd2l0aGluIHtcblx0XHQuYXBwLW1lbnUtZW50cnlfX2xhYmVsIHtcblx0XHRcdG1heC13aWR0aDogY2FsYyh2YXIoLS1oZWFkZXItaGVpZ2h0KSArIHZhcigtLWFwcC1tZW51LWVudHJ5LWdyb3d0aCkpO1xuXHRcdH1cblxuXHRcdC8vIFRoZSBuZXh0IGVudHJ5IG5lZWRzIHRvIHNocmluayBoYWxmIHRoZSBncm93dGhcblx0XHQrIC5hcHAtbWVudS1lbnRyeSB7XG5cdFx0XHQuYXBwLW1lbnUtZW50cnlfX2xhYmVsIHtcblx0XHRcdFx0Zm9udC13ZWlnaHQ6IG5vcm1hbDtcblx0XHRcdFx0bWF4LXdpZHRoOiBjYWxjKHZhcigtLWhlYWRlci1oZWlnaHQpIC0gdmFyKC0tYXBwLW1lbnUtZW50cnktZ3Jvd3RoKSk7XG5cdFx0XHR9XG5cdFx0fVxuXHR9XG5cblx0Ly8gVGhlIHByZXZpb3VzIGVudHJ5IG5lZWRzIHRvIHNocmluayBoYWxmIHRoZSBncm93dGhcblx0JjpoYXMoKyAuYXBwLW1lbnUtZW50cnktLXRydW5jYXRlZDpob3ZlciksXG5cdCY6aGFzKCsgLmFwcC1tZW51LWVudHJ5LS10cnVuY2F0ZWQ6Zm9jdXMtd2l0aGluKSB7XG5cdFx0LmFwcC1tZW51LWVudHJ5X19sYWJlbCB7XG5cdFx0XHRmb250LXdlaWdodDogbm9ybWFsO1xuXHRcdFx0bWF4LXdpZHRoOiBjYWxjKHZhcigtLWhlYWRlci1oZWlnaHQpIC0gdmFyKC0tYXBwLW1lbnUtZW50cnktZ3Jvd3RoKSk7XG5cdFx0fVxuXHR9XG59XG4iXSwic291cmNlUm9vdCI6IiJ9 */</style><style>.app-menu-entry:hover .app-menu-entry__icon,.app-menu-entry:focus-within .app-menu-entry__icon,.app-menu__list:hover .app-menu-entry__icon,.app-menu__list:focus-within .app-menu-entry__icon{margin-block-end:1lh}.app-menu-entry:hover .app-menu-entry__label,.app-menu-entry:focus-within .app-menu-entry__label,.app-menu__list:hover .app-menu-entry__label,.app-menu__list:focus-within .app-menu-entry__label{opacity:1}.app-menu-entry:hover .app-menu-entry--active::before,.app-menu-entry:focus-within .app-menu-entry--active::before,.app-menu__list:hover .app-menu-entry--active::before,.app-menu__list:focus-within .app-menu-entry--active::before{opacity:0}.app-menu-entry:hover .app-menu-icon__unread,.app-menu-entry:focus-within .app-menu-icon__unread,.app-menu__list:hover .app-menu-icon__unread,.app-menu__list:focus-within .app-menu-icon__unread{opacity:0}
/*# sourceMappingURL=data:application/json;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIndlYnBhY2s6Ly8uL2NvcmUvc3JjL2NvbXBvbmVudHMvQXBwTWVudUVudHJ5LnZ1ZSJdLCJuYW1lcyI6W10sIm1hcHBpbmdzIjoiQUFPQyw4TEFDQyxvQkFBQSxDQUlELGtNQUNDLFNBQUEsQ0FJRCxzT0FDQyxTQUFBLENBR0Qsa01BQ0MsU0FBQSIsInNvdXJjZXNDb250ZW50IjpbIlxuLy8gU2hvd2luZyB0aGUgbGFiZWxcbi5hcHAtbWVudS1lbnRyeTpob3Zlcixcbi5hcHAtbWVudS1lbnRyeTpmb2N1cy13aXRoaW4sXG4uYXBwLW1lbnVfX2xpc3Q6aG92ZXIsXG4uYXBwLW1lbnVfX2xpc3Q6Zm9jdXMtd2l0aGluIHtcblx0Ly8gTW92ZSBpY29uIHVwIHNvIHRoYXQgdGhlIG5hbWUgZG9lcyBub3Qgb3ZlcmZsb3cgdGhlIGljb25cblx0LmFwcC1tZW51LWVudHJ5X19pY29uIHtcblx0XHRtYXJnaW4tYmxvY2stZW5kOiAxbGg7XG5cdH1cblxuXHQvLyBNYWtlIHRoZSBsYWJlbCB2aXNpYmxlXG5cdC5hcHAtbWVudS1lbnRyeV9fbGFiZWwge1xuXHRcdG9wYWNpdHk6IDE7XG5cdH1cblxuXHQvLyBIaWRlIGluZGljYXRvciB3aGVuIHRoZSB0ZXh0IGlzIHNob3duXG5cdC5hcHAtbWVudS1lbnRyeS0tYWN0aXZlOjpiZWZvcmUge1xuXHRcdG9wYWNpdHk6IDA7XG5cdH1cblxuXHQuYXBwLW1lbnUtaWNvbl9fdW5yZWFkIHtcblx0XHRvcGFjaXR5OiAwO1xuXHR9XG59XG4iXSwic291cmNlUm9vdCI6IiJ9 */</style><style>.app-menu[data-v-6def076f]{--app-menu-entry-growth: calc(var(--default-grid-baseline) * 4);display:flex;flex:1 1;width:0}.app-menu__list[data-v-6def076f]{display:flex;flex-wrap:nowrap;margin-inline:calc(var(--app-menu-entry-growth)/2)}.app-menu__overflow[data-v-6def076f]{margin-block:auto}.app-menu__overflow[data-v-6def076f] .button-vue--vue-tertiary{opacity:.7;margin:3px;filter:var(--background-image-invert-if-bright)}.app-menu__overflow[data-v-6def076f] .button-vue--vue-tertiary:not([aria-expanded=true]){color:var(--color-background-plain-text)}.app-menu__overflow[data-v-6def076f] .button-vue--vue-tertiary:not([aria-expanded=true]):hover{opacity:1;background-color:rgba(0,0,0,0) !important}.app-menu__overflow[data-v-6def076f] .button-vue--vue-tertiary:focus-visible{opacity:1;outline:none !important}.app-menu__overflow-entry[data-v-6def076f] .action-link__icon{filter:var(--background-invert-if-bright) !important}
/*# sourceMappingURL=data:application/json;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIndlYnBhY2s6Ly8uL2NvcmUvc3JjL2NvbXBvbmVudHMvQXBwTWVudS52dWUiXSwibmFtZXMiOltdLCJtYXBwaW5ncyI6IkFBQ0EsMkJBRUMsK0RBQUEsQ0FDQSxZQUFBLENBQ0EsUUFBQSxDQUNBLE9BQUEsQ0FFQSxpQ0FDQyxZQUFBLENBQ0EsZ0JBQUEsQ0FDQSxrREFBQSxDQUdELHFDQUNDLGlCQUFBLENBR0EsK0RBQ0MsVUFBQSxDQUNBLFVBQUEsQ0FDQSwrQ0FBQSxDQUdBLHlGQUNDLHdDQUFBLENBRUEsK0ZBQ0MsU0FBQSxDQUNBLHlDQUFBLENBSUYsNkVBQ0MsU0FBQSxDQUNBLHVCQUFBLENBTUYsOERBRUMsb0RBQUEiLCJzb3VyY2VzQ29udGVudCI6WyJcbi5hcHAtbWVudSB7XG5cdC8vIFRoZSBzaXplIHRoZSBjdXJyZW50bHkgZm9jdXNzZWQgZW50cnkgd2lsbCBncm93IHRvIHNob3cgdGhlIGZ1bGwgbmFtZVxuXHQtLWFwcC1tZW51LWVudHJ5LWdyb3d0aDogY2FsYyh2YXIoLS1kZWZhdWx0LWdyaWQtYmFzZWxpbmUpICogNCk7XG5cdGRpc3BsYXk6IGZsZXg7XG5cdGZsZXg6IDEgMTtcblx0d2lkdGg6IDA7XG5cblx0Jl9fbGlzdCB7XG5cdFx0ZGlzcGxheTogZmxleDtcblx0XHRmbGV4LXdyYXA6IG5vd3JhcDtcblx0XHRtYXJnaW4taW5saW5lOiBjYWxjKHZhcigtLWFwcC1tZW51LWVudHJ5LWdyb3d0aCkgLyAyKTtcblx0fVxuXG5cdCZfX292ZXJmbG93IHtcblx0XHRtYXJnaW4tYmxvY2s6IGF1dG87XG5cblx0XHQvLyBBZGp1c3QgdGhlIG92ZXJmbG93IE5jQWN0aW9ucyBzdHlsZXMgYXMgdGhleSBhcmUgZGlyZWN0bHkgcmVuZGVyZWQgb24gdGhlIGJhY2tncm91bmRcblx0XHQ6ZGVlcCguYnV0dG9uLXZ1ZS0tdnVlLXRlcnRpYXJ5KSB7XG5cdFx0XHRvcGFjaXR5OiAuNztcblx0XHRcdG1hcmdpbjogM3B4O1xuXHRcdFx0ZmlsdGVyOiB2YXIoLS1iYWNrZ3JvdW5kLWltYWdlLWludmVydC1pZi1icmlnaHQpO1xuXG5cdFx0XHQvKiBSZW1vdmUgYWxsIGJhY2tncm91bmQgYW5kIGFsaWduIHRleHQgY29sb3IgaWYgbm90IGV4cGFuZGVkICovXG5cdFx0XHQmOm5vdChbYXJpYS1leHBhbmRlZD1cInRydWVcIl0pIHtcblx0XHRcdFx0Y29sb3I6IHZhcigtLWNvbG9yLWJhY2tncm91bmQtcGxhaW4tdGV4dCk7XG5cblx0XHRcdFx0Jjpob3ZlciB7XG5cdFx0XHRcdFx0b3BhY2l0eTogMTtcblx0XHRcdFx0XHRiYWNrZ3JvdW5kLWNvbG9yOiB0cmFuc3BhcmVudCAhaW1wb3J0YW50O1xuXHRcdFx0XHR9XG5cdFx0XHR9XG5cblx0XHRcdCY6Zm9jdXMtdmlzaWJsZSB7XG5cdFx0XHRcdG9wYWNpdHk6IDE7XG5cdFx0XHRcdG91dGxpbmU6IG5vbmUgIWltcG9ydGFudDtcblx0XHRcdH1cblx0XHR9XG5cdH1cblxuXHQmX19vdmVyZmxvdy1lbnRyeSB7XG5cdFx0OmRlZXAoLmFjdGlvbi1saW5rX19pY29uKSB7XG5cdFx0XHQvLyBJY29ucyBhcmUgYnJpZ2h0IHNvIGludmVydCB0aGVtIGlmIGJyaWdodCBjb2xvciB0aGVtZSA9PSBicmlnaHQgYmFja2dyb3VuZCBpcyB1c2VkXG5cdFx0XHRmaWx0ZXI6IHZhcigtLWJhY2tncm91bmQtaW52ZXJ0LWlmLWJyaWdodCkgIWltcG9ydGFudDtcblx0XHR9XG5cdH1cbn1cbiJdLCJzb3VyY2VSb290IjoiIn0= */</style><style>/**
* SPDX-FileCopyrightText: 2019 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/**
* SPDX-FileCopyrightText: 2021 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/*
* Ensure proper alignment of the vue material icons
*/
.material-design-icon[data-v-be68de56] {
display: flex;
align-self: center;
justify-self: center;
align-items: center;
justify-content: center;
}
.list-item__wrapper[data-v-be68de56] {
display: flex;
position: relative;
width: 100%;
padding: 2px 4px;
}
.list-item__wrapper[data-v-be68de56]:first-of-type {
padding-block-start: 4px;
}
.list-item__wrapper[data-v-be68de56]:last-of-type {
padding-block-end: 4px;
}
.list-item__wrapper--active .list-item[data-v-be68de56], .list-item__wrapper.active .list-item[data-v-be68de56] {
background-color: var(--color-primary-element);
color: var(--color-primary-element-text) !important;
}
.list-item__wrapper--active .list-item[data-v-be68de56]:hover, .list-item__wrapper--active .list-item[data-v-be68de56]:focus-within, .list-item__wrapper--active .list-item[data-v-be68de56]:has(:focus-visible), .list-item__wrapper--active .list-item[data-v-be68de56]:has(:active), .list-item__wrapper.active .list-item[data-v-be68de56]:hover, .list-item__wrapper.active .list-item[data-v-be68de56]:focus-within, .list-item__wrapper.active .list-item[data-v-be68de56]:has(:focus-visible), .list-item__wrapper.active .list-item[data-v-be68de56]:has(:active) {
background-color: var(--color-primary-element-hover);
}
.list-item__wrapper--active .list-item-content__name[data-v-be68de56],
.list-item__wrapper--active .list-item-content__subname[data-v-be68de56],
.list-item__wrapper--active .list-item-content__details[data-v-be68de56],
.list-item__wrapper--active .list-item-details__details[data-v-be68de56], .list-item__wrapper.active .list-item-content__name[data-v-be68de56],
.list-item__wrapper.active .list-item-content__subname[data-v-be68de56],
.list-item__wrapper.active .list-item-content__details[data-v-be68de56],
.list-item__wrapper.active .list-item-details__details[data-v-be68de56] {
color: var(--color-primary-element-text) !important;
}
.list-item__wrapper .list-item-content__name[data-v-be68de56],
.list-item__wrapper .list-item-content__subname[data-v-be68de56],
.list-item__wrapper .list-item-content__details[data-v-be68de56],
.list-item__wrapper .list-item-details__details[data-v-be68de56] {
white-space: nowrap;
margin-block: 0;
margin-inline: 0 auto;
overflow: hidden;
text-overflow: ellipsis;
}
.list-item-content__name[data-v-be68de56] {
min-width: 100px;
flex: 1 1 10%;
font-weight: 500;
}
.list-item-content__subname[data-v-be68de56] {
flex: 1 0;
min-width: 0;
color: var(--color-text-maxcontrast);
}
.list-item-content__subname--bold[data-v-be68de56] {
font-weight: 500;
}
.list-item[data-v-be68de56] {
--list-item-padding: var(--default-grid-baseline);
--list-item-height: 2lh;
--list-item-border-radius: var(--border-radius-element, 32px);
box-sizing: border-box;
display: flex;
position: relative;
flex: 0 0 auto;
justify-content: flex-start;
padding: var(--list-item-padding);
width: 100%;
border-radius: var(--border-radius-element, 32px);
cursor: pointer;
transition: background-color var(--animation-quick) ease-in-out;
list-style: none;
}
.list-item[data-v-be68de56]:hover, .list-item[data-v-be68de56]:focus-within, .list-item[data-v-be68de56]:has(:active), .list-item[data-v-be68de56]:has(:focus-visible) {
background-color: var(--color-background-hover);
}
.list-item[data-v-be68de56]:has(.list-item__anchor:focus-visible) {
outline: 2px solid var(--color-main-text);
box-shadow: 0 0 0 4px var(--color-main-background);
}
.list-item--compact[data-v-be68de56] {
--list-item-padding: calc(0.5 * var(--default-grid-baseline)) var(--default-grid-baseline);
}
.list-item--compact[data-v-be68de56]:not(:has(.list-item-content__subname)) {
--list-item-height: var(--default-clickable-area);
}
.list-item--legacy[data-v-be68de56] {
--list-item-padding: calc(2 * var(--default-grid-baseline));
}
.list-item--legacy.list-item--compact[data-v-be68de56] {
--list-item-padding: var(--default-grid-baseline) calc(2 * var(--default-grid-baseline));
}
.list-item--one-line[data-v-be68de56] {
--list-item-height: var(--default-clickable-area);
--list-item-border-radius: var(--border-radius-element, calc(var(--default-clickable-area) / 2));
--list-item-padding: var(--default-grid-baseline);
}
.list-item--one-line.list-item--one-line--legacy[data-v-be68de56] {
--list-item-padding: 2px calc((var(--list-item-height) - var(--list-item-border-radius)) / 2);
}
.list-item--one-line .list-item-content__main[data-v-be68de56] {
display: flex;
justify-content: start;
gap: 12px;
min-width: 0;
}
.list-item--one-line .list-item-content__details[data-v-be68de56] {
flex-direction: row;
align-items: center;
justify-content: end;
}
.list-item--one-line .list-item-content__name[data-v-be68de56] {
align-self: center;
max-width: 300px;
}
.list-item__anchor[data-v-be68de56] {
color: inherit;
display: flex;
flex: 1 0 auto;
align-items: center;
height: var(--list-item-height);
min-width: 0;
}
.list-item__anchor[data-v-be68de56]:focus-visible {
outline: none;
}
.list-item-content[data-v-be68de56] {
display: flex;
flex: 1 0;
justify-content: space-between;
padding-inline-start: calc(2 * var(--default-grid-baseline));
min-width: 0;
}
.list-item-content__main[data-v-be68de56] {
flex: 1 0;
width: 0;
margin: auto 0;
}
.list-item-content__main--oneline[data-v-be68de56] {
display: flex;
}
.list-item-content__details[data-v-be68de56] {
display: flex;
flex-direction: column;
justify-content: end;
align-items: end;
}
.list-item-content__actions[data-v-be68de56], .list-item-content__extra-actions[data-v-be68de56] {
flex: 0 0 auto;
align-self: center;
justify-content: center;
margin-inline-start: var(--default-grid-baseline);
}
.list-item-content__extra-actions[data-v-be68de56] {
display: flex;
align-items: center;
gap: var(--default-grid-baseline);
}
.list-item-details__details[data-v-be68de56] {
color: var(--color-text-maxcontrast);
margin: 0 9px !important;
font-weight: normal;
}
.list-item-details__extra[data-v-be68de56] {
margin: 2px 4px 0 4px;
display: flex;
align-items: center;
}
.list-item-details__indicator[data-v-be68de56] {
margin: 0 5px;
}
.list-item__extra[data-v-be68de56] {
margin-top: var(--default-grid-baseline);
}
/*# sourceMappingURL=data:application/json;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIndlYnBhY2s6Ly8uL25vZGVfbW9kdWxlcy9AbmV4dGNsb3VkL3Z1ZS9kaXN0L2Fzc2V0cy9OY0xpc3RJdGVtLUJYMk4tOUR0LmNzcyJdLCJuYW1lcyI6W10sIm1hcHBpbmdzIjoiQUFBQTs7O0VBR0U7QUFDRjs7O0VBR0U7QUFDRjs7Q0FFQztBQUNEO0VBQ0UsYUFBYTtFQUNiLGtCQUFrQjtFQUNsQixvQkFBb0I7RUFDcEIsbUJBQW1CO0VBQ25CLHVCQUF1QjtBQUN6QjtBQUNBO0VBQ0UsYUFBYTtFQUNiLGtCQUFrQjtFQUNsQixXQUFXO0VBQ1gsZ0JBQWdCO0FBQ2xCO0FBQ0E7RUFDRSx3QkFBd0I7QUFDMUI7QUFDQTtFQUNFLHNCQUFzQjtBQUN4QjtBQUNBO0VBQ0UsOENBQThDO0VBQzlDLG1EQUFtRDtBQUNyRDtBQUNBO0VBQ0Usb0RBQW9EO0FBQ3REO0FBQ0E7Ozs7Ozs7RUFPRSxtREFBbUQ7QUFDckQ7QUFDQTs7OztFQUlFLG1CQUFtQjtFQUNuQixlQUFlO0VBQ2YscUJBQXFCO0VBQ3JCLGdCQUFnQjtFQUNoQix1QkFBdUI7QUFDekI7QUFDQTtFQUNFLGdCQUFnQjtFQUNoQixhQUFhO0VBQ2IsZ0JBQWdCO0FBQ2xCO0FBQ0E7RUFDRSxTQUFTO0VBQ1QsWUFBWTtFQUNaLG9DQUFvQztBQUN0QztBQUNBO0VBQ0UsZ0JBQWdCO0FBQ2xCO0FBQ0E7RUFDRSxpREFBaUQ7RUFDakQsdUJBQXVCO0VBQ3ZCLDZEQUE2RDtFQUM3RCxzQkFBc0I7RUFDdEIsYUFBYTtFQUNiLGtCQUFrQjtFQUNsQixjQUFjO0VBQ2QsMkJBQTJCO0VBQzNCLGlDQUFpQztFQUNqQyxXQUFXO0VBQ1gsaURBQWlEO0VBQ2pELGVBQWU7RUFDZiwrREFBK0Q7RUFDL0QsZ0JBQWdCO0FBQ2xCO0FBQ0E7RUFDRSwrQ0FBK0M7QUFDakQ7QUFDQTtFQUNFLHlDQUF5QztFQUN6QyxrREFBa0Q7QUFDcEQ7QUFDQTtFQUNFLDBGQUEwRjtBQUM1RjtBQUNBO0VBQ0UsaURBQWlEO0FBQ25EO0FBQ0E7RUFDRSwyREFBMkQ7QUFDN0Q7QUFDQTtFQUNFLHdGQUF3RjtBQUMxRjtBQUNBO0VBQ0UsaURBQWlEO0VBQ2pELGdHQUFnRztFQUNoRyxpREFBaUQ7QUFDbkQ7QUFDQTtFQUNFLDZGQUE2RjtBQUMvRjtBQUNBO0VBQ0UsYUFBYTtFQUNiLHNCQUFzQjtFQUN0QixTQUFTO0VBQ1QsWUFBWTtBQUNkO0FBQ0E7RUFDRSxtQkFBbUI7RUFDbkIsbUJBQW1CO0VBQ25CLG9CQUFvQjtBQUN0QjtBQUNBO0VBQ0Usa0JBQWtCO0VBQ2xCLGdCQUFnQjtBQUNsQjtBQUNBO0VBQ0UsY0FBYztFQUNkLGFBQWE7RUFDYixjQUFjO0VBQ2QsbUJBQW1CO0VBQ25CLCtCQUErQjtFQUMvQixZQUFZO0FBQ2Q7QUFDQTtFQUNFLGFBQWE7QUFDZjtBQUNBO0VBQ0UsYUFBYTtFQUNiLFNBQVM7RUFDVCw4QkFBOEI7RUFDOUIsNERBQTREO0VBQzVELFlBQVk7QUFDZDtBQUNBO0VBQ0UsU0FBUztFQUNULFFBQVE7RUFDUixjQUFjO0FBQ2hCO0FBQ0E7RUFDRSxhQUFhO0FBQ2Y7QUFDQTtFQUNFLGFBQWE7RUFDYixzQkFBc0I7RUFDdEIsb0JBQW9CO0VBQ3BCLGdCQUFnQjtBQUNsQjtBQUNBO0VBQ0UsY0FBYztFQUNkLGtCQUFrQjtFQUNsQix1QkFBdUI7RUFDdkIsaURBQWlEO0FBQ25EO0FBQ0E7RUFDRSxhQUFhO0VBQ2IsbUJBQW1CO0VBQ25CLGlDQUFpQztBQUNuQztBQUNBO0VBQ0Usb0NBQW9DO0VBQ3BDLHdCQUF3QjtFQUN4QixtQkFBbUI7QUFDckI7QUFDQTtFQUNFLHFCQUFxQjtFQUNyQixhQUFhO0VBQ2IsbUJBQW1CO0FBQ3JCO0FBQ0E7RUFDRSxhQUFhO0FBQ2Y7QUFDQTtFQUNFLHdDQUF3QztBQUMxQyIsInNvdXJjZXNDb250ZW50IjpbIi8qKlxuICogU1BEWC1GaWxlQ29weXJpZ2h0VGV4dDogMjAxOSBOZXh0Y2xvdWQgR21iSCBhbmQgTmV4dGNsb3VkIGNvbnRyaWJ1dG9yc1xuICogU1BEWC1MaWNlbnNlLUlkZW50aWZpZXI6IEFHUEwtMy4wLW9yLWxhdGVyXG4gKi9cbi8qKlxuICogU1BEWC1GaWxlQ29weXJpZ2h0VGV4dDogMjAyMSBOZXh0Y2xvdWQgR21iSCBhbmQgTmV4dGNsb3VkIGNvbnRyaWJ1dG9yc1xuICogU1BEWC1MaWNlbnNlLUlkZW50aWZpZXI6IEFHUEwtMy4wLW9yLWxhdGVyXG4gKi9cbi8qXG4qIEVuc3VyZSBwcm9wZXIgYWxpZ25tZW50IG9mIHRoZSB2dWUgbWF0ZXJpYWwgaWNvbnNcbiovXG4ubWF0ZXJpYWwtZGVzaWduLWljb25bZGF0YS12LWJlNjhkZTU2XSB7XG4gIGRpc3BsYXk6IGZsZXg7XG4gIGFsaWduLXNlbGY6IGNlbnRlcjtcbiAganVzdGlmeS1zZWxmOiBjZW50ZXI7XG4gIGFsaWduLWl0ZW1zOiBjZW50ZXI7XG4gIGp1c3RpZnktY29udGVudDogY2VudGVyO1xufVxuLmxpc3QtaXRlbV9fd3JhcHBlcltkYXRhLXYtYmU2OGRlNTZdIHtcbiAgZGlzcGxheTogZmxleDtcbiAgcG9zaXRpb246IHJlbGF0aXZlO1xuICB3aWR0aDogMTAwJTtcbiAgcGFkZGluZzogMnB4IDRweDtcbn1cbi5saXN0LWl0ZW1fX3dyYXBwZXJbZGF0YS12LWJlNjhkZTU2XTpmaXJzdC1vZi10eXBlIHtcbiAgcGFkZGluZy1ibG9jay1zdGFydDogNHB4O1xufVxuLmxpc3QtaXRlbV9fd3JhcHBlcltkYXRhLXYtYmU2OGRlNTZdOmxhc3Qtb2YtdHlwZSB7XG4gIHBhZGRpbmctYmxvY2stZW5kOiA0cHg7XG59XG4ubGlzdC1pdGVtX193cmFwcGVyLS1hY3RpdmUgLmxpc3QtaXRlbVtkYXRhLXYtYmU2OGRlNTZdLCAubGlzdC1pdGVtX193cmFwcGVyLmFjdGl2ZSAubGlzdC1pdGVtW2RhdGEtdi1iZTY4ZGU1Nl0ge1xuICBiYWNrZ3JvdW5kLWNvbG9yOiB2YXIoLS1jb2xvci1wcmltYXJ5LWVsZW1lbnQpO1xuICBjb2xvcjogdmFyKC0tY29sb3ItcHJpbWFyeS1lbGVtZW50LXRleHQpICFpbXBvcnRhbnQ7XG59XG4ubGlzdC1pdGVtX193cmFwcGVyLS1hY3RpdmUgLmxpc3QtaXRlbVtkYXRhLXYtYmU2OGRlNTZdOmhvdmVyLCAubGlzdC1pdGVtX193cmFwcGVyLS1hY3RpdmUgLmxpc3QtaXRlbVtkYXRhLXYtYmU2OGRlNTZdOmZvY3VzLXdpdGhpbiwgLmxpc3QtaXRlbV9fd3JhcHBlci0tYWN0aXZlIC5saXN0LWl0ZW1bZGF0YS12LWJlNjhkZTU2XTpoYXMoOmZvY3VzLXZpc2libGUpLCAubGlzdC1pdGVtX193cmFwcGVyLS1hY3RpdmUgLmxpc3QtaXRlbVtkYXRhLXYtYmU2OGRlNTZdOmhhcyg6YWN0aXZlKSwgLmxpc3QtaXRlbV9fd3JhcHBlci5hY3RpdmUgLmxpc3QtaXRlbVtkYXRhLXYtYmU2OGRlNTZdOmhvdmVyLCAubGlzdC1pdGVtX193cmFwcGVyLmFjdGl2ZSAubGlzdC1pdGVtW2RhdGEtdi1iZTY4ZGU1Nl06Zm9jdXMtd2l0aGluLCAubGlzdC1pdGVtX193cmFwcGVyLmFjdGl2ZSAubGlzdC1pdGVtW2RhdGEtdi1iZTY4ZGU1Nl06aGFzKDpmb2N1cy12aXNpYmxlKSwgLmxpc3QtaXRlbV9fd3JhcHBlci5hY3RpdmUgLmxpc3QtaXRlbVtkYXRhLXYtYmU2OGRlNTZdOmhhcyg6YWN0aXZlKSB7XG4gIGJhY2tncm91bmQtY29sb3I6IHZhcigtLWNvbG9yLXByaW1hcnktZWxlbWVudC1ob3Zlcik7XG59XG4ubGlzdC1pdGVtX193cmFwcGVyLS1hY3RpdmUgLmxpc3QtaXRlbS1jb250ZW50X19uYW1lW2RhdGEtdi1iZTY4ZGU1Nl0sXG4ubGlzdC1pdGVtX193cmFwcGVyLS1hY3RpdmUgLmxpc3QtaXRlbS1jb250ZW50X19zdWJuYW1lW2RhdGEtdi1iZTY4ZGU1Nl0sXG4ubGlzdC1pdGVtX193cmFwcGVyLS1hY3RpdmUgLmxpc3QtaXRlbS1jb250ZW50X19kZXRhaWxzW2RhdGEtdi1iZTY4ZGU1Nl0sXG4ubGlzdC1pdGVtX193cmFwcGVyLS1hY3RpdmUgLmxpc3QtaXRlbS1kZXRhaWxzX19kZXRhaWxzW2RhdGEtdi1iZTY4ZGU1Nl0sIC5saXN0LWl0ZW1fX3dyYXBwZXIuYWN0aXZlIC5saXN0LWl0ZW0tY29udGVudF9fbmFtZVtkYXRhLXYtYmU2OGRlNTZdLFxuLmxpc3QtaXRlbV9fd3JhcHBlci5hY3RpdmUgLmxpc3QtaXRlbS1jb250ZW50X19zdWJuYW1lW2RhdGEtdi1iZTY4ZGU1Nl0sXG4ubGlzdC1pdGVtX193cmFwcGVyLmFjdGl2ZSAubGlzdC1pdGVtLWNvbnRlbnRfX2RldGFpbHNbZGF0YS12LWJlNjhkZTU2XSxcbi5saXN0LWl0ZW1fX3dyYXBwZXIuYWN0aXZlIC5saXN0LWl0ZW0tZGV0YWlsc19fZGV0YWlsc1tkYXRhLXYtYmU2OGRlNTZdIHtcbiAgY29sb3I6IHZhcigtLWNvbG9yLXByaW1hcnktZWxlbWVudC10ZXh0KSAhaW1wb3J0YW50O1xufVxuLmxpc3QtaXRlbV9fd3JhcHBlciAubGlzdC1pdGVtLWNvbnRlbnRfX25hbWVbZGF0YS12LWJlNjhkZTU2XSxcbi5saXN0LWl0ZW1fX3dyYXBwZXIgLmxpc3QtaXRlbS1jb250ZW50X19zdWJuYW1lW2RhdGEtdi1iZTY4ZGU1Nl0sXG4ubGlzdC1pdGVtX193cmFwcGVyIC5saXN0LWl0ZW0tY29udGVudF9fZGV0YWlsc1tkYXRhLXYtYmU2OGRlNTZdLFxuLmxpc3QtaXRlbV9fd3JhcHBlciAubGlzdC1pdGVtLWRldGFpbHNfX2RldGFpbHNbZGF0YS12LWJlNjhkZTU2XSB7XG4gIHdoaXRlLXNwYWNlOiBub3dyYXA7XG4gIG1hcmdpbi1ibG9jazogMDtcbiAgbWFyZ2luLWlubGluZTogMCBhdXRvO1xuICBvdmVyZmxvdzogaGlkZGVuO1xuICB0ZXh0LW92ZXJmbG93OiBlbGxpcHNpcztcbn1cbi5saXN0LWl0ZW0tY29udGVudF9fbmFtZVtkYXRhLXYtYmU2OGRlNTZdIHtcbiAgbWluLXdpZHRoOiAxMDBweDtcbiAgZmxleDogMSAxIDEwJTtcbiAgZm9udC13ZWlnaHQ6IDUwMDtcbn1cbi5saXN0LWl0ZW0tY29udGVudF9fc3VibmFtZVtkYXRhLXYtYmU2OGRlNTZdIHtcbiAgZmxleDogMSAwO1xuICBtaW4td2lkdGg6IDA7XG4gIGNvbG9yOiB2YXIoLS1jb2xvci10ZXh0LW1heGNvbnRyYXN0KTtcbn1cbi5saXN0LWl0ZW0tY29udGVudF9fc3VibmFtZS0tYm9sZFtkYXRhLXYtYmU2OGRlNTZdIHtcbiAgZm9udC13ZWlnaHQ6IDUwMDtcbn1cbi5saXN0LWl0ZW1bZGF0YS12LWJlNjhkZTU2XSB7XG4gIC0tbGlzdC1pdGVtLXBhZGRpbmc6IHZhcigtLWRlZmF1bHQtZ3JpZC1iYXNlbGluZSk7XG4gIC0tbGlzdC1pdGVtLWhlaWdodDogMmxoO1xuICAtLWxpc3QtaXRlbS1ib3JkZXItcmFkaXVzOiB2YXIoLS1ib3JkZXItcmFkaXVzLWVsZW1lbnQsIDMycHgpO1xuICBib3gtc2l6aW5nOiBib3JkZXItYm94O1xuICBkaXNwbGF5OiBmbGV4O1xuICBwb3NpdGlvbjogcmVsYXRpdmU7XG4gIGZsZXg6IDAgMCBhdXRvO1xuICBqdXN0aWZ5LWNvbnRlbnQ6IGZsZXgtc3RhcnQ7XG4gIHBhZGRpbmc6IHZhcigtLWxpc3QtaXRlbS1wYWRkaW5nKTtcbiAgd2lkdGg6IDEwMCU7XG4gIGJvcmRlci1yYWRpdXM6IHZhcigtLWJvcmRlci1yYWRpdXMtZWxlbWVudCwgMzJweCk7XG4gIGN1cnNvcjogcG9pbnRlcjtcbiAgdHJhbnNpdGlvbjogYmFja2dyb3VuZC1jb2xvciB2YXIoLS1hbmltYXRpb24tcXVpY2spIGVhc2UtaW4tb3V0O1xuICBsaXN0LXN0eWxlOiBub25lO1xufVxuLmxpc3QtaXRlbVtkYXRhLXYtYmU2OGRlNTZdOmhvdmVyLCAubGlzdC1pdGVtW2RhdGEtdi1iZTY4ZGU1Nl06Zm9jdXMtd2l0aGluLCAubGlzdC1pdGVtW2RhdGEtdi1iZTY4ZGU1Nl06aGFzKDphY3RpdmUpLCAubGlzdC1pdGVtW2RhdGEtdi1iZTY4ZGU1Nl06aGFzKDpmb2N1cy12aXNpYmxlKSB7XG4gIGJhY2tncm91bmQtY29sb3I6IHZhcigtLWNvbG9yLWJhY2tncm91bmQtaG92ZXIpO1xufVxuLmxpc3QtaXRlbVtkYXRhLXYtYmU2OGRlNTZdOmhhcygubGlzdC1pdGVtX19hbmNob3I6Zm9jdXMtdmlzaWJsZSkge1xuICBvdXRsaW5lOiAycHggc29saWQgdmFyKC0tY29sb3ItbWFpbi10ZXh0KTtcbiAgYm94LXNoYWRvdzogMCAwIDAgNHB4IHZhcigtLWNvbG9yLW1haW4tYmFja2dyb3VuZCk7XG59XG4ubGlzdC1pdGVtLS1jb21wYWN0W2RhdGEtdi1iZTY4ZGU1Nl0ge1xuICAtLWxpc3QtaXRlbS1wYWRkaW5nOiBjYWxjKDAuNSAqIHZhcigtLWRlZmF1bHQtZ3JpZC1iYXNlbGluZSkpIHZhcigtLWRlZmF1bHQtZ3JpZC1iYXNlbGluZSk7XG59XG4ubGlzdC1pdGVtLS1jb21wYWN0W2RhdGEtdi1iZTY4ZGU1Nl06bm90KDpoYXMoLmxpc3QtaXRlbS1jb250ZW50X19zdWJuYW1lKSkge1xuICAtLWxpc3QtaXRlbS1oZWlnaHQ6IHZhcigtLWRlZmF1bHQtY2xpY2thYmxlLWFyZWEpO1xufVxuLmxpc3QtaXRlbS0tbGVnYWN5W2RhdGEtdi1iZTY4ZGU1Nl0ge1xuICAtLWxpc3QtaXRlbS1wYWRkaW5nOiBjYWxjKDIgKiB2YXIoLS1kZWZhdWx0LWdyaWQtYmFzZWxpbmUpKTtcbn1cbi5saXN0LWl0ZW0tLWxlZ2FjeS5saXN0LWl0ZW0tLWNvbXBhY3RbZGF0YS12LWJlNjhkZTU2XSB7XG4gIC0tbGlzdC1pdGVtLXBhZGRpbmc6IHZhcigtLWRlZmF1bHQtZ3JpZC1iYXNlbGluZSkgY2FsYygyICogdmFyKC0tZGVmYXVsdC1ncmlkLWJhc2VsaW5lKSk7XG59XG4ubGlzdC1pdGVtLS1vbmUtbGluZVtkYXRhLXYtYmU2OGRlNTZdIHtcbiAgLS1saXN0LWl0ZW0taGVpZ2h0OiB2YXIoLS1kZWZhdWx0LWNsaWNrYWJsZS1hcmVhKTtcbiAgLS1saXN0LWl0ZW0tYm9yZGVyLXJhZGl1czogdmFyKC0tYm9yZGVyLXJhZGl1cy1lbGVtZW50LCBjYWxjKHZhcigtLWRlZmF1bHQtY2xpY2thYmxlLWFyZWEpIC8gMikpO1xuICAtLWxpc3QtaXRlbS1wYWRkaW5nOiB2YXIoLS1kZWZhdWx0LWdyaWQtYmFzZWxpbmUpO1xufVxuLmxpc3QtaXRlbS0tb25lLWxpbmUubGlzdC1pdGVtLS1vbmUtbGluZS0tbGVnYWN5W2RhdGEtdi1iZTY4ZGU1Nl0ge1xuICAtLWxpc3QtaXRlbS1wYWRkaW5nOiAycHggY2FsYygodmFyKC0tbGlzdC1pdGVtLWhlaWdodCkgLSB2YXIoLS1saXN0LWl0ZW0tYm9yZGVyLXJhZGl1cykpIC8gMik7XG59XG4ubGlzdC1pdGVtLS1vbmUtbGluZSAubGlzdC1pdGVtLWNvbnRlbnRfX21haW5bZGF0YS12LWJlNjhkZTU2XSB7XG4gIGRpc3BsYXk6IGZsZXg7XG4gIGp1c3RpZnktY29udGVudDogc3RhcnQ7XG4gIGdhcDogMTJweDtcbiAgbWluLXdpZHRoOiAwO1xufVxuLmxpc3QtaXRlbS0tb25lLWxpbmUgLmxpc3QtaXRlbS1jb250ZW50X19kZXRhaWxzW2RhdGEtdi1iZTY4ZGU1Nl0ge1xuICBmbGV4LWRpcmVjdGlvbjogcm93O1xuICBhbGlnbi1pdGVtczogY2VudGVyO1xuICBqdXN0aWZ5LWNvbnRlbnQ6IGVuZDtcbn1cbi5saXN0LWl0ZW0tLW9uZS1saW5lIC5saXN0LWl0ZW0tY29udGVudF9fbmFtZVtkYXRhLXYtYmU2OGRlNTZdIHtcbiAgYWxpZ24tc2VsZjogY2VudGVyO1xuICBtYXgtd2lkdGg6IDMwMHB4O1xufVxuLmxpc3QtaXRlbV9fYW5jaG9yW2RhdGEtdi1iZTY4ZGU1Nl0ge1xuICBjb2xvcjogaW5oZXJpdDtcbiAgZGlzcGxheTogZmxleDtcbiAgZmxleDogMSAwIGF1dG87XG4gIGFsaWduLWl0ZW1zOiBjZW50ZXI7XG4gIGhlaWdodDogdmFyKC0tbGlzdC1pdGVtLWhlaWdodCk7XG4gIG1pbi13aWR0aDogMDtcbn1cbi5saXN0LWl0ZW1fX2FuY2hvcltkYXRhLXYtYmU2OGRlNTZdOmZvY3VzLXZpc2libGUge1xuICBvdXRsaW5lOiBub25lO1xufVxuLmxpc3QtaXRlbS1jb250ZW50W2RhdGEtdi1iZTY4ZGU1Nl0ge1xuICBkaXNwbGF5OiBmbGV4O1xuICBmbGV4OiAxIDA7XG4gIGp1c3RpZnktY29udGVudDogc3BhY2UtYmV0d2VlbjtcbiAgcGFkZGluZy1pbmxpbmUtc3RhcnQ6IGNhbGMoMiAqIHZhcigtLWRlZmF1bHQtZ3JpZC1iYXNlbGluZSkpO1xuICBtaW4td2lkdGg6IDA7XG59XG4ubGlzdC1pdGVtLWNvbnRlbnRfX21haW5bZGF0YS12LWJlNjhkZTU2XSB7XG4gIGZsZXg6IDEgMDtcbiAgd2lkdGg6IDA7XG4gIG1hcmdpbjogYXV0byAwO1xufVxuLmxpc3QtaXRlbS1jb250ZW50X19tYWluLS1vbmVsaW5lW2RhdGEtdi1iZTY4ZGU1Nl0ge1xuICBkaXNwbGF5OiBmbGV4O1xufVxuLmxpc3QtaXRlbS1jb250ZW50X19kZXRhaWxzW2RhdGEtdi1iZTY4ZGU1Nl0ge1xuICBkaXNwbGF5OiBmbGV4O1xuICBmbGV4LWRpcmVjdGlvbjogY29sdW1uO1xuICBqdXN0aWZ5LWNvbnRlbnQ6IGVuZDtcbiAgYWxpZ24taXRlbXM6IGVuZDtcbn1cbi5saXN0LWl0ZW0tY29udGVudF9fYWN0aW9uc1tkYXRhLXYtYmU2OGRlNTZdLCAubGlzdC1pdGVtLWNvbnRlbnRfX2V4dHJhLWFjdGlvbnNbZGF0YS12LWJlNjhkZTU2XSB7XG4gIGZsZXg6IDAgMCBhdXRvO1xuICBhbGlnbi1zZWxmOiBjZW50ZXI7XG4gIGp1c3RpZnktY29udGVudDogY2VudGVyO1xuICBtYXJnaW4taW5saW5lLXN0YXJ0OiB2YXIoLS1kZWZhdWx0LWdyaWQtYmFzZWxpbmUpO1xufVxuLmxpc3QtaXRlbS1jb250ZW50X19leHRyYS1hY3Rpb25zW2RhdGEtdi1iZTY4ZGU1Nl0ge1xuICBkaXNwbGF5OiBmbGV4O1xuICBhbGlnbi1pdGVtczogY2VudGVyO1xuICBnYXA6IHZhcigtLWRlZmF1bHQtZ3JpZC1iYXNlbGluZSk7XG59XG4ubGlzdC1pdGVtLWRldGFpbHNfX2RldGFpbHNbZGF0YS12LWJlNjhkZTU2XSB7XG4gIGNvbG9yOiB2YXIoLS1jb2xvci10ZXh0LW1heGNvbnRyYXN0KTtcbiAgbWFyZ2luOiAwIDlweCAhaW1wb3J0YW50O1xuICBmb250LXdlaWdodDogbm9ybWFsO1xufVxuLmxpc3QtaXRlbS1kZXRhaWxzX19leHRyYVtkYXRhLXYtYmU2OGRlNTZdIHtcbiAgbWFyZ2luOiAycHggNHB4IDAgNHB4O1xuICBkaXNwbGF5OiBmbGV4O1xuICBhbGlnbi1pdGVtczogY2VudGVyO1xufVxuLmxpc3QtaXRlbS1kZXRhaWxzX19pbmRpY2F0b3JbZGF0YS12LWJlNjhkZTU2XSB7XG4gIG1hcmdpbjogMCA1cHg7XG59XG4ubGlzdC1pdGVtX19leHRyYVtkYXRhLXYtYmU2OGRlNTZdIHtcbiAgbWFyZ2luLXRvcDogdmFyKC0tZGVmYXVsdC1ncmlkLWJhc2VsaW5lKTtcbn0iXSwic291cmNlUm9vdCI6IiJ9 */</style><style>/**
* SPDX-FileCopyrightText: 2019 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/**
* SPDX-FileCopyrightText: 2021 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/*
* Ensure proper alignment of the vue material icons
*/
.material-design-icon[data-v-7d9795d6] {
display: flex;
align-self: center;
justify-self: center;
align-items: center;
justify-content: center;
}
.counter-bubble__counter[data-v-7d9795d6] {
--counter-bubble-height: 22px;
font-size: var(--font-size-small, 13px);
overflow: hidden;
width: fit-content;
min-width: var(--counter-bubble-height);
text-align: center;
line-height: var(--counter-bubble-height);
padding: 0 calc(1.5 * var(--default-grid-baseline));
border-radius: var(--border-radius-pill);
background-color: var(--color-primary-element-light);
font-weight: bold;
color: var(--color-primary-element-light-text);
}
.counter-bubble__counter .active[data-v-7d9795d6] {
color: var(--color-main-background);
background-color: var(--color-primary-element-light);
}
.counter-bubble__counter--highlighted[data-v-7d9795d6] {
color: var(--color-primary-element-text);
background-color: var(--color-primary-element);
}
.counter-bubble__counter--highlighted.active[data-v-7d9795d6] {
color: var(--color-primary-element);
background-color: var(--color-main-background);
}
.counter-bubble__counter--outlined[data-v-7d9795d6] {
color: var(--color-primary-element);
background: transparent;
box-shadow: inset 0 0 0 2px;
}
.counter-bubble__counter--outlined.active[data-v-7d9795d6] {
color: var(--color-main-background);
box-shadow: inset 0 0 0 2px;
}
/*# sourceMappingURL=data:application/json;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIndlYnBhY2s6Ly8uL25vZGVfbW9kdWxlcy9AbmV4dGNsb3VkL3Z1ZS9kaXN0L2Fzc2V0cy9OY0NvdW50ZXJCdWJibGUtc3o4MUwyTXQuY3NzIl0sIm5hbWVzIjpbXSwibWFwcGluZ3MiOiJBQUFBOzs7RUFHRTtBQUNGOzs7RUFHRTtBQUNGOztDQUVDO0FBQ0Q7RUFDRSxhQUFhO0VBQ2Isa0JBQWtCO0VBQ2xCLG9CQUFvQjtFQUNwQixtQkFBbUI7RUFDbkIsdUJBQXVCO0FBQ3pCO0FBQ0E7RUFDRSw2QkFBNkI7RUFDN0IsdUNBQXVDO0VBQ3ZDLGdCQUFnQjtFQUNoQixrQkFBa0I7RUFDbEIsdUNBQXVDO0VBQ3ZDLGtCQUFrQjtFQUNsQix5Q0FBeUM7RUFDekMsbURBQW1EO0VBQ25ELHdDQUF3QztFQUN4QyxvREFBb0Q7RUFDcEQsaUJBQWlCO0VBQ2pCLDhDQUE4QztBQUNoRDtBQUNBO0VBQ0UsbUNBQW1DO0VBQ25DLG9EQUFvRDtBQUN0RDtBQUNBO0VBQ0Usd0NBQXdDO0VBQ3hDLDhDQUE4QztBQUNoRDtBQUNBO0VBQ0UsbUNBQW1DO0VBQ25DLDhDQUE4QztBQUNoRDtBQUNBO0VBQ0UsbUNBQW1DO0VBQ25DLHVCQUF1QjtFQUN2QiwyQkFBMkI7QUFDN0I7QUFDQTtFQUNFLG1DQUFtQztFQUNuQywyQkFBMkI7QUFDN0IiLCJzb3VyY2VzQ29udGVudCI6WyIvKipcbiAqIFNQRFgtRmlsZUNvcHlyaWdodFRleHQ6IDIwMTkgTmV4dGNsb3VkIEdtYkggYW5kIE5leHRjbG91ZCBjb250cmlidXRvcnNcbiAqIFNQRFgtTGljZW5zZS1JZGVudGlmaWVyOiBBR1BMLTMuMC1vci1sYXRlclxuICovXG4vKipcbiAqIFNQRFgtRmlsZUNvcHlyaWdodFRleHQ6IDIwMjEgTmV4dGNsb3VkIEdtYkggYW5kIE5leHRjbG91ZCBjb250cmlidXRvcnNcbiAqIFNQRFgtTGljZW5zZS1JZGVudGlmaWVyOiBBR1BMLTMuMC1vci1sYXRlclxuICovXG4vKlxuKiBFbnN1cmUgcHJvcGVyIGFsaWdubWVudCBvZiB0aGUgdnVlIG1hdGVyaWFsIGljb25zXG4qL1xuLm1hdGVyaWFsLWRlc2lnbi1pY29uW2RhdGEtdi03ZDk3OTVkNl0ge1xuICBkaXNwbGF5OiBmbGV4O1xuICBhbGlnbi1zZWxmOiBjZW50ZXI7XG4gIGp1c3RpZnktc2VsZjogY2VudGVyO1xuICBhbGlnbi1pdGVtczogY2VudGVyO1xuICBqdXN0aWZ5LWNvbnRlbnQ6IGNlbnRlcjtcbn1cbi5jb3VudGVyLWJ1YmJsZV9fY291bnRlcltkYXRhLXYtN2Q5Nzk1ZDZdIHtcbiAgLS1jb3VudGVyLWJ1YmJsZS1oZWlnaHQ6IDIycHg7XG4gIGZvbnQtc2l6ZTogdmFyKC0tZm9udC1zaXplLXNtYWxsLCAxM3B4KTtcbiAgb3ZlcmZsb3c6IGhpZGRlbjtcbiAgd2lkdGg6IGZpdC1jb250ZW50O1xuICBtaW4td2lkdGg6IHZhcigtLWNvdW50ZXItYnViYmxlLWhlaWdodCk7XG4gIHRleHQtYWxpZ246IGNlbnRlcjtcbiAgbGluZS1oZWlnaHQ6IHZhcigtLWNvdW50ZXItYnViYmxlLWhlaWdodCk7XG4gIHBhZGRpbmc6IDAgY2FsYygxLjUgKiB2YXIoLS1kZWZhdWx0LWdyaWQtYmFzZWxpbmUpKTtcbiAgYm9yZGVyLXJhZGl1czogdmFyKC0tYm9yZGVyLXJhZGl1cy1waWxsKTtcbiAgYmFja2dyb3VuZC1jb2xvcjogdmFyKC0tY29sb3ItcHJpbWFyeS1lbGVtZW50LWxpZ2h0KTtcbiAgZm9udC13ZWlnaHQ6IGJvbGQ7XG4gIGNvbG9yOiB2YXIoLS1jb2xvci1wcmltYXJ5LWVsZW1lbnQtbGlnaHQtdGV4dCk7XG59XG4uY291bnRlci1idWJibGVfX2NvdW50ZXIgLmFjdGl2ZVtkYXRhLXYtN2Q5Nzk1ZDZdIHtcbiAgY29sb3I6IHZhcigtLWNvbG9yLW1haW4tYmFja2dyb3VuZCk7XG4gIGJhY2tncm91bmQtY29sb3I6IHZhcigtLWNvbG9yLXByaW1hcnktZWxlbWVudC1saWdodCk7XG59XG4uY291bnRlci1idWJibGVfX2NvdW50ZXItLWhpZ2hsaWdodGVkW2RhdGEtdi03ZDk3OTVkNl0ge1xuICBjb2xvcjogdmFyKC0tY29sb3ItcHJpbWFyeS1lbGVtZW50LXRleHQpO1xuICBiYWNrZ3JvdW5kLWNvbG9yOiB2YXIoLS1jb2xvci1wcmltYXJ5LWVsZW1lbnQpO1xufVxuLmNvdW50ZXItYnViYmxlX19jb3VudGVyLS1oaWdobGlnaHRlZC5hY3RpdmVbZGF0YS12LTdkOTc5NWQ2XSB7XG4gIGNvbG9yOiB2YXIoLS1jb2xvci1wcmltYXJ5LWVsZW1lbnQpO1xuICBiYWNrZ3JvdW5kLWNvbG9yOiB2YXIoLS1jb2xvci1tYWluLWJhY2tncm91bmQpO1xufVxuLmNvdW50ZXItYnViYmxlX19jb3VudGVyLS1vdXRsaW5lZFtkYXRhLXYtN2Q5Nzk1ZDZdIHtcbiAgY29sb3I6IHZhcigtLWNvbG9yLXByaW1hcnktZWxlbWVudCk7XG4gIGJhY2tncm91bmQ6IHRyYW5zcGFyZW50O1xuICBib3gtc2hhZG93OiBpbnNldCAwIDAgMCAycHg7XG59XG4uY291bnRlci1idWJibGVfX2NvdW50ZXItLW91dGxpbmVkLmFjdGl2ZVtkYXRhLXYtN2Q5Nzk1ZDZdIHtcbiAgY29sb3I6IHZhcigtLWNvbG9yLW1haW4tYmFja2dyb3VuZCk7XG4gIGJveC1zaGFkb3c6IGluc2V0IDAgMCAwIDJweDtcbn0iXSwic291cmNlUm9vdCI6IiJ9 */</style><style>.account-menu-entry__icon[data-v-ef2c9556]{height:16px;width:16px;margin:calc((var(--default-clickable-area) - 16px)/2);filter:var(--background-invert-if-dark)}.account-menu-entry__icon--active[data-v-ef2c9556]{filter:var(--primary-invert-if-dark)}.account-menu-entry__loading[data-v-ef2c9556]{height:20px;width:20px;margin:calc((var(--default-clickable-area) - 20px)/2)}.account-menu-entry[data-v-ef2c9556] .list-item-content__main{width:fit-content}
/*# sourceMappingURL=data:application/json;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIndlYnBhY2s6Ly8uL2NvcmUvc3JjL2NvbXBvbmVudHMvQWNjb3VudE1lbnUvQWNjb3VudE1lbnVFbnRyeS52dWUiXSwibmFtZXMiOltdLCJtYXBwaW5ncyI6IkFBRUMsMkNBQ0MsV0FBQSxDQUNBLFVBQUEsQ0FDQSxxREFBQSxDQUNBLHVDQUFBLENBRUEsbURBQ0Msb0NBQUEsQ0FJRiw4Q0FDQyxXQUFBLENBQ0EsVUFBQSxDQUNBLHFEQUFBLENBR0QsOERBQ0MsaUJBQUEiLCJzb3VyY2VzQ29udGVudCI6WyJcbi5hY2NvdW50LW1lbnUtZW50cnkge1xuXHQmX19pY29uIHtcblx0XHRoZWlnaHQ6IDE2cHg7XG5cdFx0d2lkdGg6IDE2cHg7XG5cdFx0bWFyZ2luOiBjYWxjKCh2YXIoLS1kZWZhdWx0LWNsaWNrYWJsZS1hcmVhKSAtIDE2cHgpIC8gMik7IC8vIDE2cHggaWNvbiBzaXplXG5cdFx0ZmlsdGVyOiB2YXIoLS1iYWNrZ3JvdW5kLWludmVydC1pZi1kYXJrKTtcblxuXHRcdCYtLWFjdGl2ZSB7XG5cdFx0XHRmaWx0ZXI6IHZhcigtLXByaW1hcnktaW52ZXJ0LWlmLWRhcmspO1xuXHRcdH1cblx0fVxuXG5cdCZfX2xvYWRpbmcge1xuXHRcdGhlaWdodDogMjBweDtcblx0XHR3aWR0aDogMjBweDtcblx0XHRtYXJnaW46IGNhbGMoKHZhcigtLWRlZmF1bHQtY2xpY2thYmxlLWFyZWEpIC0gMjBweCkgLyAyKTsgLy8gMjBweCBpY29uIHNpemVcblx0fVxuXG5cdDpkZWVwKC5saXN0LWl0ZW0tY29udGVudF9fbWFpbikge1xuXHRcdHdpZHRoOiBmaXQtY29udGVudDtcblx0fVxufVxuIl0sInNvdXJjZVJvb3QiOiIifQ== */</style><style>[data-v-84f9e974] #header-menu-user-menu{padding:0 !important}.account-menu[data-v-84f9e974] *{mask:none !important}.account-menu__avatar[data-v-84f9e974]{--account-menu-outline: var(--border-width-input) solid color-mix(in srgb, var(--color-background-plain-text), transparent 75%);outline:var(--account-menu-outline);position:fixed}.account-menu__avatar[data-v-84f9e974]:hover{--account-menu-outline: none;border:var(--border-width-input-focused) solid var(--color-background-plain-text)}.account-menu__list[data-v-84f9e974]{display:inline-flex;flex-direction:column;padding-block:var(--default-grid-baseline) 0;padding-inline:0 var(--default-grid-baseline)}.account-menu__list[data-v-84f9e974]> li{box-sizing:border-box;flex:0 1}.account-menu[data-v-84f9e974] .header-menu__content{width:fit-content !important}.account-menu[data-v-84f9e974] button{opacity:1 !important}.account-menu[data-v-84f9e974] button:focus-visible .account-menu__avatar{--account-menu-outline: none;border:var(--border-width-input-focused) solid var(--color-background-plain-text)}
/*# sourceMappingURL=data:application/json;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIndlYnBhY2s6Ly8uL2NvcmUvc3JjL3ZpZXdzL0FjY291bnRNZW51LnZ1ZSJdLCJuYW1lcyI6W10sIm1hcHBpbmdzIjoiQUFDQSx5Q0FDQyxvQkFBQSxDQUlBLGlDQUVDLG9CQUFBLENBR0QsdUNBQ0MsK0hBQUEsQ0FDQSxtQ0FBQSxDQUNBLGNBQUEsQ0FFQSw2Q0FDQyw0QkFBQSxDQUVBLGlGQUFBLENBSUYscUNBQ0MsbUJBQUEsQ0FDQSxxQkFBQSxDQUNBLDRDQUFBLENBQ0EsNkNBQUEsQ0FFQSx5Q0FDQyxxQkFBQSxDQUVBLFFBQUEsQ0FLRixxREFDQyw0QkFBQSxDQUdELHNDQUdDLG9CQUFBLENBS0MsMEVBQ0MsNEJBQUEsQ0FDQSxpRkFBQSIsInNvdXJjZXNDb250ZW50IjpbIlxuOmRlZXAoI2hlYWRlci1tZW51LXVzZXItbWVudSkge1xuXHRwYWRkaW5nOiAwICFpbXBvcnRhbnQ7XG59XG5cbi5hY2NvdW50LW1lbnUge1xuXHQ6ZGVlcCgqKSB7XG5cdFx0Ly8gZG8gbm90IGFwcGx5IHRoZSBhbHBoYSBtYXNrIG9uIHRoZSBhdmF0YXIgZGl2XG5cdFx0bWFzazogbm9uZSAhaW1wb3J0YW50O1xuXHR9XG5cblx0Jl9fYXZhdGFyIHtcblx0XHQtLWFjY291bnQtbWVudS1vdXRsaW5lOiB2YXIoLS1ib3JkZXItd2lkdGgtaW5wdXQpIHNvbGlkIGNvbG9yLW1peChpbiBzcmdiLCB2YXIoLS1jb2xvci1iYWNrZ3JvdW5kLXBsYWluLXRleHQpLCB0cmFuc3BhcmVudCA3NSUpO1xuXHRcdG91dGxpbmU6IHZhcigtLWFjY291bnQtbWVudS1vdXRsaW5lKTtcblx0XHRwb3NpdGlvbjogZml4ZWQ7XG5cblx0XHQmOmhvdmVyIHtcblx0XHRcdC0tYWNjb3VudC1tZW51LW91dGxpbmU6IG5vbmU7XG5cdFx0XHQvLyBBZGQgaG92ZXIgc3R5bGVzIHNpbWlsYXIgdG8gdGhlIGZvY3VzLXZpc2libGUgc3R5bGVcblx0XHRcdGJvcmRlcjogdmFyKC0tYm9yZGVyLXdpZHRoLWlucHV0LWZvY3VzZWQpIHNvbGlkIHZhcigtLWNvbG9yLWJhY2tncm91bmQtcGxhaW4tdGV4dCk7XG5cdFx0fVxuXHR9XG5cblx0Jl9fbGlzdCB7XG5cdFx0ZGlzcGxheTogaW5saW5lLWZsZXg7XG5cdFx0ZmxleC1kaXJlY3Rpb246IGNvbHVtbjtcblx0XHRwYWRkaW5nLWJsb2NrOiB2YXIoLS1kZWZhdWx0LWdyaWQtYmFzZWxpbmUpIDA7XG5cdFx0cGFkZGluZy1pbmxpbmU6IDAgdmFyKC0tZGVmYXVsdC1ncmlkLWJhc2VsaW5lKTtcblxuXHRcdD4gOmRlZXAobGkpIHtcblx0XHRcdGJveC1zaXppbmc6IGJvcmRlci1ib3g7XG5cdFx0XHQvLyBiYXNpY2FsbHkgXCJmaXQtY29udGVudFwiXG5cdFx0XHRmbGV4OiAwIDE7XG5cdFx0fVxuXHR9XG5cblx0Ly8gRW5zdXJlIHdlIGRvIG5vdCB3YXN0ZSBzcGFjZSwgYXMgdGhlIGhlYWRlciBtZW51IHNldHMgYSBkZWZhdWx0IHdpZHRoIG9mIDM1MHB4XG5cdDpkZWVwKC5oZWFkZXItbWVudV9fY29udGVudCkge1xuXHRcdHdpZHRoOiBmaXQtY29udGVudCAhaW1wb3J0YW50O1xuXHR9XG5cblx0OmRlZXAoYnV0dG9uKSB7XG5cdFx0Ly8gTm9ybWFsbHkgaGVhZGVyIG1lbnVzIGFyZSBzbGlnaHRseSB0cmFuc2x1Y2VudCB3aGVuIG5vdCBhY3RpdmVcblx0XHQvLyB0aGlzIGlzIGdlbmVyYWxseSBvayBidXQgZm9yIHRoZSBhdmF0YXIgdGhpcyBpcyB3ZWlyZCBzbyBmaXggdGhlIG9wYWNpdHlcblx0XHRvcGFjaXR5OiAxICFpbXBvcnRhbnQ7XG5cblx0XHQvLyBUaGUgYXZhdGFyIGlzIGp1c3QgdGhlIFwiaWNvblwiIG9mIHRoZSBidXR0b25cblx0XHQvLyBTbyB3ZSBhZGQgdGhlIGZvY3VzLXZpc2libGUgbWFudWFsbHlcblx0XHQmOmZvY3VzLXZpc2libGUge1xuXHRcdFx0LmFjY291bnQtbWVudV9fYXZhdGFyIHtcblx0XHRcdFx0LS1hY2NvdW50LW1lbnUtb3V0bGluZTogbm9uZTtcblx0XHRcdFx0Ym9yZGVyOiB2YXIoLS1ib3JkZXItd2lkdGgtaW5wdXQtZm9jdXNlZCkgc29saWQgdmFyKC0tY29sb3ItYmFja2dyb3VuZC1wbGFpbi10ZXh0KTtcblx0XHRcdH1cblx0XHR9XG5cdH1cbn1cbiJdLCJzb3VyY2VSb290IjoiIn0= */</style><style>/*! jQuery UI - v1.13.3 - 2024-04-26
* https://jqueryui.com
* Includes: core.css, accordion.css, autocomplete.css, menu.css, button.css, controlgroup.css, checkboxradio.css, datepicker.css, dialog.css, draggable.css, resizable.css, progressbar.css, selectable.css, selectmenu.css, slider.css, sortable.css, spinner.css, tabs.css, tooltip.css, theme.css
* To view and modify this theme, visit https://jqueryui.com/themeroller/?bgShadowXPos=&bgOverlayXPos=&bgErrorXPos=&bgHighlightXPos=&bgContentXPos=&bgHeaderXPos=&bgActiveXPos=&bgHoverXPos=&bgDefaultXPos=&bgShadowYPos=&bgOverlayYPos=&bgErrorYPos=&bgHighlightYPos=&bgContentYPos=&bgHeaderYPos=&bgActiveYPos=&bgHoverYPos=&bgDefaultYPos=&bgShadowRepeat=&bgOverlayRepeat=&bgErrorRepeat=&bgHighlightRepeat=&bgContentRepeat=&bgHeaderRepeat=&bgActiveRepeat=&bgHoverRepeat=&bgDefaultRepeat=&iconsHover=url(%22images%2Fui-icons_555555_256x240.png%22)&iconsHighlight=url(%22images%2Fui-icons_777620_256x240.png%22)&iconsHeader=url(%22images%2Fui-icons_444444_256x240.png%22)&iconsError=url(%22images%2Fui-icons_cc0000_256x240.png%22)&iconsDefault=url(%22images%2Fui-icons_777777_256x240.png%22)&iconsContent=url(%22images%2Fui-icons_444444_256x240.png%22)&iconsActive=url(%22images%2Fui-icons_ffffff_256x240.png%22)&bgImgUrlShadow=&bgImgUrlOverlay=&bgImgUrlHover=&bgImgUrlHighlight=&bgImgUrlHeader=&bgImgUrlError=&bgImgUrlDefault=&bgImgUrlContent=&bgImgUrlActive=&opacityFilterShadow=%22alpha(opacity%3D30)%22&opacityFilterOverlay=%22alpha(opacity%3D30)%22&opacityShadowPerc=30&opacityOverlayPerc=30&iconColorHover=%23555555&iconColorHighlight=%23777620&iconColorHeader=%23444444&iconColorError=%23cc0000&iconColorDefault=%23777777&iconColorContent=%23444444&iconColorActive=%23ffffff&bgImgOpacityShadow=0&bgImgOpacityOverlay=0&bgImgOpacityError=95&bgImgOpacityHighlight=55&bgImgOpacityContent=75&bgImgOpacityHeader=75&bgImgOpacityActive=65&bgImgOpacityHover=75&bgImgOpacityDefault=75&bgTextureShadow=flat&bgTextureOverlay=flat&bgTextureError=flat&bgTextureHighlight=flat&bgTextureContent=flat&bgTextureHeader=flat&bgTextureActive=flat&bgTextureHover=flat&bgTextureDefault=flat&cornerRadius=3px&fwDefault=normal&ffDefault=Arial%2CHelvetica%2Csans-serif&fsDefault=1em&cornerRadiusShadow=8px&thicknessShadow=5px&offsetLeftShadow=0px&offsetTopShadow=0px&opacityShadow=.3&bgColorShadow=%23666666&opacityOverlay=.3&bgColorOverlay=%23aaaaaa&fcError=%235f3f3f&borderColorError=%23f1a899&bgColorError=%23fddfdf&fcHighlight=%23777620&borderColorHighlight=%23dad55e&bgColorHighlight=%23fffa90&fcContent=%23333333&borderColorContent=%23dddddd&bgColorContent=%23ffffff&fcHeader=%23333333&borderColorHeader=%23dddddd&bgColorHeader=%23e9e9e9&fcActive=%23ffffff&borderColorActive=%23003eff&bgColorActive=%23007fff&fcHover=%232b2b2b&borderColorHover=%23cccccc&bgColorHover=%23ededed&fcDefault=%23454545&borderColorDefault=%23c5c5c5&bgColorDefault=%23f6f6f6
* Copyright OpenJS Foundation and other contributors; Licensed MIT */

/* Layout helpers
----------------------------------*/
.ui-helper-hidden {
display: none;
}
.ui-helper-hidden-accessible {
border: 0;
clip: rect(0 0 0 0);
height: 1px;
margin: -1px;
overflow: hidden;
padding: 0;
position: absolute;
width: 1px;
}
.ui-helper-reset {
margin: 0;
padding: 0;
border: 0;
outline: 0;
line-height: 1.3;
text-decoration: none;
font-size: 100%;
list-style: none;
}
.ui-helper-clearfix:before,
.ui-helper-clearfix:after {
content: "";
display: table;
border-collapse: collapse;
}
.ui-helper-clearfix:after {
clear: both;
}
.ui-helper-zfix {
width: 100%;
height: 100%;
top: 0;
left: 0;
position: absolute;
opacity: 0;
-ms-filter: "alpha(opacity=0)"; /* support: IE8 */
}

.ui-front {
z-index: 100;
}


/* Interaction Cues
----------------------------------*/
.ui-state-disabled {
cursor: default !important;
pointer-events: none;
}


/* Icons
----------------------------------*/
.ui-icon {
display: inline-block;
vertical-align: middle;
margin-top: -.25em;
position: relative;
text-indent: -99999px;
overflow: hidden;
background-repeat: no-repeat;
}

.ui-widget-icon-block {
left: 50%;
margin-left: -8px;
display: block;
}

/* Misc visuals
----------------------------------*/

/* Overlays */
.ui-widget-overlay {
position: fixed;
top: 0;
left: 0;
width: 100%;
height: 100%;
}
.ui-accordion .ui-accordion-header {
display: block;
cursor: pointer;
position: relative;
margin: 2px 0 0 0;
padding: .5em .5em .5em .7em;
font-size: 100%;
}
.ui-accordion .ui-accordion-content {
padding: 1em 2.2em;
border-top: 0;
overflow: auto;
}
.ui-autocomplete {
position: absolute;
top: 0;
left: 0;
cursor: default;
}
.ui-menu {
list-style: none;
padding: 0;
margin: 0;
display: block;
outline: 0;
}
.ui-menu .ui-menu {
position: absolute;
}
.ui-menu .ui-menu-item {
margin: 0;
cursor: pointer;
/* support: IE10, see #8844 */
list-style-image: url(data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7);
}
.ui-menu .ui-menu-item-wrapper {
position: relative;
padding: 3px 1em 3px .4em;
}
.ui-menu .ui-menu-divider {
margin: 5px 0;
height: 0;
font-size: 0;
line-height: 0;
border-width: 1px 0 0 0;
}
.ui-menu .ui-state-focus,
.ui-menu .ui-state-active {
margin: -1px;
}

/* icon support */
.ui-menu-icons {
position: relative;
}
.ui-menu-icons .ui-menu-item-wrapper {
padding-left: 2em;
}

/* left-aligned */
.ui-menu .ui-icon {
position: absolute;
top: 0;
bottom: 0;
left: .2em;
margin: auto 0;
}

/* right-aligned */
.ui-menu .ui-menu-icon {
left: auto;
right: 0;
}
.ui-button {
padding: .4em 1em;
display: inline-block;
position: relative;
line-height: normal;
margin-right: .1em;
cursor: pointer;
vertical-align: middle;
text-align: center;
-webkit-user-select: none;
-moz-user-select: none;
-ms-user-select: none;
user-select: none;

/* Support: IE <= 11 */
overflow: visible;
}

.ui-button,
.ui-button:link,
.ui-button:visited,
.ui-button:hover,
.ui-button:active {
text-decoration: none;
}

/* to make room for the icon, a width needs to be set here */
.ui-button-icon-only {
width: 2em;
box-sizing: border-box;
text-indent: -9999px;
white-space: nowrap;
}

/* no icon support for input elements */
input.ui-button.ui-button-icon-only {
text-indent: 0;
}

/* button icon element(s) */
.ui-button-icon-only .ui-icon {
position: absolute;
top: 50%;
left: 50%;
margin-top: -8px;
margin-left: -8px;
}

.ui-button.ui-icon-notext .ui-icon {
padding: 0;
width: 2.1em;
height: 2.1em;
text-indent: -9999px;
white-space: nowrap;

}

input.ui-button.ui-icon-notext .ui-icon {
width: auto;
height: auto;
text-indent: 0;
white-space: normal;
padding: .4em 1em;
}

/* workarounds */
/* Support: Firefox 5 - 40 */
input.ui-button::-moz-focus-inner,
button.ui-button::-moz-focus-inner {
border: 0;
padding: 0;
}
.ui-controlgroup {
vertical-align: middle;
display: inline-block;
}
.ui-controlgroup > .ui-controlgroup-item {
float: left;
margin-left: 0;
margin-right: 0;
}
.ui-controlgroup > .ui-controlgroup-item:focus,
.ui-controlgroup > .ui-controlgroup-item.ui-visual-focus {
z-index: 9999;
}
.ui-controlgroup-vertical > .ui-controlgroup-item {
display: block;
float: none;
width: 100%;
margin-top: 0;
margin-bottom: 0;
text-align: left;
}
.ui-controlgroup-vertical .ui-controlgroup-item {
box-sizing: border-box;
}
.ui-controlgroup .ui-controlgroup-label {
padding: .4em 1em;
}
.ui-controlgroup .ui-controlgroup-label span {
font-size: 80%;
}
.ui-controlgroup-horizontal .ui-controlgroup-label + .ui-controlgroup-item {
border-left: none;
}
.ui-controlgroup-vertical .ui-controlgroup-label + .ui-controlgroup-item {
border-top: none;
}
.ui-controlgroup-horizontal .ui-controlgroup-label.ui-widget-content {
border-right: none;
}
.ui-controlgroup-vertical .ui-controlgroup-label.ui-widget-content {
border-bottom: none;
}

/* Spinner specific style fixes */
.ui-controlgroup-vertical .ui-spinner-input {

/* Support: IE8 only, Android < 4.4 only */
width: 75%;
width: calc( 100% - 2.4em );
}
.ui-controlgroup-vertical .ui-spinner .ui-spinner-up {
border-top-style: solid;
}

.ui-checkboxradio-label .ui-icon-background {
box-shadow: inset 1px 1px 1px #ccc;
border-radius: .12em;
border: none;
}
.ui-checkboxradio-radio-label .ui-icon-background {
width: 16px;
height: 16px;
border-radius: 1em;
overflow: visible;
border: none;
}
.ui-checkboxradio-radio-label.ui-checkboxradio-checked .ui-icon,
.ui-checkboxradio-radio-label.ui-checkboxradio-checked:hover .ui-icon {
background-image: none;
width: 8px;
height: 8px;
border-width: 4px;
border-style: solid;
}
.ui-checkboxradio-disabled {
pointer-events: none;
}
.ui-datepicker {
width: 17em;
padding: .2em .2em 0;
display: none;
}
.ui-datepicker .ui-datepicker-header {
position: relative;
padding: .2em 0;
}
.ui-datepicker .ui-datepicker-prev,
.ui-datepicker .ui-datepicker-next {
position: absolute;
top: 2px;
width: 1.8em;
height: 1.8em;
}
.ui-datepicker .ui-datepicker-prev-hover,
.ui-datepicker .ui-datepicker-next-hover {
top: 1px;
}
.ui-datepicker .ui-datepicker-prev {
left: 2px;
}
.ui-datepicker .ui-datepicker-next {
right: 2px;
}
.ui-datepicker .ui-datepicker-prev-hover {
left: 1px;
}
.ui-datepicker .ui-datepicker-next-hover {
right: 1px;
}
.ui-datepicker .ui-datepicker-prev span,
.ui-datepicker .ui-datepicker-next span {
display: block;
position: absolute;
left: 50%;
margin-left: -8px;
top: 50%;
margin-top: -8px;
}
.ui-datepicker .ui-datepicker-title {
margin: 0 2.3em;
line-height: 1.8em;
text-align: center;
}
.ui-datepicker .ui-datepicker-title select {
font-size: 1em;
margin: 1px 0;
}
.ui-datepicker select.ui-datepicker-month,
.ui-datepicker select.ui-datepicker-year {
width: 45%;
}
.ui-datepicker table {
width: 100%;
font-size: .9em;
border-collapse: collapse;
margin: 0 0 .4em;
}
.ui-datepicker th {
padding: .7em .3em;
text-align: center;
font-weight: bold;
border: 0;
}
.ui-datepicker td {
border: 0;
padding: 1px;
}
.ui-datepicker td span,
.ui-datepicker td a {
display: block;
padding: .2em;
text-align: right;
text-decoration: none;
}
.ui-datepicker .ui-datepicker-buttonpane {
background-image: none;
margin: .7em 0 0 0;
padding: 0 .2em;
border-left: 0;
border-right: 0;
border-bottom: 0;
}
.ui-datepicker .ui-datepicker-buttonpane button {
float: right;
margin: .5em .2em .4em;
cursor: pointer;
padding: .2em .6em .3em .6em;
width: auto;
overflow: visible;
}
.ui-datepicker .ui-datepicker-buttonpane button.ui-datepicker-current {
float: left;
}

/* with multiple calendars */
.ui-datepicker.ui-datepicker-multi {
width: auto;
}
.ui-datepicker-multi .ui-datepicker-group {
float: left;
}
.ui-datepicker-multi .ui-datepicker-group table {
width: 95%;
margin: 0 auto .4em;
}
.ui-datepicker-multi-2 .ui-datepicker-group {
width: 50%;
}
.ui-datepicker-multi-3 .ui-datepicker-group {
width: 33.3%;
}
.ui-datepicker-multi-4 .ui-datepicker-group {
width: 25%;
}
.ui-datepicker-multi .ui-datepicker-group-last .ui-datepicker-header,
.ui-datepicker-multi .ui-datepicker-group-middle .ui-datepicker-header {
border-left-width: 0;
}
.ui-datepicker-multi .ui-datepicker-buttonpane {
clear: left;
}
.ui-datepicker-row-break {
clear: both;
width: 100%;
font-size: 0;
}

/* RTL support */
.ui-datepicker-rtl {
direction: rtl;
}
.ui-datepicker-rtl .ui-datepicker-prev {
right: 2px;
left: auto;
}
.ui-datepicker-rtl .ui-datepicker-next {
left: 2px;
right: auto;
}
.ui-datepicker-rtl .ui-datepicker-prev:hover {
right: 1px;
left: auto;
}
.ui-datepicker-rtl .ui-datepicker-next:hover {
left: 1px;
right: auto;
}
.ui-datepicker-rtl .ui-datepicker-buttonpane {
clear: right;
}
.ui-datepicker-rtl .ui-datepicker-buttonpane button {
float: left;
}
.ui-datepicker-rtl .ui-datepicker-buttonpane button.ui-datepicker-current,
.ui-datepicker-rtl .ui-datepicker-group {
float: right;
}
.ui-datepicker-rtl .ui-datepicker-group-last .ui-datepicker-header,
.ui-datepicker-rtl .ui-datepicker-group-middle .ui-datepicker-header {
border-right-width: 0;
border-left-width: 1px;
}

/* Icons */
.ui-datepicker .ui-icon {
display: block;
text-indent: -99999px;
overflow: hidden;
background-repeat: no-repeat;
left: .5em;
top: .3em;
}
.ui-dialog {
position: absolute;
top: 0;
left: 0;
padding: .2em;
outline: 0;
}
.ui-dialog .ui-dialog-titlebar {
padding: .4em 1em;
position: relative;
}
.ui-dialog .ui-dialog-title {
float: left;
margin: .1em 0;
white-space: nowrap;
width: 90%;
overflow: hidden;
text-overflow: ellipsis;
}
.ui-dialog .ui-dialog-titlebar-close {
position: absolute;
right: .3em;
top: 50%;
width: 20px;
margin: -10px 0 0 0;
padding: 1px;
height: 20px;
}
.ui-dialog .ui-dialog-content {
position: relative;
border: 0;
padding: .5em 1em;
background: none;
overflow: auto;
}
.ui-dialog .ui-dialog-buttonpane {
text-align: left;
border-width: 1px 0 0 0;
background-image: none;
margin-top: .5em;
padding: .3em 1em .5em .4em;
}
.ui-dialog .ui-dialog-buttonpane .ui-dialog-buttonset {
float: right;
}
.ui-dialog .ui-dialog-buttonpane button {
margin: .5em .4em .5em 0;
cursor: pointer;
}
.ui-dialog .ui-resizable-n {
height: 2px;
top: 0;
}
.ui-dialog .ui-resizable-e {
width: 2px;
right: 0;
}
.ui-dialog .ui-resizable-s {
height: 2px;
bottom: 0;
}
.ui-dialog .ui-resizable-w {
width: 2px;
left: 0;
}
.ui-dialog .ui-resizable-se,
.ui-dialog .ui-resizable-sw,
.ui-dialog .ui-resizable-ne,
.ui-dialog .ui-resizable-nw {
width: 7px;
height: 7px;
}
.ui-dialog .ui-resizable-se {
right: 0;
bottom: 0;
}
.ui-dialog .ui-resizable-sw {
left: 0;
bottom: 0;
}
.ui-dialog .ui-resizable-ne {
right: 0;
top: 0;
}
.ui-dialog .ui-resizable-nw {
left: 0;
top: 0;
}
.ui-draggable .ui-dialog-titlebar {
cursor: move;
}
.ui-draggable-handle {
-ms-touch-action: none;
touch-action: none;
}
.ui-resizable {
position: relative;
}
.ui-resizable-handle {
position: absolute;
font-size: 0.1px;
display: block;
-ms-touch-action: none;
touch-action: none;
}
.ui-resizable-disabled .ui-resizable-handle,
.ui-resizable-autohide .ui-resizable-handle {
display: none;
}
.ui-resizable-n {
cursor: n-resize;
height: 7px;
width: 100%;
top: -5px;
left: 0;
}
.ui-resizable-s {
cursor: s-resize;
height: 7px;
width: 100%;
bottom: -5px;
left: 0;
}
.ui-resizable-e {
cursor: e-resize;
width: 7px;
right: -5px;
top: 0;
height: 100%;
}
.ui-resizable-w {
cursor: w-resize;
width: 7px;
left: -5px;
top: 0;
height: 100%;
}
.ui-resizable-se {
cursor: se-resize;
width: 12px;
height: 12px;
right: 1px;
bottom: 1px;
}
.ui-resizable-sw {
cursor: sw-resize;
width: 9px;
height: 9px;
left: -5px;
bottom: -5px;
}
.ui-resizable-nw {
cursor: nw-resize;
width: 9px;
height: 9px;
left: -5px;
top: -5px;
}
.ui-resizable-ne {
cursor: ne-resize;
width: 9px;
height: 9px;
right: -5px;
top: -5px;
}
.ui-progressbar {
height: 2em;
text-align: left;
overflow: hidden;
}
.ui-progressbar .ui-progressbar-value {
margin: -1px;
height: 100%;
}
.ui-progressbar .ui-progressbar-overlay {
background: url(data:image/gif;base64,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);
height: 100%;
-ms-filter: "alpha(opacity=25)"; /* support: IE8 */
opacity: 0.25;
}
.ui-progressbar-indeterminate .ui-progressbar-value {
background-image: none;
}
.ui-selectable {
-ms-touch-action: none;
touch-action: none;
}
.ui-selectable-helper {
position: absolute;
z-index: 100;
border: 1px dotted black;
}
.ui-selectmenu-menu {
padding: 0;
margin: 0;
position: absolute;
top: 0;
left: 0;
display: none;
}
.ui-selectmenu-menu .ui-menu {
overflow: auto;
overflow-x: hidden;
padding-bottom: 1px;
}
.ui-selectmenu-menu .ui-menu .ui-selectmenu-optgroup {
font-size: 1em;
font-weight: bold;
line-height: 1.5;
padding: 2px 0.4em;
margin: 0.5em 0 0 0;
height: auto;
border: 0;
}
.ui-selectmenu-open {
display: block;
}
.ui-selectmenu-text {
display: block;
margin-right: 20px;
overflow: hidden;
text-overflow: ellipsis;
}
.ui-selectmenu-button.ui-button {
text-align: left;
white-space: nowrap;
width: 14em;
}
.ui-selectmenu-icon.ui-icon {
float: right;
margin-top: 0;
}
.ui-slider {
position: relative;
text-align: left;
}
.ui-slider .ui-slider-handle {
position: absolute;
z-index: 2;
width: 1.2em;
height: 1.2em;
cursor: pointer;
-ms-touch-action: none;
touch-action: none;
}
.ui-slider .ui-slider-range {
position: absolute;
z-index: 1;
font-size: .7em;
display: block;
border: 0;
background-position: 0 0;
}

/* support: IE8 - See #6727 */
.ui-slider.ui-state-disabled .ui-slider-handle,
.ui-slider.ui-state-disabled .ui-slider-range {
filter: inherit;
}

.ui-slider-horizontal {
height: .8em;
}
.ui-slider-horizontal .ui-slider-handle {
top: -.3em;
margin-left: -.6em;
}
.ui-slider-horizontal .ui-slider-range {
top: 0;
height: 100%;
}
.ui-slider-horizontal .ui-slider-range-min {
left: 0;
}
.ui-slider-horizontal .ui-slider-range-max {
right: 0;
}

.ui-slider-vertical {
width: .8em;
height: 100px;
}
.ui-slider-vertical .ui-slider-handle {
left: -.3em;
margin-left: 0;
margin-bottom: -.6em;
}
.ui-slider-vertical .ui-slider-range {
left: 0;
width: 100%;
}
.ui-slider-vertical .ui-slider-range-min {
bottom: 0;
}
.ui-slider-vertical .ui-slider-range-max {
top: 0;
}
.ui-sortable-handle {
-ms-touch-action: none;
touch-action: none;
}
.ui-spinner {
position: relative;
display: inline-block;
overflow: hidden;
padding: 0;
vertical-align: middle;
}
.ui-spinner-input {
border: none;
background: none;
color: inherit;
padding: .222em 0;
margin: .2em 0;
vertical-align: middle;
margin-left: .4em;
margin-right: 2em;
}
.ui-spinner-button {
width: 1.6em;
height: 50%;
font-size: .5em;
padding: 0;
margin: 0;
text-align: center;
position: absolute;
cursor: default;
display: block;
overflow: hidden;
right: 0;
}
/* more specificity required here to override default borders */
.ui-spinner a.ui-spinner-button {
border-top-style: none;
border-bottom-style: none;
border-right-style: none;
}
.ui-spinner-up {
top: 0;
}
.ui-spinner-down {
bottom: 0;
}
.ui-tabs {
position: relative;/* position: relative prevents IE scroll bug (element with position: relative inside container with overflow: auto appear as "fixed") */
padding: .2em;
}
.ui-tabs .ui-tabs-nav {
margin: 0;
padding: .2em .2em 0;
}
.ui-tabs .ui-tabs-nav li {
list-style: none;
float: left;
position: relative;
top: 0;
margin: 1px .2em 0 0;
border-bottom-width: 0;
padding: 0;
white-space: nowrap;
}
.ui-tabs .ui-tabs-nav .ui-tabs-anchor {
float: left;
padding: .5em 1em;
text-decoration: none;
}
.ui-tabs .ui-tabs-nav li.ui-tabs-active {
margin-bottom: -1px;
padding-bottom: 1px;
}
.ui-tabs .ui-tabs-nav li.ui-tabs-active .ui-tabs-anchor,
.ui-tabs .ui-tabs-nav li.ui-state-disabled .ui-tabs-anchor,
.ui-tabs .ui-tabs-nav li.ui-tabs-loading .ui-tabs-anchor {
cursor: text;
}
.ui-tabs-collapsible .ui-tabs-nav li.ui-tabs-active .ui-tabs-anchor {
cursor: pointer;
}
.ui-tabs .ui-tabs-panel {
display: block;
border-width: 0;
padding: 1em 1.4em;
background: none;
}
.ui-tooltip {
padding: 8px;
position: absolute;
z-index: 9999;
max-width: 300px;
}
body .ui-tooltip {
border-width: 2px;
}

/* Component containers
----------------------------------*/
.ui-widget {
font-family: Arial,Helvetica,sans-serif;
font-size: 1em;
}
.ui-widget .ui-widget {
font-size: 1em;
}
.ui-widget input,
.ui-widget select,
.ui-widget textarea,
.ui-widget button {
font-family: Arial,Helvetica,sans-serif;
font-size: 1em;
}
.ui-widget.ui-widget-content {
border: 1px solid #c5c5c5;
}
.ui-widget-content {
border: 1px solid #dddddd;
background: #ffffff;
color: #333333;
}
.ui-widget-content a {
color: #333333;
}
.ui-widget-header {
border: 1px solid #dddddd;
background: #e9e9e9;
color: #333333;
font-weight: bold;
}
.ui-widget-header a {
color: #333333;
}

/* Interaction states
----------------------------------*/
.ui-state-default,
.ui-widget-content .ui-state-default,
.ui-widget-header .ui-state-default,
.ui-button,

/* We use html here because we need a greater specificity to make sure disabled
works properly when clicked or hovered */
html .ui-button.ui-state-disabled:hover,
html .ui-button.ui-state-disabled:active {
border: 1px solid #c5c5c5;
background: #f6f6f6;
font-weight: normal;
color: #454545;
}
.ui-state-default a,
.ui-state-default a:link,
.ui-state-default a:visited,
a.ui-button,
a:link.ui-button,
a:visited.ui-button,
.ui-button {
color: #454545;
text-decoration: none;
}
.ui-state-hover,
.ui-widget-content .ui-state-hover,
.ui-widget-header .ui-state-hover,
.ui-state-focus,
.ui-widget-content .ui-state-focus,
.ui-widget-header .ui-state-focus,
.ui-button:hover,
.ui-button:focus {
border: 1px solid #cccccc;
background: #ededed;
font-weight: normal;
color: #2b2b2b;
}
.ui-state-hover a,
.ui-state-hover a:hover,
.ui-state-hover a:link,
.ui-state-hover a:visited,
.ui-state-focus a,
.ui-state-focus a:hover,
.ui-state-focus a:link,
.ui-state-focus a:visited,
a.ui-button:hover,
a.ui-button:focus {
color: #2b2b2b;
text-decoration: none;
}

.ui-visual-focus {
box-shadow: 0 0 3px 1px rgb(94, 158, 214);
}
.ui-state-active,
.ui-widget-content .ui-state-active,
.ui-widget-header .ui-state-active,
a.ui-button:active,
.ui-button:active,
.ui-button.ui-state-active:hover {
border: 1px solid #003eff;
background: #007fff;
font-weight: normal;
color: #ffffff;
}
.ui-icon-background,
.ui-state-active .ui-icon-background {
border: #003eff;
background-color: #ffffff;
}
.ui-state-active a,
.ui-state-active a:link,
.ui-state-active a:visited {
color: #ffffff;
text-decoration: none;
}

/* Interaction Cues
----------------------------------*/
.ui-state-highlight,
.ui-widget-content .ui-state-highlight,
.ui-widget-header .ui-state-highlight {
border: 1px solid #dad55e;
background: #fffa90;
color: #777620;
}
.ui-state-checked {
border: 1px solid #dad55e;
background: #fffa90;
}
.ui-state-highlight a,
.ui-widget-content .ui-state-highlight a,
.ui-widget-header .ui-state-highlight a {
color: #777620;
}
.ui-state-error,
.ui-widget-content .ui-state-error,
.ui-widget-header .ui-state-error {
border: 1px solid #f1a899;
background: #fddfdf;
color: #5f3f3f;
}
.ui-state-error a,
.ui-widget-content .ui-state-error a,
.ui-widget-header .ui-state-error a {
color: #5f3f3f;
}
.ui-state-error-text,
.ui-widget-content .ui-state-error-text,
.ui-widget-header .ui-state-error-text {
color: #5f3f3f;
}
.ui-priority-primary,
.ui-widget-content .ui-priority-primary,
.ui-widget-header .ui-priority-primary {
font-weight: bold;
}
.ui-priority-secondary,
.ui-widget-content .ui-priority-secondary,
.ui-widget-header .ui-priority-secondary {
opacity: .7;
-ms-filter: "alpha(opacity=70)"; /* support: IE8 */
font-weight: normal;
}
.ui-state-disabled,
.ui-widget-content .ui-state-disabled,
.ui-widget-header .ui-state-disabled {
opacity: .35;
-ms-filter: "alpha(opacity=35)"; /* support: IE8 */
background-image: none;
}
.ui-state-disabled .ui-icon {
-ms-filter: "alpha(opacity=35)"; /* support: IE8 - See #6059 */
}

/* Icons
----------------------------------*/

/* states and images */
.ui-icon {
width: 16px;
height: 16px;
}
.ui-icon,
.ui-widget-content .ui-icon {
background-image: url(data:image/png;base64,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);
}
.ui-widget-header .ui-icon {
background-image: url(data:image/png;base64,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);
}
.ui-state-hover .ui-icon,
.ui-state-focus .ui-icon,
.ui-button:hover .ui-icon,
.ui-button:focus .ui-icon {
background-image: url(data:image/png;base64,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);
}
.ui-state-active .ui-icon,
.ui-button:active .ui-icon {
background-image: url(data:image/png;base64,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);
}
.ui-state-highlight .ui-icon,
.ui-button .ui-state-highlight.ui-icon {
background-image: url(data:image/png;base64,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);
}
.ui-state-error .ui-icon,
.ui-state-error-text .ui-icon {
background-image: url(data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAQAAAADwCAMAAADYSUr5AAAAIGNIUk0AAHomAACAhAAA+gAAAIDoAAB1MAAA6mAAADqYAAAXcJy6UTwAAAERUExURcwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAAMwAABa3WqsAAABadFJOUwBYR3wiMpjhvct3ZpyyiaqlWk5650BlhVOLRpGUY2FNoGhtm3O/fcC8463l6eSBjl3f3eC51tvSxNXU12LacP4Nzplp+DgqFhzFedGnyJPQ2K/wzZCIsLvHq+OLyoQAAAABYktHRACIBR1IAAAAB3RJTUUH6AQaECIVKq4jzwAAD2tJREFUeNrtXQtj27YRBslIqumYkhu5S5s4br0mczYvyV5d13Vt1KZr4zqpu6Trev//hwzgC4c7PMRSpmgbn2zJR4AA7uMBvANAWYiIiIgRIIFk203Ysv4wcgZ6Ny8Bv/4JZkBlHpYQYoGgYBJA22Okq9QEHwFgFYCnAnJ++eegJkEtkBOQ0PYY6fQKMgLo6bwCljkZkAHWfrsKnnTOoCC5/aXbMifeTBsFs2DeRHqBuYV4rzC3AE8DhrcAOymsiT4C2NnATMRTOjHB4ceANfi41LsA7ULD3wW2jpvuCEVERERERESMGJfuCW7ZD0pYtAbUeU/oGTS7EeAnrALffACbEJKlD0qJpQGMAJaBZjfDxYRVQAnwRJeq9CGDIdZ+e4s9yZYZlcRzughMAUJJwGDTAdyChc1mjWhtjfmAxCzN16O2bQFWJJ4W958P4D1kq2NAGNf9LhARERERERERsT30c/yDrmmw/N6BR88CgC+nQofcvdvHtwOwBgVKA/8Rrh5JBp7FPB1cafYKvA2wpPrrt5XgI4ils8KYBrw6IIngSGwYZeWRE8CVuEb9PFyGEAF8Agj8GoRP92QxFaxzkzkrMzst0MufNYfXhLwdSNgshDBuOd1vouEauqgX7OOWPUTgTw+USC4HBC9IoAIQ1jrdqdu+C1zy+eHbZERERERERMRNRf9tqT3djMSyG91dpM0PDS5VBarv1oC1KvDH82xt1dIAlC7w4tQaXp3K7A5OwLq8zxvJinTXb4lvqQK+ssF6URE/Ai9P8tZaNrsnXgICe8OF1cx8DHj5SyzTPYHpByOcbcLh5gBbOycWxMJhSzTOHtkQazTAnmplmJROz7fYgPt0RgBrAW+emU67WJgAewOcl3CtZBYwuwmwrq3zFXrnBWBdgHSRYBew9/LEmYMx7N0cwPNYDEyYBQi2Qh8ggAyCJJUNS6EZHFq/5Rr5k+2tcBC4TvAesACeedzzAdt+PiYiIiIiImLUuNy7OHdUyKOyljM261iEi4Nu2TvqD/wIjv6sZ2DW1lovJxrTzOAU2cqOf+GrO4DtFjd9x2pt0vN0eMDVt2QAprAwok8vIWAvsy8B7ue7yyTP9wPY5jPM9WrWXl9w0JwLrtM3TkATbroISCzhMG+6J57i6bbVaSCp4M8MG6QgsbSQhbuATRS8fdhSGp0Q8e5ZsRJAu8TGwzs9qKnJBBadmc/3W9KJYOv2mBDGT4CQEOH9Yc7osOiUPDESiF5Dm4BC8w/++aNriOuuX0RERETE9UZ6xW9kFrcDfMtV1Bv+NfqPaSnAusxiel9pcDUQUlKoVxRiVIshbOuyQPGKUjWFFAVDZnyXQmUBOr+wLoEzAsfSbYBHL3R7vdTfiM4MAqAiwYhnqYj1TWBcBFiW3zlBKZEpAfhTWGI3dCxpu9hYusAaFsDymzs2KoIcFkD3KzR0j0Z/piMbA0gO6wxNqq2EjgGWDTKjMX/dJkPCH44hH+VP7QqB5S+FAb8rswMDnI5uF4neA31IRkhAX3TRPyIiIiLiZiFTfkK2fv5bE4lbQ7VuKhs3m/pyvBPw3GCncpVcKmY0OfPzcUvkALm4RQpAZ+xKcVc4ZJoobtcgJzQqwV5RTJGzV/5tEFK6RXO++7kRF7WGC0PftsVUZitbu3V60+pJDpMJ5BOjAYIFE3SvrVWoDsxtNbZBWlEUaQVCyMwgADEAykQnusYdgwBZ9L5E60pDYwGu9e6qOF3gBCbvvnsHMAHL5dL/BIbABIgAAbsGgaBURwckIQkmpGqgSfiBgssCYAroQ1VcjwGAGmi0+KA8/UAT8O57u78xCLh79y7bHu+WyQFKgNL/fUyAaVIg9TdtDD5I1QtVeFfBaQH7SnWY7ut5gKy0/5YAVT6aYquK0wXKLnDvHu4CSyEvgXxvT8jK168kQOl/+/77bgISckAeSZL9BIUwcHh46B4DYF8yIPXHBJQ/LQHlIIgIeKDOfvCgOXBUDYJHRB10AieAPaIhCAEf4vmJ+eK2fC9cBNAK4aMSqMLj42PQJsosINufTuWb7gKl7CbguEJ9IMnhvTy/Azl+Rgh1IXngt+UL6zuhBEwIAWBYwFzr7yGgLe7jEsTkJi0B1AKy/RLNJWIyqDF2CkafzPP2LpA39edOC+AEhLoATq/GwKLN3BKQmfW1xVV+ALwjHCAWELoNVu2Zm3Mwmb51A1c4MOgtcPX8ACWgZKAQm0OWLUp08PUYh6brEs4OvaaVdjeqf0RERETEyPHwoT89Be+8NoBt6yNBpsPdR+Vt6lEj1sF2G2PPa3nenlu5Jrtry0L8jrSn8N7XZLR1QA7J2zbWP8s0AzPlRZ7kUxTsyCbPd1pHzkpFpo8/ql3xhgF5sgJZaTI9m1y5gmvL1fVoNSiUM5e29/ZUcTvH1/QxwGOiv3KUDrX+yjdvo1+6O5w5ZgJ+L197uEGZvM4Zym+sDdLYQvxBnIo/4vg2l0JuyMKUDyYHSFbtXyxcDYTa2a/lxuCQxcnGLlLtOlYzFm10xQmoZgcQAU8ePH12/wGaNsqkfWe4PV4C/gR/lq+/YAWV609kHHzI2HiSU9+3lWtnPrXX97AR0Tgwg72F5KASdpoZmx0XAfUogCxgD/4KD3WDpP5oyi5sAX8Tn4i/6ymlY2IBx8QCjokFLIzYQ/aAapBq41tS36eV9GnbwDKYx7EDqDFA6xcm4MmDDz+SL7v+taeOCUihnHVq5H/AZ/L1T7RjwujjpXyHyCi97L8SHzkIaKK71GgQsR+BYY7yMJmKQyNeJARkhGGif7sjwiQAyZ9/cnd2919f1PJ+U9zuevLCvHqCdYFaxuLjx1pWtt/Od1oJEARqj1Aq3JOSQCa5H9UN1ncBtcVIuLqE6u6kOL8siP48gE+x/uLpl3L4m3/5tCVA9v/Ucz5TdM4GUXOSlU3yEz+ATnsT2fYNMD55QfWnt0FRberSyeWKwO2iPR9YCQZycQVRdAjwDR8oIiIiImILmOKJaeXKwTHL81z/eclbC1XoAd67H/RpQQor+b7Ct+YTQK7m+/DVV19/DV+g5uwp/UvIP+7chydP4P6dJp3st2imG5r5hlamB9rgjfpNOcym0xcGA/4vFwthIcvKUbQJkoEV9cYPtef1jcK/tSu6msoCFiy4adON2JQ9ZF0HrzqPdB0zGezoxcEqQQdXyjFewQvLbtlfSYBytdAZSvfy1zQATcC33z1//t23uj1TAcUCr+xQAowtI1BORqEND6mopipS7Wtnaj4GEfBMrdXhCleKdRcBNLzk6pL0skshi1qVstY/NfNDaeu77ekvZdIMuaswIRsyzPPLdVCUAVTgKeM5gS1gPsf71fOzMxVeagKk/gJNgVHGabBgF4mJt+1vbADpX13BZgz4DHYl4GWboSiM8+HAT8CR/PNI/TTJysCmcIgsgESvz57tPzuDk7bAF6p1s80RQC3g+1JuZuVq/bWC+arEoXm6JgzSDw4ODgwC6itbfRxKfC5/yIaHlXMMODtTHQAPgi+m09kGB0EyBnxfjwE1A0r/wghH76j2HurTV3twghhQBR2hYa+ZvGn0+/jj+ocYiHMMmGZnZ2dwhhmgt8FN3wUeq4lZ3R4auq3mcz1hJUdA+ZNqBsD4aP7cbQ7Q22BpESUcYwBMFTABtmvYhwCCtLz2jxs/wLJH0BxhpbW8SNVI+bxJPX+SmF/rIspRo5YmmZrSy5oNG939gO3j6NWrIyQu9hRX6fOWMdpgtnMyIiIiohemeHf06x/UEPPD6203akBcAFy0wo/NqPvjtps1GO4pde/VwuvqjqPetQ0sYYlP+I/FmRGb23m2LPlf9i9oXVyoAOqiFt5oAt60OYjbYPMjCk0JW3qgB6gMS3VPX3rLv0TcqxS+hyqnrgdrT0oPFNooAhs3lfx28tZcnWXVDUmAHAFUCH1hVG62YY4Xxir99fJiYepv27q7SBdYv7fy7a2RYblFAormehduAgrS5QFOU5yG9bcRkBomU240nxjhtEFABsvlcjhPVyvsJoCfg/SXuhuDYm8LGHYQLA2gemim1OGVJuAVylT4C8DpvceAYaM1Oug91eJTnImcRBgw+Ol9FxBiwCFwqRWuWnDeiOdYRzoGYKnY/O7zrQbrP6lpWXj50zbbMKbZioiIiIiIiEtGAT7xsgEz4sis9YREH+zsUP3BI14+AUAoMAgo01KcoZil6s3IoELmRp5XmdzhbUF854IlQ7lCNiABJgUmAVVa2+by8kj1aAaDAJzOCaDBIp8MMDfjDkIA3gxMCSinP+pGlh8z3OY6AyZgZtEprLEhbvL/B6xFwIAWsBYBA1vAsGMAxdbHgIHvAny+Y8t3gRFgu35ARERERMTNhv85suuO9L8Cfv4c7d2UXsrJDfqeXPUcKfxcoOcZ8uKl5QGKxjeh33/QVR4dVvA/SYBAu5MVKzPGAH2yVO/X7yaPDSmcCvFzIU7x09arQxnRms/XakUmBxP5027fhgNzP7uSwZQn6jUZqXub1fvmT/QVyhegdtvvOQgovxot2W++Xw8SSBJ1oJH31Ut//55Kl0eS/ZESUFqAxCm+4mpcWBm7kxEBX1RoTbyjPDrMynvgAu15kcHoFA6nDgKu3SCYA5yenOJhv5qO0CEpbPg/XI4N+YW8PhdX8qn5iIiIiIjeoM8HhGS6iaqr3LW+vnII9PmAkEy30XWVu9bXVw5ef2jxeh2ZbqTsKnetr68cBH0+4I0uoJHPlW94XsvVVtoy/VUrA5WFM/2NTn/jrF+AN13t6CTpgrZf4OcdfABdAbRyU4ioV4PPz/HqcCg/T2f59RK5LR2vntk/wWiP+OWXX4TZHiHO1lxfA/RMr0NWvfecNBg3iOUXTCF/fkJAsD2i+XXIZ5X+myNggb6DzkKA7bOLQsH6LRbis4AzUem/NgHhLqC+fauLiYe6CIQI9HYpQfJTWTJw1uYPgj4fYBnUmkFQD2J0kAIquwdV6yBJ66eDrJne8OOSVR9o5SCGvo31vY12lcMY2pHp60h1lcMY2pXt60p3lSMiIiIiIiI8qB2HS5NHD/L/A8PyNSQA/ASUL6yg8BMg6D89HDeqryQEj0wIgubNJZN/fzd2RAu48WPATb8LRERERERERGwaydXxBIK7ICHrvtE1If8faMxIRKCtaxBAr/dV0n8TFkD1vVL6mxZQbm8vXw4C2rU3U1+DQ3X2tR0Dsgam/viKV/pfHRvoawFV/qurf18LuPL6970LOPS/tmNAAFr/q2MDQQvoAqV38xsRMXL8H46Lpn0W3YdPAAAAJXRFWHRkYXRlOmNyZWF0ZQAyMDI0LTA0LTI2VDE2OjMzOjQ2KzAwOjAwll3ZWgAAACV0RVh0ZGF0ZTptb2RpZnkAMjAyNC0wNC0yNlQxNjozMzo0NiswMDowMOcAYeYAAAAodEVYdGRhdGU6dGltZXN0YW1wADIwMjQtMDQtMjZUMTY6MzQ6MjErMDA6MDBRAWxJAAAAGXRFWHRTb2Z0d2FyZQBBZG9iZSBJbWFnZVJlYWR5ccllPAAAAABJRU5ErkJggg==);
}
.ui-button .ui-icon {
background-image: url(data:image/png;base64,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);
}

/* positioning */
/* Three classes needed to override `.ui-button:hover .ui-icon` */
.ui-icon-blank.ui-icon-blank.ui-icon-blank {
background-image: none;
}
.ui-icon-caret-1-n { background-position: 0 0; }
.ui-icon-caret-1-ne { background-position: -16px 0; }
.ui-icon-caret-1-e { background-position: -32px 0; }
.ui-icon-caret-1-se { background-position: -48px 0; }
.ui-icon-caret-1-s { background-position: -65px 0; }
.ui-icon-caret-1-sw { background-position: -80px 0; }
.ui-icon-caret-1-w { background-position: -96px 0; }
.ui-icon-caret-1-nw { background-position: -112px 0; }
.ui-icon-caret-2-n-s { background-position: -128px 0; }
.ui-icon-caret-2-e-w { background-position: -144px 0; }
.ui-icon-triangle-1-n { background-position: 0 -16px; }
.ui-icon-triangle-1-ne { background-position: -16px -16px; }
.ui-icon-triangle-1-e { background-position: -32px -16px; }
.ui-icon-triangle-1-se { background-position: -48px -16px; }
.ui-icon-triangle-1-s { background-position: -65px -16px; }
.ui-icon-triangle-1-sw { background-position: -80px -16px; }
.ui-icon-triangle-1-w { background-position: -96px -16px; }
.ui-icon-triangle-1-nw { background-position: -112px -16px; }
.ui-icon-triangle-2-n-s { background-position: -128px -16px; }
.ui-icon-triangle-2-e-w { background-position: -144px -16px; }
.ui-icon-arrow-1-n { background-position: 0 -32px; }
.ui-icon-arrow-1-ne { background-position: -16px -32px; }
.ui-icon-arrow-1-e { background-position: -32px -32px; }
.ui-icon-arrow-1-se { background-position: -48px -32px; }
.ui-icon-arrow-1-s { background-position: -65px -32px; }
.ui-icon-arrow-1-sw { background-position: -80px -32px; }
.ui-icon-arrow-1-w { background-position: -96px -32px; }
.ui-icon-arrow-1-nw { background-position: -112px -32px; }
.ui-icon-arrow-2-n-s { background-position: -128px -32px; }
.ui-icon-arrow-2-ne-sw { background-position: -144px -32px; }
.ui-icon-arrow-2-e-w { background-position: -160px -32px; }
.ui-icon-arrow-2-se-nw { background-position: -176px -32px; }
.ui-icon-arrowstop-1-n { background-position: -192px -32px; }
.ui-icon-arrowstop-1-e { background-position: -208px -32px; }
.ui-icon-arrowstop-1-s { background-position: -224px -32px; }
.ui-icon-arrowstop-1-w { background-position: -240px -32px; }
.ui-icon-arrowthick-1-n { background-position: 1px -48px; }
.ui-icon-arrowthick-1-ne { background-position: -16px -48px; }
.ui-icon-arrowthick-1-e { background-position: -32px -48px; }
.ui-icon-arrowthick-1-se { background-position: -48px -48px; }
.ui-icon-arrowthick-1-s { background-position: -64px -48px; }
.ui-icon-arrowthick-1-sw { background-position: -80px -48px; }
.ui-icon-arrowthick-1-w { background-position: -96px -48px; }
.ui-icon-arrowthick-1-nw { background-position: -112px -48px; }
.ui-icon-arrowthick-2-n-s { background-position: -128px -48px; }
.ui-icon-arrowthick-2-ne-sw { background-position: -144px -48px; }
.ui-icon-arrowthick-2-e-w { background-position: -160px -48px; }
.ui-icon-arrowthick-2-se-nw { background-position: -176px -48px; }
.ui-icon-arrowthickstop-1-n { background-position: -192px -48px; }
.ui-icon-arrowthickstop-1-e { background-position: -208px -48px; }
.ui-icon-arrowthickstop-1-s { background-position: -224px -48px; }
.ui-icon-arrowthickstop-1-w { background-position: -240px -48px; }
.ui-icon-arrowreturnthick-1-w { background-position: 0 -64px; }
.ui-icon-arrowreturnthick-1-n { background-position: -16px -64px; }
.ui-icon-arrowreturnthick-1-e { background-position: -32px -64px; }
.ui-icon-arrowreturnthick-1-s { background-position: -48px -64px; }
.ui-icon-arrowreturn-1-w { background-position: -64px -64px; }
.ui-icon-arrowreturn-1-n { background-position: -80px -64px; }
.ui-icon-arrowreturn-1-e { background-position: -96px -64px; }
.ui-icon-arrowreturn-1-s { background-position: -112px -64px; }
.ui-icon-arrowrefresh-1-w { background-position: -128px -64px; }
.ui-icon-arrowrefresh-1-n { background-position: -144px -64px; }
.ui-icon-arrowrefresh-1-e { background-position: -160px -64px; }
.ui-icon-arrowrefresh-1-s { background-position: -176px -64px; }
.ui-icon-arrow-4 { background-position: 0 -80px; }
.ui-icon-arrow-4-diag { background-position: -16px -80px; }
.ui-icon-extlink { background-position: -32px -80px; }
.ui-icon-newwin { background-position: -48px -80px; }
.ui-icon-refresh { background-position: -64px -80px; }
.ui-icon-shuffle { background-position: -80px -80px; }
.ui-icon-transfer-e-w { background-position: -96px -80px; }
.ui-icon-transferthick-e-w { background-position: -112px -80px; }
.ui-icon-folder-collapsed { background-position: 0 -96px; }
.ui-icon-folder-open { background-position: -16px -96px; }
.ui-icon-document { background-position: -32px -96px; }
.ui-icon-document-b { background-position: -48px -96px; }
.ui-icon-note { background-position: -64px -96px; }
.ui-icon-mail-closed { background-position: -80px -96px; }
.ui-icon-mail-open { background-position: -96px -96px; }
.ui-icon-suitcase { background-position: -112px -96px; }
.ui-icon-comment { background-position: -128px -96px; }
.ui-icon-person { background-position: -144px -96px; }
.ui-icon-print { background-position: -160px -96px; }
.ui-icon-trash { background-position: -176px -96px; }
.ui-icon-locked { background-position: -192px -96px; }
.ui-icon-unlocked { background-position: -208px -96px; }
.ui-icon-bookmark { background-position: -224px -96px; }
.ui-icon-tag { background-position: -240px -96px; }
.ui-icon-home { background-position: 0 -112px; }
.ui-icon-flag { background-position: -16px -112px; }
.ui-icon-calendar { background-position: -32px -112px; }
.ui-icon-cart { background-position: -48px -112px; }
.ui-icon-pencil { background-position: -64px -112px; }
.ui-icon-clock { background-position: -80px -112px; }
.ui-icon-disk { background-position: -96px -112px; }
.ui-icon-calculator { background-position: -112px -112px; }
.ui-icon-zoomin { background-position: -128px -112px; }
.ui-icon-zoomout { background-position: -144px -112px; }
.ui-icon-search { background-position: -160px -112px; }
.ui-icon-wrench { background-position: -176px -112px; }
.ui-icon-gear { background-position: -192px -112px; }
.ui-icon-heart { background-position: -208px -112px; }
.ui-icon-star { background-position: -224px -112px; }
.ui-icon-link { background-position: -240px -112px; }
.ui-icon-cancel { background-position: 0 -128px; }
.ui-icon-plus { background-position: -16px -128px; }
.ui-icon-plusthick { background-position: -32px -128px; }
.ui-icon-minus { background-position: -48px -128px; }
.ui-icon-minusthick { background-position: -64px -128px; }
.ui-icon-close { background-position: -80px -128px; }
.ui-icon-closethick { background-position: -96px -128px; }
.ui-icon-key { background-position: -112px -128px; }
.ui-icon-lightbulb { background-position: -128px -128px; }
.ui-icon-scissors { background-position: -144px -128px; }
.ui-icon-clipboard { background-position: -160px -128px; }
.ui-icon-copy { background-position: -176px -128px; }
.ui-icon-contact { background-position: -192px -128px; }
.ui-icon-image { background-position: -208px -128px; }
.ui-icon-video { background-position: -224px -128px; }
.ui-icon-script { background-position: -240px -128px; }
.ui-icon-alert { background-position: 0 -144px; }
.ui-icon-info { background-position: -16px -144px; }
.ui-icon-notice { background-position: -32px -144px; }
.ui-icon-help { background-position: -48px -144px; }
.ui-icon-check { background-position: -64px -144px; }
.ui-icon-bullet { background-position: -80px -144px; }
.ui-icon-radio-on { background-position: -96px -144px; }
.ui-icon-radio-off { background-position: -112px -144px; }
.ui-icon-pin-w { background-position: -128px -144px; }
.ui-icon-pin-s { background-position: -144px -144px; }
.ui-icon-play { background-position: 0 -160px; }
.ui-icon-pause { background-position: -16px -160px; }
.ui-icon-seek-next { background-position: -32px -160px; }
.ui-icon-seek-prev { background-position: -48px -160px; }
.ui-icon-seek-end { background-position: -64px -160px; }
.ui-icon-seek-start { background-position: -80px -160px; }
/* ui-icon-seek-first is deprecated, use ui-icon-seek-start instead */
.ui-icon-seek-first { background-position: -80px -160px; }
.ui-icon-stop { background-position: -96px -160px; }
.ui-icon-eject { background-position: -112px -160px; }
.ui-icon-volume-off { background-position: -128px -160px; }
.ui-icon-volume-on { background-position: -144px -160px; }
.ui-icon-power { background-position: 0 -176px; }
.ui-icon-signal-diag { background-position: -16px -176px; }
.ui-icon-signal { background-position: -32px -176px; }
.ui-icon-battery-0 { background-position: -48px -176px; }
.ui-icon-battery-1 { background-position: -64px -176px; }
.ui-icon-battery-2 { background-position: -80px -176px; }
.ui-icon-battery-3 { background-position: -96px -176px; }
.ui-icon-circle-plus { background-position: 0 -192px; }
.ui-icon-circle-minus { background-position: -16px -192px; }
.ui-icon-circle-close { background-position: -32px -192px; }
.ui-icon-circle-triangle-e { background-position: -48px -192px; }
.ui-icon-circle-triangle-s { background-position: -64px -192px; }
.ui-icon-circle-triangle-w { background-position: -80px -192px; }
.ui-icon-circle-triangle-n { background-position: -96px -192px; }
.ui-icon-circle-arrow-e { background-position: -112px -192px; }
.ui-icon-circle-arrow-s { background-position: -128px -192px; }
.ui-icon-circle-arrow-w { background-position: -144px -192px; }
.ui-icon-circle-arrow-n { background-position: -160px -192px; }
.ui-icon-circle-zoomin { background-position: -176px -192px; }
.ui-icon-circle-zoomout { background-position: -192px -192px; }
.ui-icon-circle-check { background-position: -208px -192px; }
.ui-icon-circlesmall-plus { background-position: 0 -208px; }
.ui-icon-circlesmall-minus { background-position: -16px -208px; }
.ui-icon-circlesmall-close { background-position: -32px -208px; }
.ui-icon-squaresmall-plus { background-position: -48px -208px; }
.ui-icon-squaresmall-minus { background-position: -64px -208px; }
.ui-icon-squaresmall-close { background-position: -80px -208px; }
.ui-icon-grip-dotted-vertical { background-position: 0 -224px; }
.ui-icon-grip-dotted-horizontal { background-position: -16px -224px; }
.ui-icon-grip-solid-vertical { background-position: -32px -224px; }
.ui-icon-grip-solid-horizontal { background-position: -48px -224px; }
.ui-icon-gripsmall-diagonal-se { background-position: -64px -224px; }
.ui-icon-grip-diagonal-se { background-position: -80px -224px; }


/* Misc visuals
----------------------------------*/

/* Corner radius */
.ui-corner-all,
.ui-corner-top,
.ui-corner-left,
.ui-corner-tl {
border-top-left-radius: 3px;
}
.ui-corner-all,
.ui-corner-top,
.ui-corner-right,
.ui-corner-tr {
border-top-right-radius: 3px;
}
.ui-corner-all,
.ui-corner-bottom,
.ui-corner-left,
.ui-corner-bl {
border-bottom-left-radius: 3px;
}
.ui-corner-all,
.ui-corner-bottom,
.ui-corner-right,
.ui-corner-br {
border-bottom-right-radius: 3px;
}

/* Overlays */
.ui-widget-overlay {
background: #aaaaaa;
opacity: .003;
-ms-filter: "alpha(opacity=.3)"; /* support: IE8 */
}
.ui-widget-shadow {
-webkit-box-shadow: 0px 0px 5px #666666;
box-shadow: 0px 0px 5px #666666;
}

/*# sourceMappingURL=data:application/json;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIndlYnBhY2s6Ly8uL25vZGVfbW9kdWxlcy9qcXVlcnktdWktZGlzdC9qcXVlcnktdWkuY3NzIl0sIm5hbWVzIjpbXSwibWFwcGluZ3MiOiJBQUFBOzs7O29FQUlvRTs7QUFFcEU7bUNBQ21DO0FBQ25DO0NBQ0MsYUFBYTtBQUNkO0FBQ0E7Q0FDQyxTQUFTO0NBQ1QsbUJBQW1CO0NBQ25CLFdBQVc7Q0FDWCxZQUFZO0NBQ1osZ0JBQWdCO0NBQ2hCLFVBQVU7Q0FDVixrQkFBa0I7Q0FDbEIsVUFBVTtBQUNYO0FBQ0E7Q0FDQyxTQUFTO0NBQ1QsVUFBVTtDQUNWLFNBQVM7Q0FDVCxVQUFVO0NBQ1YsZ0JBQWdCO0NBQ2hCLHFCQUFxQjtDQUNyQixlQUFlO0NBQ2YsZ0JBQWdCO0FBQ2pCO0FBQ0E7O0NBRUMsV0FBVztDQUNYLGNBQWM7Q0FDZCx5QkFBeUI7QUFDMUI7QUFDQTtDQUNDLFdBQVc7QUFDWjtBQUNBO0NBQ0MsV0FBVztDQUNYLFlBQVk7Q0FDWixNQUFNO0NBQ04sT0FBTztDQUNQLGtCQUFrQjtDQUNsQixVQUFVO0NBQ1YsOEJBQThCLEVBQUUsaUJBQWlCO0FBQ2xEOztBQUVBO0NBQ0MsWUFBWTtBQUNiOzs7QUFHQTttQ0FDbUM7QUFDbkM7Q0FDQywwQkFBMEI7Q0FDMUIsb0JBQW9CO0FBQ3JCOzs7QUFHQTttQ0FDbUM7QUFDbkM7Q0FDQyxxQkFBcUI7Q0FDckIsc0JBQXNCO0NBQ3RCLGtCQUFrQjtDQUNsQixrQkFBa0I7Q0FDbEIscUJBQXFCO0NBQ3JCLGdCQUFnQjtDQUNoQiw0QkFBNEI7QUFDN0I7O0FBRUE7Q0FDQyxTQUFTO0NBQ1QsaUJBQWlCO0NBQ2pCLGNBQWM7QUFDZjs7QUFFQTttQ0FDbUM7O0FBRW5DLGFBQWE7QUFDYjtDQUNDLGVBQWU7Q0FDZixNQUFNO0NBQ04sT0FBTztDQUNQLFdBQVc7Q0FDWCxZQUFZO0FBQ2I7QUFDQTtDQUNDLGNBQWM7Q0FDZCxlQUFlO0NBQ2Ysa0JBQWtCO0NBQ2xCLGlCQUFpQjtDQUNqQiw0QkFBNEI7Q0FDNUIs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LGlDQUFpQyxFQUFFO0FBQ2hFLDZCQUE2QixpQ0FBaUMsRUFBRTtBQUNoRSw2QkFBNkIsaUNBQWlDLEVBQUU7QUFDaEUsMEJBQTBCLGtDQUFrQyxFQUFFO0FBQzlELDBCQUEwQixrQ0FBa0MsRUFBRTtBQUM5RCwwQkFBMEIsa0NBQWtDLEVBQUU7QUFDOUQsMEJBQTBCLGtDQUFrQyxFQUFFO0FBQzlELHlCQUF5QixrQ0FBa0MsRUFBRTtBQUM3RCwwQkFBMEIsa0NBQWtDLEVBQUU7QUFDOUQsd0JBQXdCLGtDQUFrQyxFQUFFO0FBQzVELDRCQUE0Qiw2QkFBNkIsRUFBRTtBQUMzRCw2QkFBNkIsaUNBQWlDLEVBQUU7QUFDaEUsNkJBQTZCLGlDQUFpQyxFQUFFO0FBQ2hFLDRCQUE0QixpQ0FBaUMsRUFBRTtBQUMvRCw2QkFBNkIsaUNBQWlDLEVBQUU7QUFDaEUsNkJBQTZCLGlDQUFpQyxFQUFFO0FBQ2hFLGdDQUFnQyw2QkFBNkIsRUFBRTtBQUMvRCxrQ0FBa0MsaUNBQWlDLEVBQUU7QUFDckUsK0JBQStCLGlDQUFpQyxFQUFFO0FBQ2xFLGlDQUFpQyxpQ0FBaUMsRUFBRTtBQUNwRSxpQ0FBaUMsaUNBQWlDLEVBQUU7QUFDcEUsNEJBQTRCLGlDQUFpQyxFQUFFOzs7QUFHL0Q7bUNBQ21DOztBQUVuQyxrQkFBa0I7QUFDbEI7Ozs7Q0FJQywyQkFBMkI7QUFDNUI7QUFDQTs7OztDQUlDLDRCQUE0QjtBQUM3QjtBQUNBOzs7O0NBSUMsOEJBQThCO0FBQy9CO0FBQ0E7Ozs7Q0FJQywrQkFBK0I7QUFDaEM7O0FBRUEsYUFBYTtBQUNiO0NBQ0MsbUJBQW1CO0NBQ25CLGFBQWE7Q0FDYiwrQkFBK0IsRUFBRSxpQkFBaUI7QUFDbkQ7QUFDQTtDQUNDLHVDQUF1QztDQUN2QywrQkFBK0I7QUFDaEMiLCJzb3VyY2VzQ29udGVudCI6WyIvKiEgalF1ZXJ5IFVJIC0gdjEuMTMuMyAtIDIwMjQtMDQtMjZcbiogaHR0cHM6Ly9qcXVlcnl1aS5jb21cbiogSW5jbHVkZXM6IGNvcmUuY3NzLCBhY2NvcmRpb24uY3NzLCBhdXRvY29tcGxldGUuY3NzLCBtZW51LmNzcywgYnV0dG9uLmNzcywgY29udHJvbGdyb3VwLmNzcywgY2hlY2tib3hyYWRpby5jc3MsIGRhdGVwaWNrZXIuY3NzLCBkaWFsb2cuY3NzLCBkcmFnZ2FibGUuY3NzLCByZXNpemFibGUuY3NzLCBwcm9ncmVzc2Jhci5jc3MsIHNlbGVjdGFibGUuY3NzLCBzZWxlY3RtZW51LmNzcywgc2xpZGVyLmNzcywgc29ydGFibGUuY3NzLCBzcGlubmVyLmNzcywgdGFicy5jc3MsIHRvb2x0aXAuY3NzLCB0aGVtZS5jc3NcbiogVG8gdmlldyBhbmQgbW9kaWZ5IHRoaXMgdGhlbWUsIHZpc2l0IGh0dHBzOi8vanF1ZXJ5dWkuY29tL3RoZW1lcm9sbGVyLz9iZ1NoYWRvd1hQb3M9JmJnT3ZlcmxheVhQb3M9JmJnRXJyb3JYUG9zPSZiZ0hpZ2hsaWdodFhQb3M9JmJnQ29udGVudFhQb3M9JmJnSGVhZGVyWFBvcz0mYmdBY3RpdmVYUG9zPSZiZ0hvdmVyWFBvcz0mYmdEZWZhdWx0WFBvcz0mYmdTaGFkb3dZUG9zPSZiZ092ZXJsYXlZUG9zPSZiZ0Vycm9yWVBvcz0mYmdIaWdobGlnaHRZUG9zPSZiZ0NvbnRlbnRZUG9zPSZiZ0hlYWRlcllQb3M9JmJnQWN0aXZlWVBvcz0mYmdIb3ZlcllQb3M9JmJnRGVmYXVsdFlQb3M9JmJnU2hhZG93UmVwZWF0PSZiZ092ZXJsYXlSZXBlYXQ9JmJnRXJyb3JSZXBlYXQ9JmJnSGlnaGxpZ2h0UmVwZWF0PSZiZ0NvbnRlbnRSZXBlYXQ9JmJnSGVhZGVyUmVwZWF0PSZiZ0FjdGl2ZVJlcGVhdD0mYmdIb3ZlclJlcGVhdD0mYmdEZWZhdWx0UmVwZWF0PSZpY29uc0hvdmVyPXVybCglMjJpbWFnZXMlMkZ1aS1pY29uc181NTU1NTVfMjU2eDI0MC5wbmclMjIpJmljb25zSGlnaGxpZ2h0PXVybCglMjJpbWFnZXMlMkZ1aS1pY29uc183Nzc2MjBfMjU2eDI0MC5wbmclMjIpJmljb25zSGVhZGVyPXVybCglMjJpbWFnZXMlMkZ1aS1pY29uc180NDQ0NDRfMjU2eDI0MC5wbmclMjIpJmljb25zRXJyb3I9dXJsKCUyMmltYWdlcyUyRnVpLWljb25zX2NjMDAwMF8yNTZ4MjQwLnBuZyUyMikmaWNvbnNEZWZhdWx0PXVybCglMjJpbWFnZXMlMkZ1aS1pY29uc183Nzc3NzdfMjU2eDI0MC5wbmclMjIpJmljb25zQ29udGVudD11cmwoJTIyaW1hZ2VzJTJGdWktaWNvbnNfNDQ0NDQ0XzI1NngyNDAucG5nJTIyKSZpY29uc0FjdGl2ZT11cmwoJTIyaW1hZ2VzJTJGdWktaWNvbnNfZmZmZmZmXzI1NngyNDAucG5nJTIyKSZiZ0ltZ1VybFNoYWRvdz0mYmdJbWdVcmxPdmVybGF5PSZiZ0ltZ1VybEhvdmVyPSZiZ0ltZ1VybEhpZ2hsaWdodD0mYmdJbWdVcmxIZWFkZXI9JmJnSW1nVXJsRXJyb3I9JmJnSW1nVXJsRGVmYXVsdD0mYmdJbWdVcmxDb250ZW50PSZiZ0ltZ1VybEFjdGl2ZT0mb3BhY2l0eUZpbHRlclNoYWRvdz0lMjJhbHBoYShvcGFjaXR5JTNEMzApJTIyJm9wYWNpdHlGaWx0ZXJPdmVybGF5PSUyMmFscGhhKG9wYWNpdHklM0QzMCklMjImb3BhY2l0eVNoYWRvd1BlcmM9MzAmb3BhY2l0eU92ZXJsYXlQZXJjPTMwJmljb25Db2xvckhvdmVyPSUyMzU1NTU1NSZpY29uQ29sb3JIaWdobGlnaHQ9JTIzNzc3NjIwJmljb25Db2xvckhlYWRlcj0lMjM0NDQ0NDQmaWNvbkNvbG9yRXJyb3I9JTIzY2MwMDAwJmljb25Db2xvckRlZmF1bHQ9JTIzNzc3Nzc3Jmljb25Db2xvckNvbnRlbnQ9JTIzNDQ0NDQ0Jmljb25Db2xvckFjdGl2ZT0lMjNmZmZmZmYmYmdJbWdPcGFjaXR5U2hhZG93PTAmYmdJbWdPcGFjaXR5T3ZlcmxheT0wJmJnSW1nT3BhY2l0eUVycm9yPTk1JmJnSW1nT3BhY2l0eUhpZ2hsaWdodD01NSZiZ0ltZ09wYWNpdHlDb250ZW50PTc1JmJnSW1nT3BhY2l0eUhlYWRlcj03NSZiZ0ltZ09wYWNpdHlBY3RpdmU9NjUmYmdJbWdPcGFjaXR5SG92ZXI9NzUmYmdJbWdPcGFjaXR5RGVmYXVsdD03NSZiZ1RleHR1cmVTaGFkb3c9ZmxhdCZiZ1RleHR1cmVPdmVybGF5PWZsYXQmYmdUZXh0dXJlRXJyb3I9ZmxhdCZiZ1RleHR1cmVIaWdobGlnaHQ9ZmxhdCZiZ1RleHR1cmVDb250ZW50PWZsYXQmYmdUZXh0dXJlSGVhZGVyPWZsYXQmYmdUZXh0dXJlQWN0aXZlPWZsYXQmYmdUZXh0dXJlSG92ZXI9ZmxhdCZiZ1RleHR1cmVEZWZhdWx0PWZsYXQmY29ybmVyUmFkaXVzPTNweCZmd0RlZmF1bHQ9bm9ybWFsJmZmRGVmYXVsdD1BcmlhbCUyQ0hlbHZldGljYSUyQ3NhbnMtc2VyaWYmZnNEZWZhdWx0PTFlbSZjb3JuZXJSYWRpdXNTaGFkb3c9OHB4JnRoaWNrbmVzc1NoYWRvdz01cHgmb2Zmc2V0TGVmdFNoYWRvdz0wcHgmb2Zmc2V0VG9wU2hhZG93PTBweCZvcGFjaXR5U2hhZG93PS4zJmJnQ29sb3JTaGFkb3c9JTIzNjY2NjY2Jm9wYWNpdHlPdmVybGF5PS4zJmJnQ29sb3JPdmVybGF5PSUyM2FhYWFhYSZmY0Vycm9yPSUyMzVmM2YzZiZib3JkZXJDb2xvckVycm9yPSUyM2YxYTg5OSZiZ0NvbG9yRXJyb3I9JTIzZmRkZmRmJmZjSGlnaGxpZ2h0PSUyMzc3NzYyMCZib3JkZXJDb2xvckhpZ2hsaWdodD0lMjNkYWQ1NWUmYmdDb2xvckhpZ2hsaWdodD0lMjNmZmZhOTAmZmNDb250ZW50PSUyMzMzMzMzMyZib3JkZXJDb2xvckNvbnRlbnQ9JTIzZGRkZGRkJmJnQ29sb3JDb250ZW50PSUyM2ZmZmZmZiZmY0hlYWRlcj0lMjMzMzMzMzMmYm9yZGVyQ29sb3JIZWFkZXI9JTIzZGRkZGRkJmJnQ29sb3JIZWFkZXI9JTIzZTllOWU5JmZjQWN0aXZlPSUyM2ZmZmZmZiZib3JkZXJDb2xvckFjdGl2ZT0lMjMwMDNlZmYmYmdDb2xvckFjdGl2ZT0lMjMwMDdmZmYmZmNIb3Zlcj0lMjMyYjJiMmImYm9yZGVyQ29sb3JIb3Zlcj0lMjNjY2NjY2MmYmdDb2xvckhvdmVyPSUyM2VkZWRlZCZmY0RlZmF1bHQ9JTIzNDU0NTQ1JmJvcmRlckNvbG9yRGVmYXVsdD0lMjNjNWM1YzUmYmdDb2xvckRlZmF1bHQ9JTIzZjZmNmY2XG4qIENvcHlyaWdodCBPcGVuSlMgRm91bmRhdGlvbiBhbmQgb3RoZXIgY29udHJpYnV0b3JzOyBMaWNlbnNlZCBNSVQgKi9cblxuLyogTGF5b3V0IGhlbHBlcnNcbi0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0qL1xuLnVpLWhlbHBlci1oaWRkZW4ge1xuXHRkaXNwbGF5OiBub25lO1xufVxuLnVpLWhlbHBlci1oaWRkZW4tYWNjZXNzaWJsZSB7XG5cdGJvcmRlcjogMDtcblx0Y2xpcDogcmVjdCgwIDAgMCAwKTtcblx0aGVpZ2h0OiAxcHg7XG5cdG1hcmdpbjogLTFweDtcblx0b3ZlcmZsb3c6IGhpZGRlbjtcblx0cGFkZGluZzogMDtcblx0cG9zaXRpb246IGFic29sdXRlO1xuXHR3aWR0aDogMXB4O1xufVxuLnVpLWhlbHBlci1yZXNldCB7XG5cdG1hcmdpbjogMDtcblx0cGFkZGluZzogMDtcblx0Ym9yZGVyOiAwO1xuXHRvdXRsaW5lOiAwO1xuXHRsaW5lLWhlaWdodDogMS4zO1xuXHR0ZXh0LWRlY29yYXRpb246IG5vbmU7XG5cdGZvbnQtc2l6ZTogMTAwJTtcblx0bGlzdC1zdHlsZTogbm9uZTtcbn1cbi51aS1oZWxwZXItY2xlYXJmaXg6YmVmb3JlLFxuLnVpLWhlbHBlci1jbGVhcmZpeDphZnRlciB7XG5cdGNvbnRlbnQ6IFwiXCI7XG5cdGRpc3BsYXk6IHRhYmxlO1xuXHRib3JkZXItY29sbGFwc2U6IGNvbGxhcHNlO1xufVxuLnVpLWhlbHBlci1jbGVhcmZpeDphZnRlciB7XG5cdGNsZWFyOiBib3RoO1xufVxuLnVpLWhlbHBlci16Zml4IHtcblx0d2lkdGg6IDEwMCU7XG5cdGhlaWdodDogMTAwJTtcblx0dG9wOiAwO1xuXHRsZWZ0OiAwO1xuXHRwb3NpdGlvbjogYWJzb2x1dGU7XG5cdG9wYWNpdHk6IDA7XG5cdC1tcy1maWx0ZXI6IFwiYWxwaGEob3BhY2l0eT0wKVwiOyAvKiBzdXBwb3J0OiBJRTggKi9cbn1cblxuLnVpLWZyb250IHtcblx0ei1pbmRleDogMTAwO1xufVxuXG5cbi8qIEludGVyYWN0aW9uIEN1ZXNcbi0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0qL1xuLnVpLXN0YXRlLWRpc2FibGVkIHtcblx0Y3Vyc29yOiBkZWZhdWx0ICFpbXBvcnRhbnQ7XG5cdHBvaW50ZXItZXZlbnRzOiBub25lO1xufVxuXG5cbi8qIEljb25zXG4tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tKi9cbi51aS1pY29uIHtcblx0ZGlzcGxheTogaW5saW5lLWJsb2NrO1xuXHR2ZXJ0aWNhbC1hbGlnbjogbWlkZGxlO1xuXHRtYXJnaW4tdG9wOiAtLjI1ZW07XG5cdHBvc2l0aW9uOiByZWxhdGl2ZTtcblx0dGV4dC1pbmRlbnQ6IC05OTk5OXB4O1xuXHRvdmVyZmxvdzogaGlkZGVuO1xuXHRiYWNrZ3JvdW5kLXJlcGVhdDogbm8tcmVwZWF0O1xufVxuXG4udWktd2lkZ2V0LWljb24tYmxvY2sge1xuXHRsZWZ0OiA1MCU7XG5cdG1hcmdpbi1sZWZ0OiAtOHB4O1xuXHRkaXNwbGF5OiBibG9jaztcbn1cblxuLyogTWlzYyB2aXN1YWxzXG4tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tKi9cblxuLyogT3ZlcmxheXMgKi9cbi51aS13aWRnZXQtb3ZlcmxheSB7XG5cdHBvc2l0aW9uOiBmaXhlZDtcblx0dG9wOiAwO1xuXHRsZWZ0OiAwO1xuXHR3aWR0aDogMTAwJTtcblx0aGVpZ2h0OiAxMDAlO1xufVxuLnVpLWFjY29yZGlvbiAudWktYWNjb3JkaW9uLWhlYWRlciB7XG5cdGRpc3BsYXk6IGJsb2NrO1xuXHRjdXJzb3I6IHBvaW50ZXI7XG5cdHBvc2l0aW9uOiByZWxhdGl2ZTtcblx0bWFyZ2luOiAycHggMCAwIDA7XG5cdHBhZGRpbmc6IC41ZW0gLjVlbSAuNWVtIC43ZW07XG5cdGZvbnQtc2l6ZTogMTAwJTtcbn1cbi51aS1hY2NvcmRpb24gLnVpLWFjY29yZGlvbi1jb250ZW50IHtcblx0cGFkZGluZzogMWVtIDIuMmVtO1xuXHRib3JkZXItdG9wOiAwO1xuXHRvdmVyZmxvdzogYXV0bztcbn1cbi51aS1hdXRvY29tcGxldGUge1xuXHRwb3NpdGlvbjogYWJzb2x1dGU7XG5cdHRvcDogMDtcblx0bGVmdDogMDtcblx0Y3Vyc29yOiBkZWZhdWx0O1xufVxuLnVpLW1lbnUge1xuXHRsaXN0LXN0eWxlOiBub25lO1xuXHRwYWRkaW5nOiAwO1xuXHRtYXJnaW46IDA7XG5cdGRpc3BsYXk6IGJsb2NrO1xuXHRvdXRsaW5lOiAwO1xufVxuLnVpLW1lbnUgLnVpLW1lbnUge1xuXHRwb3NpdGlvbjogYWJzb2x1dGU7XG59XG4udWktbWVudSAudWktbWVudS1pdGVtIHtcblx0bWFyZ2luOiAwO1xuXHRjdXJzb3I6IHBvaW50ZXI7XG5cdC8qIHN1cHBvcnQ6IElFMTAsIHNlZSAjODg0NCAqL1xuXHRsaXN0LXN0eWxlLWltYWdlOiB1cmwoXCJkYXRhOmltYWdlL2dpZjtiYXNlNjQsUjBsR09EbGhBUUFCQUlBQUFBQUFBUC8vL3lINUJBRUFBQUFBTEFBQUFBQUJBQUVBQUFJQlJBQTdcIik7XG59XG4udWktbWVudSAudWktbWVudS1pdGVtLXdyYXBwZXIge1xuXHRwb3NpdGlvbjogcmVsYXRpdmU7XG5cdHBhZGRpbmc6IDNweCAxZW0gM3B4IC40ZW07XG59XG4udWktbWVudSAudWktbWVudS1kaXZpZGVyIHtcblx0bWFyZ2luOiA1cHggMDtcblx0aGVpZ2h0OiAwO1xuXHRmb250LXNpemU6IDA7XG5cdGxpbmUtaGVpZ2h0OiAwO1xuXHRib3JkZXItd2lkdGg6IDFweCAwIDAgMDtcbn1cbi51aS1tZW51IC51aS1zdGF0ZS1mb2N1cyxcbi51aS1tZW51IC51aS1zdGF0ZS1hY3RpdmUge1xuXHRtYXJnaW46IC0xcHg7XG59XG5cbi8qIGljb24gc3VwcG9ydCAqL1xuLnVpLW1lbnUtaWNvbnMge1xuXHRwb3NpdGlvbjogcmVsYXRpdmU7XG59XG4udWktbWVudS1pY29ucyAudWktbWVudS1pdGVtLXdyYXBwZXIge1xuXHRwYWRkaW5nLWxlZnQ6IDJlbTtcbn1cblxuLyogbGVmdC1hbGlnbmVkICovXG4udWktbWVudSAudWktaWNvbiB7XG5cdHBvc2l0aW9uOiBhYnNvbHV0ZTtcblx0dG9wOiAwO1xuXHRib3R0b206IDA7XG5cdGxlZnQ6IC4yZW07XG5cdG1hcmdpbjogYXV0byAwO1xufVxuXG4vKiByaWdodC1hbGlnbmVkICovXG4udWktbWVudSAudWktbWVudS1pY29uIHtcblx0bGVmdDogYXV0bztcblx0cmlnaHQ6IDA7XG59XG4udWktYnV0dG9uIHtcblx0cGFkZGluZzogLjRlbSAxZW07XG5cdGRpc3BsYXk6IGlubGluZS1ibG9jaztcblx0cG9zaXRpb246IHJlbGF0aXZlO1xuXHRsaW5lLWhlaWdodDogbm9ybWFsO1xuXHRtYXJnaW4tcmlnaHQ6IC4xZW07XG5cdGN1cnNvcjogcG9pbnRlcjtcblx0dmVydGljYWwtYWxpZ246IG1pZGRsZTtcblx0dGV4dC1hbGlnbjogY2VudGVyO1xuXHQtd2Via2l0LXVzZXItc2VsZWN0OiBub25lO1xuXHQtbW96LXVzZXItc2VsZWN0OiBub25lO1xuXHQtbXMtdXNlci1zZWxlY3Q6IG5vbmU7XG5cdHVzZXItc2VsZWN0OiBub25lO1xuXG5cdC8qIFN1cHBvcnQ6IElFIDw9IDExICovXG5cdG92ZXJmbG93OiB2aXNpYmxlO1xufVxuXG4udWktYnV0dG9uLFxuLnVpLWJ1dHRvbjpsaW5rLFxuLnVpLWJ1dHRvbjp2aXNpdGVkLFxuLnVpLWJ1dHRvbjpob3Zlcixcbi51aS1idXR0b246YWN0aXZlIHtcblx0dGV4dC1kZWNvcmF0aW9uOiBub25lO1xufVxuXG4vKiB0byBtYWtlIHJvb20gZm9yIHRoZSBpY29uLCBhIHdpZHRoIG5lZWRzIHRvIGJlIHNldCBoZXJlICovXG4udWktYnV0dG9uLWljb24tb25seSB7XG5cdHdpZHRoOiAyZW07XG5cdGJveC1zaXppbmc6IGJvcmRlci1ib3g7XG5cdHRleHQtaW5kZW50OiAtOTk5OXB4O1xuXHR3aGl0ZS1zcGFjZTogbm93cmFwO1xufVxuXG4vKiBubyBpY29uIHN1cHBvcnQgZm9yIGlucHV0IGVsZW1lbnRzICovXG5pbnB1dC51aS1idXR0b24udWktYnV0dG9uLWljb24tb25seSB7XG5cdHRleHQtaW5kZW50OiAwO1xufVxuXG4vKiBidXR0b24gaWNvbiBlbGVtZW50KHMpICovXG4udWktYnV0dG9uLWljb24tb25seSAudWktaWNvbiB7XG5cdHBvc2l0aW9uOiBhYnNvbHV0ZTtcblx0dG9wOiA1MCU7XG5cdGxlZnQ6IDUwJTtcblx0bWFyZ2luLXRvcDogLThweDtcblx0bWFyZ2luLWxlZnQ6IC04cHg7XG59XG5cbi51aS1idXR0b24udWktaWNvbi1ub3RleHQgLnVpLWljb24ge1xuXHRwYWRkaW5nOiAwO1xuXHR3aWR0aDogMi4xZW07XG5cdGhlaWdodDogMi4xZW07XG5cdHRleHQtaW5kZW50OiAtOTk5OXB4O1xuXHR3aGl0ZS1zcGFjZTogbm93cmFwO1xuXG59XG5cbmlucHV0LnVpLWJ1dHRvbi51aS1pY29uLW5vdGV4dCAudWktaWNvbiB7XG5cdHdpZHRoOiBhdXRvO1xuXHRoZWlnaHQ6IGF1dG87XG5cdHRleHQtaW5kZW50OiAwO1xuXHR3aGl0ZS1zcGFjZTogbm9ybWFsO1xuXHRwYWRkaW5nOiAuNGVtIDFlbTtcbn1cblxuLyogd29ya2Fyb3VuZHMgKi9cbi8qIFN1cHBvcnQ6IEZpcmVmb3ggNSAtIDQwICovXG5pbnB1dC51aS1idXR0b246Oi1tb3otZm9jdXMtaW5uZXIsXG5idXR0b24udWktYnV0dG9uOjotbW96LWZvY3VzLWlubmVyIHtcblx0Ym9yZGVyOiAwO1xuXHRwYWRkaW5nOiAwO1xufVxuLnVpLWNvbnRyb2xncm91cCB7XG5cdHZlcnRpY2FsLWFsaWduOiBtaWRkbGU7XG5cdGRpc3BsYXk6IGlubGluZS1ibG9jaztcbn1cbi51aS1jb250cm9sZ3JvdXAgPiAudWktY29udHJvbGdyb3VwLWl0ZW0ge1xuXHRmbG9hdDogbGVmdDtcblx0bWFyZ2luLWxlZnQ6IDA7XG5cdG1hcmdpbi1yaWdodDogMDtcbn1cbi51aS1jb250cm9sZ3JvdXAgPiAudWktY29udHJvbGdyb3VwLWl0ZW06Zm9jdXMsXG4udWktY29udHJvbGdyb3VwID4gLnVpLWNvbnRyb2xncm91cC1pdGVtLnVpLXZpc3VhbC1mb2N1cyB7XG5cdHotaW5kZXg6IDk5OTk7XG59XG4udWktY29udHJvbGdyb3VwLXZlcnRpY2FsID4gLnVpLWNvbnRyb2xncm91cC1pdGVtIHtcblx0ZGlzcGxheTogYmxvY2s7XG5cdGZsb2F0OiBub25lO1xuXHR3aWR0aDogMTAwJTtcblx0bWFyZ2luLXRvcDogMDtcblx0bWFyZ2luLWJvdHRvbTogMDtcblx0dGV4dC1hbGlnbjogbGVmdDtcbn1cbi51aS1jb250cm9sZ3JvdXAtdmVydGljYWwgLnVpLWNvbnRyb2xncm91cC1pdGVtIHtcblx0Ym94LXNpemluZzogYm9yZGVyLWJveDtcbn1cbi51aS1jb250cm9sZ3JvdXAgLnVpLWNvbnRyb2xncm91cC1sYWJlbCB7XG5cdHBhZGRpbmc6IC40ZW0gMWVtO1xufVxuLnVpLWNvbnRyb2xncm91cCAudWktY29udHJvbGdyb3VwLWxhYmVsIHNwYW4ge1xuXHRmb250LXNpemU6IDgwJTtcbn1cbi51aS1jb250cm9sZ3JvdXAtaG9yaXpvbnRhbCAudWktY29udHJvbGdyb3VwLWxhYmVsICsgLnVpLWNvbnRyb2xncm91cC1pdGVtIHtcblx0Ym9yZGVyLWxlZnQ6IG5vbmU7XG59XG4udWktY29udHJvbGdyb3VwLXZlcnRpY2FsIC51aS1jb250cm9sZ3JvdXAtbGFiZWwgKyAudWktY29udHJvbGdyb3VwLWl0ZW0ge1xuXHRib3JkZXItdG9wOiBub25lO1xufVxuLnVpLWNvbnRyb2xncm91cC1ob3Jpem9udGFsIC51aS1jb250cm9sZ3JvdXAtbGFiZWwudWktd2lkZ2V0LWNvbnRlbnQge1xuXHRib3JkZXItcmlnaHQ6IG5vbmU7XG59XG4udWktY29udHJvbGdyb3VwLXZlcnRpY2FsIC51aS1jb250cm9sZ3JvdXAtbGFiZWwudWktd2lkZ2V0LWNvbnRlbnQge1xuXHRib3JkZXItYm90dG9tOiBub25lO1xufVxuXG4vKiBTcGlubmVyIHNwZWNpZmljIHN0eWxlIGZpeGVzICovXG4udWktY29udHJvbGdyb3VwLXZlcnRpY2FsIC51aS1zcGlubmVyLWlucHV0IHtcblxuXHQvKiBTdXBwb3J0OiBJRTggb25seSwgQW5kcm9pZCA8IDQuNCBvbmx5ICovXG5cdHdpZHRoOiA3NSU7XG5cdHdpZHRoOiBjYWxjKCAxMDAlIC0gMi40ZW0gKTtcbn1cbi51aS1jb250cm9sZ3JvdXAtdmVydGljYWwgLnVpLXNwaW5uZXIgLnVpLXNwaW5uZXItdXAge1xuXHRib3JkZXItdG9wLXN0eWxlOiBzb2xpZDtcbn1cblxuLnVpLWNoZWNrYm94cmFkaW8tbGFiZWwgLnVpLWljb24tYmFja2dyb3VuZCB7XG5cdGJveC1zaGFkb3c6IGluc2V0IDFweCAxcHggMXB4ICNjY2M7XG5cdGJvcmRlci1yYWRpdXM6IC4xMmVtO1xuXHRib3JkZXI6IG5vbmU7XG59XG4udWktY2hlY2tib3hyYWRpby1yYWRpby1sYWJlbCAudWktaWNvbi1iYWNrZ3JvdW5kIHtcblx0d2lkdGg6IDE2cHg7XG5cdGhlaWdodDogMTZweDtcblx0Ym9yZGVyLXJhZGl1czogMWVtO1xuXHRvdmVyZmxvdzogdmlzaWJsZTtcblx0Ym9yZGVyOiBub25lO1xufVxuLnVpLWNoZWNrYm94cmFkaW8tcmFkaW8tbGFiZWwudWktY2hlY2tib3hyYWRpby1jaGVja2VkIC51aS1pY29uLFxuLnVpLWNoZWNrYm94cmFkaW8tcmFkaW8tbGFiZWwudWktY2hlY2tib3hyYWRpby1jaGVja2VkOmhvdmVyIC51aS1pY29uIHtcblx0YmFja2dyb3VuZC1pbWFnZTogbm9uZTtcblx0d2lkdGg6IDhweDtcblx0aGVpZ2h0OiA4cHg7XG5cdGJvcmRlci13aWR0aDogNHB4O1xuXHRib3JkZXItc3R5bGU6IHNvbGlkO1xufVxuLnVpLWNoZWNrYm94cmFkaW8tZGlzYWJsZWQge1xuXHRwb2ludGVyLWV2ZW50czogbm9uZTtcbn1cbi51aS1kYXRlcGlja2VyIHtcblx0d2lkdGg6IDE3ZW07XG5cdHBhZGRpbmc6IC4yZW0gLjJlbSAwO1xuXHRkaXNwbGF5OiBub25lO1xufVxuLnVpLWRhdGVwaWNrZXIgLnVpLWRhdGVwaWNrZXItaGVhZGVyIHtcblx0cG9zaXRpb246IHJlbGF0aXZlO1xuXHRwYWRkaW5nOiAuMmVtIDA7XG59XG4udWktZGF0ZXBpY2tlciAudWktZGF0ZXBpY2tlci1wcmV2LFxuLnVpLWRhdGVwaWNrZXIgLnVpLWRhdGVwaWNrZXItbmV4dCB7XG5cdHBvc2l0aW9uOiBhYnNvbHV0ZTtcblx0dG9wOiAycHg7XG5cdHdpZHRoOiAxLjhlbTtcblx0aGVpZ2h0OiAxLjhlbTtcbn1cbi51aS1kYXRlcGlja2VyIC51aS1kYXRlcGlja2VyLXByZXYtaG92ZXIsXG4udWktZGF0ZXBpY2tlciAudWktZGF0ZXBpY2tlci1uZXh0LWhvdmVyIHtcblx0dG9wOiAxcHg7XG59XG4udWktZGF0ZXBpY2tlciAudWktZGF0ZXBpY2tlci1wcmV2IHtcblx0bGVmdDogMnB4O1xufVxuLnVpLWRhdGVwaWNrZXIgLnVpLWRhdGVwaWNrZXItbmV4dCB7XG5cdHJpZ2h0OiAycHg7XG59XG4udWktZGF0ZXBpY2tlciAudWktZGF0ZXBpY2tlci1wcmV2LWhvdmVyIHtcblx0bGVmdDogMXB4O1xufVxuLnVpLWRhdGVwaWNrZXIgLnVpLWRhdGVwaWNrZXItbmV4dC1ob3ZlciB7XG5cdHJpZ2h0OiAxcHg7XG59XG4udWktZGF0ZXBpY2tlciAudWktZGF0ZXBpY2tlci1wcmV2IHNwYW4sXG4udWktZGF0ZXBpY2tlciAudWktZGF0ZXBpY2tlci1uZXh0IHNwYW4ge1xuXHRkaXNwbGF5OiBibG9jaztcblx0cG9zaXRpb246IGFic29sdXRlO1xuXHRsZWZ0OiA1MCU7XG5cdG1hcmdpbi1sZWZ0OiAtOHB4O1xuXHR0b3A6IDUwJTtcblx0bWFyZ2luLXRvcDogLThweDtcbn1cbi51aS1kYXRlcGlja2VyIC51aS1kYXRlcGlja2VyLXRpdGxlIHtcblx0bWFyZ2luOiAwIDIuM2VtO1xuXHRsaW5lLWhlaWdodDogMS44ZW07XG5cdHRleHQtYWxpZ246IGNlbnRlcjtcbn1cbi51aS1kYXRlcGlja2VyIC51aS1kYXRlcGlja2VyLXRpdGxlIHNlbGVjdCB7XG5cdGZvbnQtc2l6ZTogMWVtO1xuXHRtYXJnaW46IDFweCAwO1xufVxuLnVpLWRhdGVwaWNrZXIgc2VsZWN0LnVpLWRhdGVwaWNrZXItbW9udGgsXG4udWktZGF0ZXBpY2tlciBzZWxlY3QudWktZGF0ZXBpY2tlci15ZWFyIHtcblx0d2lkdGg6IDQ1JTtcbn1cbi51aS1kYXRlcGlja2VyIHRhYmxlIHtcblx0d2lkdGg6IDEwMCU7XG5cdGZvbnQtc2l6ZTogLjllbTtcblx0Ym9yZGVyLWNvbGxhcHNlOiBjb2xsYXBzZTtcblx0bWFyZ2luOiAwIDAgLjRlbTtcbn1cbi51aS1kYXRlcGlja2VyIHRoIHtcblx0cGFkZGluZzogLjdlbSAuM2VtO1xuXHR0ZXh0LWFsaWduOiBjZW50ZXI7XG5cdGZvbnQtd2VpZ2h0OiBib2xkO1xuXHRib3JkZXI6IDA7XG59XG4udWktZGF0ZXBpY2tlciB0ZCB7XG5cdGJvcmRlcjogMDtcblx0cGFkZGluZzogMXB4O1xufVxuLnVpLWRhdGVwaWNrZXIgdGQgc3Bhbixcbi51aS1kYXRlcGlja2VyIHRkIGEge1xuXHRkaXNwbGF5OiBibG9jaztcblx0cGFkZGluZzogLjJlbTtcblx0dGV4dC1hbGlnbjogcmlnaHQ7XG5cdHRleHQtZGVjb3JhdGlvbjogbm9uZTtcbn1cbi51aS1kYXRlcGlja2VyIC51aS1kYXRlcGlja2VyLWJ1dHRvbnBhbmUge1xuXHRiYWNrZ3JvdW5kLWltYWdlOiBub25lO1xuXHRtYXJnaW46IC43ZW0gMCAwIDA7XG5cdHBhZGRpbmc6IDAgLjJlbTtcblx0Ym9yZGVyLWxlZnQ6IDA7XG5cdGJvcmRlci1yaWdodDogMDtcblx0Ym9yZGVyLWJvdHRvbTogMDtcbn1cbi51aS1kYXRlcGlja2VyIC51aS1kYXRlcGlja2VyLWJ1dHRvbnBhbmUgYnV0dG9uIHtcblx0ZmxvYXQ6IHJpZ2h0O1xuXHRtYXJnaW46IC41ZW0gLjJlbSAuNGVtO1xuXHRjdXJzb3I6IHBvaW50ZXI7XG5cdHBhZGRpbmc6IC4yZW0gLjZlbSAuM2VtIC42ZW07XG5cdHdpZHRoOiBhdXRvO1xuXHRvdmVyZmxvdzogdmlzaWJsZTtcbn1cbi51aS1kYXRlcGlja2VyIC51aS1kYXRlcGlja2VyLWJ1dHRvbnBhbmUgYnV0dG9uLnVpLWRhdGVwaWNrZXItY3VycmVudCB7XG5cdGZsb2F0OiBsZWZ0O1xufVxuXG4vKiB3aXRoIG11bHRpcGxlIGNhbGVuZGFycyAqL1xuLnVpLWRhdGVwaWNrZXIudWktZGF0ZXBpY2tlci1tdWx0aSB7XG5cdHdpZHRoOiBhdXRvO1xufVxuLnVpLWRhdGVwaWNrZXItbXVsdGkgLnVpLWRhdGVwaWNrZXItZ3JvdXAge1xuXHRmbG9hdDogbGVmdDtcbn1cbi51aS1kYXRlcGlja2VyLW11bHRpIC51aS1kYXRlcGlja2VyLWdyb3VwIHRhYmxlIHtcblx0d2lkdGg6IDk1JTtcblx0bWFyZ2luOiAwIGF1dG8gLjRlbTtcbn1cbi51aS1kYXRlcGlja2VyLW11bHRpLTIgLnVpLWRhdGVwaWNrZXItZ3JvdXAge1xuXHR3aWR0aDogNTAlO1xufVxuLnVpLWRhdGVwaWNrZXItbXVsdGktMyAudWktZGF0ZXBpY2tlci1ncm91cCB7XG5cdHdpZHRoOiAzMy4zJTtcbn1cbi51aS1kYXRlcGlja2VyLW11bHRpLTQgLnVpLWRhdGVwaWNrZXItZ3JvdXAge1xuXHR3aWR0aDogMjUlO1xufVxuLnVpLWRhdGVwaWNrZXItbXVsdGkgLnVpLWRhdGVwaWNrZXItZ3JvdXAtbGFzdCAudWktZGF0ZXBpY2tlci1oZWFkZXIsXG4udWktZGF0ZXBpY2tlci1tdWx0aSAudWktZGF0ZXBpY2tlci1ncm91cC1taWRkbGUgLnVpLWRhdGVwaWNrZXItaGVhZGVyIHtcblx0Ym9yZGVyLWxlZnQtd2lkdGg6IDA7XG59XG4udWktZGF0ZXBpY2tlci1tdWx0aSAudWktZGF0ZXBpY2tlci1idXR0b25wYW5lIHtcblx0Y2xlYXI6IGxlZnQ7XG59XG4udWktZGF0ZXBpY2tlci1yb3ctYnJlYWsge1xuXHRjbGVhcjogYm90aDtcblx0d2lkdGg6IDEwMCU7XG5cdGZvbnQtc2l6ZTogMDtcbn1cblxuLyogUlRMIHN1cHBvcnQgKi9cbi51aS1kYXRlcGlja2VyLXJ0bCB7XG5cdGRpcmVjdGlvbjogcnRsO1xufVxuLnVpLWRhdGVwaWNrZXItcnRsIC51aS1kYXRlcGlja2VyLXByZXYge1xuXHRyaWdodDogMnB4O1xuXHRsZWZ0OiBhdXRvO1xufVxuLnVpLWRhdGVwaWNrZXItcnRsIC51aS1kYXRlcGlja2VyLW5leHQge1xuXHRsZWZ0OiAycHg7XG5cdHJpZ2h0OiBhdXRvO1xufVxuLnVpLWRhdGVwaWNrZXItcnRsIC51aS1kYXRlcGlja2VyLXByZXY6aG92ZXIge1xuXHRyaWdodDogMXB4O1xuXHRsZWZ0OiBhdXRvO1xufVxuLnVpLWRhdGVwaWNrZXItcnRsIC51aS1kYXRlcGlja2VyLW5leHQ6aG92ZXIge1xuXHRsZWZ0OiAxcHg7XG5cdHJpZ2h0OiBhdXRvO1xufVxuLnVpLWRhdGVwaWNrZXItcnRsIC51aS1kYXRlcGlja2VyLWJ1dHRvbnBhbmUge1xuXHRjbGVhcjogcmlnaHQ7XG59XG4udWktZGF0ZXBpY2tlci1ydGwgLnVpLWRhdGVwaWNrZXItYnV0dG9ucGFuZSBidXR0b24ge1xuXHRmbG9hdDogbGVmdDtcbn1cbi51aS1kYXRlcGlja2VyLXJ0bCAudWktZGF0ZXBpY2tlci1idXR0b25wYW5lIGJ1dHRvbi51aS1kYXRlcGlja2VyLWN1cnJlbnQsXG4udWktZGF0ZXBpY2tlci1ydGwgLnVpLWRhdGVwaWNrZXItZ3JvdXAge1xuXHRmbG9hdDogcmlnaHQ7XG59XG4udWktZGF0ZXBpY2tlci1ydGwgLnVpLWRhdGVwaWNrZXItZ3JvdXAtbGFzdCAudWktZGF0ZXBpY2tlci1oZWFkZXIsXG4udWktZGF0ZXBpY2tlci1ydGwgLnVpLWRhdGVwaWNrZXItZ3JvdXAtbWlkZGxlIC51aS1kYXRlcGlja2VyLWhlYWRlciB7XG5cdGJvcmRlci1yaWdodC13aWR0aDogMDtcblx0Ym9yZGVyLWxlZnQtd2lkdGg6IDFweDtcbn1cblxuLyogSWNvbnMgKi9cbi51aS1kYXRlcGlja2VyIC51aS1pY29uIHtcblx0ZGlzcGxheTogYmxvY2s7XG5cdHRleHQtaW5kZW50OiAtOTk5OTlweDtcblx0b3ZlcmZsb3c6IGhpZGRlbjtcblx0YmFja2dyb3VuZC1yZXBlYXQ6IG5vLXJlcGVhdDtcblx0bGVmdDogLjVlbTtcblx0dG9wOiAuM2VtO1xufVxuLnVpLWRpYWxvZyB7XG5cdHBvc2l0aW9uOiBhYnNvbHV0ZTtcblx0dG9wOiAwO1xuXHRsZWZ0OiAwO1xuXHRwYWRkaW5nOiAuMmVtO1xuXHRvdXRsaW5lOiAwO1xufVxuLnVpLWRpYWxvZyAudWktZGlhbG9nLXRpdGxlYmFyIHtcblx0cGFkZGluZzogLjRlbSAxZW07XG5cdHBvc2l0aW9uOiByZWxhdGl2ZTtcbn1cbi51aS1kaWFsb2cgLnVpLWRpYWxvZy10aXRsZSB7XG5cdGZsb2F0OiBsZWZ0O1xuXHRtYXJnaW46IC4xZW0gMDtcblx0d2hpdGUtc3BhY2U6IG5vd3JhcDtcblx0d2lkdGg6IDkwJTtcblx0b3ZlcmZsb3c6IGhpZGRlbjtcblx0dGV4dC1vdmVyZmxvdzogZWxsaXBzaXM7XG59XG4udWktZGlhbG9nIC51aS1kaWFsb2ctdGl0bGViYXItY2xvc2Uge1xuXHRwb3NpdGlvbjogYWJzb2x1dGU7XG5cdHJpZ2h0OiAuM2VtO1xuXHR0b3A6IDUwJTtcblx0d2lkdGg6IDIwcHg7XG5cdG1hcmdpbjogLTEwcHggMCAwIDA7XG5cdHBhZGRpbmc6IDFweDtcblx0aGVpZ2h0OiAyMHB4O1xufVxuLnVpLWRpYWxvZyAudWktZGlhbG9nLWNvbnRlbnQge1xuXHRwb3NpdGlvbjogcmVsYXRpdmU7XG5cdGJvcmRlcjogMDtcblx0cGFkZGluZzogLjVlbSAxZW07XG5cdGJhY2tncm91bmQ6IG5vbmU7XG5cdG92ZXJmbG93OiBhdXRvO1xufVxuLnVpLWRpYWxvZyAudWktZGlhbG9nLWJ1dHRvbnBhbmUge1xuXHR0ZXh0LWFsaWduOiBsZWZ0O1xuXHRib3JkZXItd2lkdGg6IDFweCAwIDAgMDtcblx0YmFja2dyb3VuZC1pbWFnZTogbm9uZTtcblx0bWFyZ2luLXRvcDogLjVlbTtcblx0cGFkZGluZzogLjNlbSAxZW0gLjVlbSAuNGVtO1xufVxuLnVpLWRpYWxvZyAudWktZGlhbG9nLWJ1dHRvbnBhbmUgLnVpLWRpYWxvZy1idXR0b25zZXQge1xuXHRmbG9hdDogcmlnaHQ7XG59XG4udWktZGlhbG9nIC51aS1kaWFsb2ctYnV0dG9ucGFuZSBidXR0b24ge1xuXHRtYXJnaW46IC41ZW0gLjRlbSAuNWVtIDA7XG5cdGN1cnNvcjogcG9pbnRlcjtcbn1cbi51aS1kaWFsb2cgLnVpLXJlc2l6YWJsZS1uIHtcblx0aGVpZ2h0OiAycHg7XG5cdHRvcDogMDtcbn1cbi51aS1kaWFsb2cgLnVpLXJlc2l6YWJsZS1lIHtcblx0d2lkdGg6IDJweDtcblx0cmlnaHQ6IDA7XG59XG4udWktZGlhbG9nIC51aS1yZXNpemFibGUtcyB7XG5cdGhlaWdodDogMnB4O1xuXHRib3R0b206IDA7XG59XG4udWktZGlhbG9nIC51aS1yZXNpemFibGUtdyB7XG5cdHdpZHRoOiAycHg7XG5cdGxlZnQ6IDA7XG59XG4udWktZGlhbG9nIC51aS1yZXNpemFibGUtc2UsXG4udWktZGlhbG9nIC51aS1yZXNpemFibGUtc3csXG4udWktZGlhbG9nIC51aS1yZXNpemFibGUtbmUsXG4udWktZGlhbG9nIC51aS1yZXNpemFibGUtbncge1xuXHR3aWR0aDogN3B4O1xuXHRoZWlnaHQ6IDdweDtcbn1cbi51aS1kaWFsb2cgLnVpLXJlc2l6YWJsZS1zZSB7XG5cdHJpZ2h0OiAwO1xuXHRib3R0b206IDA7XG59XG4udWktZGlhbG9nIC51aS1yZXNpemFibGUtc3cge1xuXHRsZWZ0OiAwO1xuXHRib3R0b206IDA7XG59XG4udWktZGlhbG9nIC51aS1yZXNpemFibGUtbmUge1xuXHRyaWdodDogMDtcblx0dG9wOiAwO1xufVxuLnVpLWRpYWxvZyAudWktcmVzaXphYmxlLW53IHtcblx0bGVmdDogMDtcblx0dG9wOiAwO1xufVxuLnVpLWRyYWdnYWJsZSAudWktZGlhbG9nLXRpdGxlYmFyIHtcblx0Y3Vyc29yOiBtb3ZlO1xufVxuLnVpLWRyYWdnYWJsZS1oYW5kbGUge1xuXHQtbXMtdG91Y2gtYWN0aW9uOiBub25lO1xuXHR0b3VjaC1hY3Rpb246IG5vbmU7XG59XG4udWktcmVzaXphYmxlIHtcblx0cG9zaXRpb246IHJlbGF0aXZlO1xufVxuLnVpLXJlc2l6YWJsZS1oYW5kbGUge1xuXHRwb3NpdGlvbjogYWJzb2x1dGU7XG5cdGZvbnQtc2l6ZTogMC4xcHg7XG5cdGRpc3BsYXk6IGJsb2NrO1xuXHQtbXMtdG91Y2gtYWN0aW9uOiBub25lO1xuXHR0b3VjaC1hY3Rpb246IG5vbmU7XG59XG4udWktcmVzaXphYmxlLWRpc2FibGVkIC51aS1yZXNpemFibGUtaGFuZGxlLFxuLnVpLXJlc2l6YWJsZS1hdXRvaGlkZSAudWktcmVzaXphYmxlLWhhbmRsZSB7XG5cdGRpc3BsYXk6IG5vbmU7XG59XG4udWktcmVzaXphYmxlLW4ge1xuXHRjdXJzb3I6IG4tcmVzaXplO1xuXHRoZWlnaHQ6IDdweDtcblx0d2lkdGg6IDEwMCU7XG5cdHRvcDogLTVweDtcblx0bGVmdDogMDtcbn1cbi51aS1yZXNpemFibGUtcyB7XG5cdGN1cnNvcjogcy1yZXNpemU7XG5cdGhlaWdodDogN3B4O1xuXHR3aWR0aDogMTAwJTtcblx0Ym90dG9tOiAtNXB4O1xuXHRsZWZ0OiAwO1xufVxuLnVpLXJlc2l6YWJsZS1lIHtcblx0Y3Vyc29yOiBlLXJlc2l6ZTtcblx0d2lkdGg6IDdweDtcblx0cmlnaHQ6IC01cHg7XG5cdHRvcDogMDtcblx0aGVpZ2h0OiAxMDAlO1xufVxuLnVpLXJlc2l6YWJsZS13IHtcblx0Y3Vyc29yOiB3LXJlc2l6ZTtcblx0d2lkdGg6IDdweDtcblx0bGVmdDogLTVweDtcblx0dG9wOiAwO1xuXHRoZWlnaHQ6IDEwMCU7XG59XG4udWktcmVzaXphYmxlLXNlIHtcblx0Y3Vyc29yOiBzZS1yZXNpemU7XG5cdHdpZHRoOiAxMnB4O1xuXHRoZWlnaHQ6IDEycHg7XG5cdHJpZ2h0OiAxcHg7XG5cdGJvdHRvbTogMXB4O1xufVxuLnVpLXJlc2l6YWJsZS1zdyB7XG5cdGN1cnNvcjogc3ctcmVzaXplO1xuXHR3aWR0aDogOXB4O1xuXHRoZWlnaHQ6IDlweDtcblx0bGVmdDogLTVweDtcblx0Ym90dG9tOiAtNXB4O1xufVxuLnVpLXJlc2l6YWJsZS1udyB7XG5cdGN1cnNvcjogbnctcmVzaXplO1xuXHR3aWR0aDogOXB4O1xuXHRoZWlnaHQ6IDlweDtcblx0bGVmdDogLTVweDtcblx0dG9wOiAtNXB4O1xufVxuLnVpLXJlc2l6YWJsZS1uZSB7XG5cdGN1cnNvcjogbmUtcmVzaXplO1xuXHR3aWR0aDogOXB4O1xuXHRoZWlnaHQ6IDlweDtcblx0cmlnaHQ6IC01cHg7XG5cdHRvcDogLTVweDtcbn1cbi51aS1wcm9ncmVzc2JhciB7XG5cdGhlaWdodDogMmVtO1xuXHR0ZXh0LWFsaWduOiBsZWZ0O1xuXHRvdmVyZmxvdzogaGlkZGVuO1xufVxuLnVpLXByb2dyZXNzYmFyIC51aS1wcm9ncmVzc2Jhci12YWx1ZSB7XG5cdG1hcmdpbjogLTFweDtcblx0aGVpZ2h0OiAxMDAlO1xufVxuLnVpLXByb2dyZXNzYmFyIC51aS1wcm9ncmVzc2Jhci1vdmVybGF5IHtcblx0YmFja2dyb3VuZDogdXJsKFwiZGF0YTppbWFnZS9naWY7YmFzZTY0LFIwbEdPRGxoS0FBb0FJQUJBQUFBQVAvLy95SC9DMDVGVkZORFFWQkZNaTR3QXdFQUFBQWgrUVFKQVFBQkFDd0FBQUFBS0FBb0FBQUNrWXdOcVhyZEM1MkRTMDZhN01GWkkrNEZIQkNLb0RlV0tYcXltUHFHcXh2SnJYWmJNeDdUdGMrdzlYZ1UyRkIzbE95UVJXRVQySUZHaVU5bTFmckRWcHhaWmM2YmZId3Y0YzFZWFA2azFWZHkyOTJGYjZVa3V2RnRYcHZXU3pBK0h5Y1hKSFVYaUdZSWlNZzJSNlc0NTlnbldHZkhOZGpJcURXVnFlbUgyZWtwT2JrcE9scHBXVXFaaXFyNmVkcXFXUUFBSWZrRUNRRUFBUUFzQUFBQUFDZ0FLQUFBQXBTTWdabkdmYXFjZzFFMnV1ekRtbUhVQlI4UWlsOTVoaVBLcVduM2FxdExzUzE4eTdHMVN6TmVvd1dCRU50UWQrVDFKa3RQMDVuelBUZEpabFI2dlV4TldXalYrdlVXaFdOa1dGd3hsOVZwWlJlZFljZmxJT0xhZmFhMjhYZHNIL3lubGNjMXVQVkRaeFFJUjBLMjUrY0lDQ21vcUNlNW1HaFpPZmVZU1VoNXlKY0p5cmtaV1dwYVI4ZG9KMm80TllxNjJsQUFBQ0g1QkFrQkFBRUFMQUFBQUFBb0FDZ0FBQUtWREk0WXkyMlpuSU5STnFvc3cwQnY3aTFneUhVa0ZqN29TYVdsdTNvdkM4R3hOc281Zmx1ejNxTFZoQlZlVC9MejdaVEh5eEw1ZERhbFFXUFZPc1FXdFJudXdYYUZUajlqVlZoOHBtYTlKalo0ellTajVaT3ltYTd1dW9sZmZoK0lSNWFXOTdjSHVCVVhLR0tYbEtqbitEaUhXTWNZSmFoNE4wbFlDTWxKT1hpcEdScjVxZGdvU1RycVdTcTZXRmwyeXBvYVVBQUFJZmtFQ1FFQUFRQXNBQUFBQUNnQUtBQUFBcGFFYjZITGdkL2lPN0ZOV3RjRldlK3VmT0RHalJmb2lKMmFrU2hidWViMHd0STUwem0wMnBidndmV0VNV0JRMXpLR2xMSWhza2lFUG05UjZ2Ulh4VjRaeldUMnlIT0dwV015b3JibEtsTnA4SG1IRWIvbENYamNXN2JtdFhQOFh0MjI5T1ZXUjFmb2QyZVdxTmZIdU1qWENQa0lHTmlsZU9pSW1WbUNPRW1vU2ZuM3lYbEpXbW9IR2hxcDZpbFl1V1lwbVRxS1VnQUFJZmtFQ1FFQUFRQXNBQUFBQUNnQUtBQUFBcGlFSDZrYjU4YmlRM0ZOV3RNRldXM2VOVmNvanVGR2ZxblpxU2VidVMwNnc1VjgwL1gwMnBLZTh6RndQNkVGV09UMWxERms4ckdFUmgxVFROT29jUTYxSG00WG0yVmV4VUhwemp5bVZpSHJGYmlFTHNlZlZybjZYS2ZudDJROUcvK1hkaWU0OTlYSGQyZzRoN2lvT0doWEdKYm9HQW5YU0Jub0J3S1l5ZmlvdWJaSjJIbjBSdVJaYWZsWk9pbDU2WnA2aWlvS1NYcFVBQUFoK1FRSkFRQUJBQ3dBQUFBQUtBQW9BQUFDa29RUnFSdm54dUk3a1UxYTFVVTViZDV0blNlT1pYaG1uNWxXSzNxTlRXdlJkUXhQOHF2YUMrL3lhWVF6WE83Qk12YVVFbUpSZDNUc2lNQWdzd21OWXJTZ1pkWXJUWDZ0U0hHWk83M2V6dUF3MnV4dVErQmJlWmZNeHNleFkzNSsvUWU0SjFpblYwZzR4M1dIdU1oSWwyalhPS1QyUStWVTVmZ29TVUk1MlZmWnlma0pHa2hhNmptWSthYVlkaXJxK2xRQUFDSDVCQWtCQUFFQUxBQUFBQUFvQUNnQUFBS1dCSUtwWWUwTDNZTktUb3Fzd1VsdnpuaWdkNHdpUjRLaFpyS3Q5VXBxaXA2MWk5RTN2TXZ4UmRIbGJFRmlFWGZrOVlBUll4T1paRDZWUTJwVXVuQm10UlhvMUxmOGhNVlZjTmw4SmFmVjM4YU0yL0Z1NVYxNkJuNjNyNnh0OTdqMDkrTVhTRmk0Qm5pR0ZhZTNoemJIOStoWUJ6a3B1VWg1YVptSHVhblpPWmdJdXZiR2lOZW9tQ25heHhhcDJ1cGFDWnNxKzFrQUFDSDVCQWtCQUFFQUxBQUFBQUFvQUNnQUFBS1hqSThCeTV6ZjRrT3hUVnJYTlZsdjFYMGQ4SUdaR0tMbk5wWXRtOExyOWNxVmV1T1N2Zk9XNzlEOWFESGl6TmhESmlkRlpoTnlkRWFoT2FESDZub210SmpwMXR1dEtvTldrdkE2SnFmUlZMSFUvUVVmYXU5bDJ4N0c1NGQxZmw5OTV4Y0lHQWRYcU1mQk5hZG9ZcmhIK01nMktCbHBWcGJsdUNpWG1NbloyU2g0R0JxSitja0lPcXFKNkxtS1NsbFptc29xNndwUUFBQWgrUVFKQVFBQkFDd0FBQUFBS0FBb0FBQUNsWXgvb0x2b3h1SkRrVTFhMVlVWmJKNTluU2QyWlhoV3FiUmEyL2dGOEd1MkRZM2lxczd5cnEreEJZRWtZdkZTTThhU1NPYkUrWmdSbDFCSEZaTnI3cFJDYXZaNUJXMjE0MmhZM0FOL3pXdHNtZjEycDlYeHhGbDJscExuMXJzZXp0ZlhaamRJV0lmMnM1ZEl0d2pZS0Jnbzl5ZzVwSGd6SlhURWVHbFp1ZW5weVBtcEdRb0tPV2tZbVNwYVNucUtpbGVJMkZBQUFDSDVCQWtCQUFFQUxBQUFBQUFvQUNnQUFBS1ZqQitndStqRzRrT1JUVnJWaFJsc25uMmRKM1psZUZhcHRGcmIrQ1htTzlPb3plTDVWZlA5OUh2QVdocGlVZGN3a3BCSDM4MjVBd1lkVTh4VHFsTEdodENvc0FyS01wdmZhMW1NUmFlOVZ2V1pmZUIyWGZQa2VMbW0xOGxVY0JqK3A1ZG5OOGpYWjNZSUdFaFl1T1VuNDVhb0NEa3AxNmhsNUlqWUp2aldLY25vR1FwcXlQbHBPaHIzYUVsYXFycTU2QnE3VkFBQU93PT1cIik7XG5cdGhlaWdodDogMTAwJTtcblx0LW1zLWZpbHRlcjogXCJhbHBoYShvcGFjaXR5PTI1KVwiOyAvKiBzdXBwb3J0OiBJRTggKi9cblx0b3BhY2l0eTogMC4yNTtcbn1cbi51aS1wcm9ncmVzc2Jhci1pbmRldGVybWluYXRlIC51aS1wcm9ncmVzc2Jhci12YWx1ZSB7XG5cdGJhY2tncm91bmQtaW1hZ2U6IG5vbmU7XG59XG4udWktc2VsZWN0YWJsZSB7XG5cdC1tcy10b3VjaC1hY3Rpb246IG5vbmU7XG5cdHRvdWNoLWFjdGlvbjogbm9uZTtcbn1cbi51aS1zZWxlY3RhYmxlLWhlbHBlciB7XG5cdHBvc2l0aW9uOiBhYnNvbHV0ZTtcblx0ei1pbmRleDogMTAwO1xuXHRib3JkZXI6IDFweCBkb3R0ZWQgYmxhY2s7XG59XG4udWktc2VsZWN0bWVudS1tZW51IHtcblx0cGFkZGluZzogMDtcblx0bWFyZ2luOiAwO1xuXHRwb3NpdGlvbjogYWJzb2x1dGU7XG5cdHRvcDogMDtcblx0bGVmdDogMDtcblx0ZGlzcGxheTogbm9uZTtcbn1cbi51aS1zZWxlY3RtZW51LW1lbnUgLnVpLW1lbnUge1xuXHRvdmVyZmxvdzogYXV0bztcblx0b3ZlcmZsb3cteDogaGlkZGVuO1xuXHRwYWRkaW5nLWJvdHRvbTogMXB4O1xufVxuLnVpLXNlbGVjdG1lbnUtbWVudSAudWktbWVudSAudWktc2VsZWN0bWVudS1vcHRncm91cCB7XG5cdGZvbnQtc2l6ZTogMWVtO1xuXHRmb250LXdlaWdodDogYm9sZDtcblx0bGluZS1oZWlnaHQ6IDEuNTtcblx0cGFkZGluZzogMnB4IDAuNGVtO1xuXHRtYXJnaW46IDAuNWVtIDAgMCAwO1xuXHRoZWlnaHQ6IGF1dG87XG5cdGJvcmRlcjogMDtcbn1cbi51aS1zZWxlY3RtZW51LW9wZW4ge1xuXHRkaXNwbGF5OiBibG9jaztcbn1cbi51aS1zZWxlY3RtZW51LXRleHQge1xuXHRkaXNwbGF5OiBibG9jaztcblx0bWFyZ2luLXJpZ2h0OiAyMHB4O1xuXHRvdmVyZmxvdzogaGlkZGVuO1xuXHR0ZXh0LW92ZXJmbG93OiBlbGxpcHNpcztcbn1cbi51aS1zZWxlY3RtZW51LWJ1dHRvbi51aS1idXR0b24ge1xuXHR0ZXh0LWFsaWduOiBsZWZ0O1xuXHR3aGl0ZS1zcGFjZTogbm93cmFwO1xuXHR3aWR0aDogMTRlbTtcbn1cbi51aS1zZWxlY3RtZW51LWljb24udWktaWNvbiB7XG5cdGZsb2F0OiByaWdodDtcblx0bWFyZ2luLXRvcDogMDtcbn1cbi51aS1zbGlkZXIge1xuXHRwb3NpdGlvbjogcmVsYXRpdmU7XG5cdHRleHQtYWxpZ246IGxlZnQ7XG59XG4udWktc2xpZGVyIC51aS1zbGlkZXItaGFuZGxlIHtcblx0cG9zaXRpb246IGFic29sdXRlO1xuXHR6LWluZGV4OiAyO1xuXHR3aWR0aDogMS4yZW07XG5cdGhlaWdodDogMS4yZW07XG5cdGN1cnNvcjogcG9pbnRlcjtcblx0LW1zLXRvdWNoLWFjdGlvbjogbm9uZTtcblx0dG91Y2gtYWN0aW9uOiBub25lO1xufVxuLnVpLXNsaWRlciAudWktc2xpZGVyLXJhbmdlIHtcblx0cG9zaXRpb246IGFic29sdXRlO1xuXHR6LWluZGV4OiAxO1xuXHRmb250LXNpemU6IC43ZW07XG5cdGRpc3BsYXk6IGJsb2NrO1xuXHRib3JkZXI6IDA7XG5cdGJhY2tncm91bmQtcG9zaXRpb246IDAgMDtcbn1cblxuLyogc3VwcG9ydDogSUU4IC0gU2VlICM2NzI3ICovXG4udWktc2xpZGVyLnVpLXN0YXRlLWRpc2FibGVkIC51aS1zbGlkZXItaGFuZGxlLFxuLnVpLXNsaWRlci51aS1zdGF0ZS1kaXNhYmxlZCAudWktc2xpZGVyLXJhbmdlIHtcblx0ZmlsdGVyOiBpbmhlcml0O1xufVxuXG4udWktc2xpZGVyLWhvcml6b250YWwge1xuXHRoZWlnaHQ6IC44ZW07XG59XG4udWktc2xpZGVyLWhvcml6b250YWwgLnVpLXNsaWRlci1oYW5kbGUge1xuXHR0b3A6IC0uM2VtO1xuXHRtYXJnaW4tbGVmdDogLS42ZW07XG59XG4udWktc2xpZGVyLWhvcml6b250YWwgLnVpLXNsaWRlci1yYW5nZSB7XG5cdHRvcDogMDtcblx0aGVpZ2h0OiAxMDAlO1xufVxuLnVpLXNsaWRlci1ob3Jpem9udGFsIC51aS1zbGlkZXItcmFuZ2UtbWluIHtcblx0bGVmdDogMDtcbn1cbi51aS1zbGlkZXItaG9yaXpvbnRhbCAudWktc2xpZGVyLXJhbmdlLW1heCB7XG5cdHJpZ2h0OiAwO1xufVxuXG4udWktc2xpZGVyLXZlcnRpY2FsIHtcblx0d2lkdGg6IC44ZW07XG5cdGhlaWdodDogMTAwcHg7XG59XG4udWktc2xpZGVyLXZlcnRpY2FsIC51aS1zbGlkZXItaGFuZGxlIHtcblx0bGVmdDogLS4zZW07XG5cdG1hcmdpbi1sZWZ0OiAwO1xuXHRtYXJnaW4tYm90dG9tOiAtLjZlbTtcbn1cbi51aS1zbGlkZXItdmVydGljYWwgLnVpLXNsaWRlci1yYW5nZSB7XG5cdGxlZnQ6IDA7XG5cdHdpZHRoOiAxMDAlO1xufVxuLnVpLXNsaWRlci12ZXJ0aWNhbCAudWktc2xpZGVyLXJhbmdlLW1pbiB7XG5cdGJvdHRvbTogMDtcbn1cbi51aS1zbGlkZXItdmVydGljYWwgLnVpLXNsaWRlci1yYW5nZS1tYXgge1xuXHR0b3A6IDA7XG59XG4udWktc29ydGFibGUtaGFuZGxlIHtcblx0LW1zLXRvdWNoLWFjdGlvbjogbm9uZTtcblx0dG91Y2gtYWN0aW9uOiBub25lO1xufVxuLnVpLXNwaW5uZXIge1xuXHRwb3NpdGlvbjogcmVsYXRpdmU7XG5cdGRpc3BsYXk6IGlubGluZS1ibG9jaztcblx0b3ZlcmZsb3c6IGhpZGRlbjtcblx0cGFkZGluZzogMDtcblx0dmVydGljYWwtYWxpZ246IG1pZGRsZTtcbn1cbi51aS1zcGlubmVyLWlucHV0IHtcblx0Ym9yZGVyOiBub25lO1xuXHRiYWNrZ3JvdW5kOiBub25lO1xuXHRjb2xvcjogaW5oZXJpdDtcblx0cGFkZGluZzogLjIyMmVtIDA7XG5cdG1hcmdpbjogLjJlbSAwO1xuXHR2ZXJ0aWNhbC1hbGlnbjogbWlkZGxlO1xuXHRtYXJnaW4tbGVmdDogLjRlbTtcblx0bWFyZ2luLXJpZ2h0OiAyZW07XG59XG4udWktc3Bpbm5lci1idXR0b24ge1xuXHR3aWR0aDogMS42ZW07XG5cdGhlaWdodDogNTAlO1xuXHRmb250LXNpemU6IC41ZW07XG5cdHBhZGRpbmc6IDA7XG5cdG1hcmdpbjogMDtcblx0dGV4dC1hbGlnbjogY2VudGVyO1xuXHRwb3NpdGlvbjogYWJzb2x1dGU7XG5cdGN1cnNvcjogZGVmYXVsdDtcblx0ZGlzcGxheTogYmxvY2s7XG5cdG92ZXJmbG93OiBoaWRkZW47XG5cdHJpZ2h0OiAwO1xufVxuLyogbW9yZSBzcGVjaWZpY2l0eSByZXF1aXJlZCBoZXJlIHRvIG92ZXJyaWRlIGRlZmF1bHQgYm9yZGVycyAqL1xuLnVpLXNwaW5uZXIgYS51aS1zcGlubmVyLWJ1dHRvbiB7XG5cdGJvcmRlci10b3Atc3R5bGU6IG5vbmU7XG5cdGJvcmRlci1ib3R0b20tc3R5bGU6IG5vbmU7XG5cdGJvcmRlci1yaWdodC1zdHlsZTogbm9uZTtcbn1cbi51aS1zcGlubmVyLXVwIHtcblx0dG9wOiAwO1xufVxuLnVpLXNwaW5uZXItZG93biB7XG5cdGJvdHRvbTogMDtcbn1cbi51aS10YWJzIHtcblx0cG9zaXRpb246IHJlbGF0aXZlOy8qIHBvc2l0aW9uOiByZWxhdGl2ZSBwcmV2ZW50cyBJRSBzY3JvbGwgYnVnIChlbGVtZW50IHdpdGggcG9zaXRpb246IHJlbGF0aXZlIGluc2lkZSBjb250YWluZXIgd2l0aCBvdmVyZmxvdzogYXV0byBhcHBlYXIgYXMgXCJmaXhlZFwiKSAqL1xuXHRwYWRkaW5nOiAuMmVtO1xufVxuLnVpLXRhYnMgLnVpLXRhYnMtbmF2IHtcblx0bWFyZ2luOiAwO1xuXHRwYWRkaW5nOiAuMmVtIC4yZW0gMDtcbn1cbi51aS10YWJzIC51aS10YWJzLW5hdiBsaSB7XG5cdGxpc3Qtc3R5bGU6IG5vbmU7XG5cdGZsb2F0OiBsZWZ0O1xuXHRwb3NpdGlvbjogcmVsYXRpdmU7XG5cdHRvcDogMDtcblx0bWFyZ2luOiAxcHggLjJlbSAwIDA7XG5cdGJvcmRlci1ib3R0b20td2lkdGg6IDA7XG5cdHBhZGRpbmc6IDA7XG5cdHdoaXRlLXNwYWNlOiBub3dyYXA7XG59XG4udWktdGFicyAudWktdGFicy1uYXYgLnVpLXRhYnMtYW5jaG9yIHtcblx0ZmxvYXQ6IGxlZnQ7XG5cdHBhZGRpbmc6IC41ZW0gMWVtO1xuXHR0ZXh0LWRlY29yYXRpb246IG5vbmU7XG59XG4udWktdGFicyAudWktdGFicy1uYXYgbGkudWktdGFicy1hY3RpdmUge1xuXHRtYXJnaW4tYm90dG9tOiAtMXB4O1xuXHRwYWRkaW5nLWJvdHRvbTogMXB4O1xufVxuLnVpLXRhYnMgLnVpLXRhYnMtbmF2IGxpLnVpLXRhYnMtYWN0aXZlIC51aS10YWJzLWFuY2hvcixcbi51aS10YWJzIC51aS10YWJzLW5hdiBsaS51aS1zdGF0ZS1kaXNhYmxlZCAudWktdGFicy1hbmNob3IsXG4udWktdGFicyAudWktdGFicy1uYXYgbGkudWktdGFicy1sb2FkaW5nIC51aS10YWJzLWFuY2hvciB7XG5cdGN1cnNvcjogdGV4dDtcbn1cbi51aS10YWJzLWNvbGxhcHNpYmxlIC51aS10YWJzLW5hdiBsaS51aS10YWJzLWFjdGl2ZSAudWktdGFicy1hbmNob3Ige1xuXHRjdXJzb3I6IHBvaW50ZXI7XG59XG4udWktdGFicyAudWktdGFicy1wYW5lbCB7XG5cdGRpc3BsYXk6IGJsb2NrO1xuXHRib3JkZXItd2lkdGg6IDA7XG5cdHBhZGRpbmc6IDFlbSAxLjRlbTtcblx0YmFja2dyb3VuZDogbm9uZTtcbn1cbi51aS10b29sdGlwIHtcblx0cGFkZGluZzogOHB4O1xuXHRwb3NpdGlvbjogYWJzb2x1dGU7XG5cdHotaW5kZXg6IDk5OTk7XG5cdG1heC13aWR0aDogMzAwcHg7XG59XG5ib2R5IC51aS10b29sdGlwIHtcblx0Ym9yZGVyLXdpZHRoOiAycHg7XG59XG5cbi8qIENvbXBvbmVudCBjb250YWluZXJzXG4tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tKi9cbi51aS13aWRnZXQge1xuXHRmb250LWZhbWlseTogQXJpYWwsSGVsdmV0aWNhLHNhbnMtc2VyaWY7XG5cdGZvbnQtc2l6ZTogMWVtO1xufVxuLnVpLXdpZGdldCAudWktd2lkZ2V0IHtcblx0Zm9udC1zaXplOiAxZW07XG59XG4udWktd2lkZ2V0IGlucHV0LFxuLnVpLXdpZGdldCBzZWxlY3QsXG4udWktd2lkZ2V0IHRleHRhcmVhLFxuLnVpLXdpZGdldCBidXR0b24ge1xuXHRmb250LWZhbWlseTogQXJpYWwsSGVsdmV0aWNhLHNhbnMtc2VyaWY7XG5cdGZvbnQtc2l6ZTogMWVtO1xufVxuLnVpLXdpZGdldC51aS13aWRnZXQtY29udGVudCB7XG5cdGJvcmRlcjogMXB4IHNvbGlkICNjNWM1YzU7XG59XG4udWktd2lkZ2V0LWNvbnRlbnQge1xuXHRib3JkZXI6IDFweCBzb2xpZCAjZGRkZGRkO1xuXHRiYWNrZ3JvdW5kOiAjZmZmZmZmO1xuXHRjb2xvcjogIzMzMzMzMztcbn1cbi51aS13aWRnZXQtY29udGVudCBhIHtcblx0Y29sb3I6ICMzMzMzMzM7XG59XG4udWktd2lkZ2V0LWhlYWRlciB7XG5cdGJvcmRlcjogMXB4IHNvbGlkICNkZGRkZGQ7XG5cdGJhY2tncm91bmQ6ICNlOWU5ZTk7XG5cdGNvbG9yOiAjMzMzMzMzO1xuXHRmb250LXdlaWdodDogYm9sZDtcbn1cbi51aS13aWRnZXQtaGVhZGVyIGEge1xuXHRjb2xvcjogIzMzMzMzMztcbn1cblxuLyogSW50ZXJhY3Rpb24gc3RhdGVzXG4tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tKi9cbi51aS1zdGF0ZS1kZWZhdWx0LFxuLnVpLXdpZGdldC1jb250ZW50IC51aS1zdGF0ZS1kZWZhdWx0LFxuLnVpLXdpZGdldC1oZWFkZXIgLnVpLXN0YXRlLWRlZmF1bHQsXG4udWktYnV0dG9uLFxuXG4vKiBXZSB1c2UgaHRtbCBoZXJlIGJlY2F1c2Ugd2UgbmVlZCBhIGdyZWF0ZXIgc3BlY2lmaWNpdHkgdG8gbWFrZSBzdXJlIGRpc2FibGVkXG53b3JrcyBwcm9wZXJseSB3aGVuIGNsaWNrZWQgb3IgaG92ZXJlZCAqL1xuaHRtbCAudWktYnV0dG9uLnVpLXN0YXRlLWRpc2FibGVkOmhvdmVyLFxuaHRtbCAudWktYnV0dG9uLnVpLXN0YXRlLWRpc2FibGVkOmFjdGl2ZSB7XG5cdGJvcmRlcjogMXB4IHNvbGlkICNjNWM1YzU7XG5cdGJhY2tncm91bmQ6ICNmNmY2ZjY7XG5cdGZvbnQtd2VpZ2h0OiBub3JtYWw7XG5cdGNvbG9yOiAjNDU0NTQ1O1xufVxuLnVpLXN0YXRlLWRlZmF1bHQgYSxcbi51aS1zdGF0ZS1kZWZhdWx0IGE6bGluayxcbi51aS1zdGF0ZS1kZWZhdWx0IGE6dmlzaXRlZCxcbmEudWktYnV0dG9uLFxuYTpsaW5rLnVpLWJ1dHRvbixcbmE6dmlzaXRlZC51aS1idXR0b24sXG4udWktYnV0dG9uIHtcblx0Y29sb3I6ICM0NTQ1NDU7XG5cdHRleHQtZGVjb3JhdGlvbjogbm9uZTtcbn1cbi51aS1zdGF0ZS1ob3Zlcixcbi51aS13aWRnZXQtY29udGVudCAudWktc3RhdGUtaG92ZXIsXG4udWktd2lkZ2V0LWhlYWRlciAudWktc3RhdGUtaG92ZXIsXG4udWktc3RhdGUtZm9jdXMsXG4udWktd2lkZ2V0LWNvbnRlbnQgLnVpLXN0YXRlLWZvY3VzLFxuLnVpLXdpZGdldC1oZWFkZXIgLnVpLXN0YXRlLWZvY3VzLFxuLnVpLWJ1dHRvbjpob3Zlcixcbi51aS1idXR0b246Zm9jdXMge1xuXHRib3JkZXI6IDFweCBzb2xpZCAjY2NjY2NjO1xuXHRiYWNrZ3JvdW5kOiAjZWRlZGVkO1xuXHRmb250LXdlaWdodDogbm9ybWFsO1xuXHRjb2xvcjogIzJiMmIyYjtcbn1cbi51aS1zdGF0ZS1ob3ZlciBhLFxuLnVpLXN0YXRlLWhvdmVyIGE6aG92ZXIsXG4udWktc3RhdGUtaG92ZXIgYTpsaW5rLFxuLnVpLXN0YXRlLWhvdmVyIGE6dmlzaXRlZCxcbi51aS1zdGF0ZS1mb2N1cyBhLFxuLnVpLXN0YXRlLWZvY3VzIGE6aG92ZXIsXG4udWktc3RhdGUtZm9jdXMgYTpsaW5rLFxuLnVpLXN0YXRlLWZvY3VzIGE6dmlzaXRlZCxcbmEudWktYnV0dG9uOmhvdmVyLFxuYS51aS1idXR0b246Zm9jdXMge1xuXHRjb2xvcjogIzJiMmIyYjtcblx0dGV4dC1kZWNvcmF0aW9uOiBub25lO1xufVxuXG4udWktdmlzdWFsLWZvY3VzIHtcblx0Ym94LXNoYWRvdzogMCAwIDNweCAxcHggcmdiKDk0LCAxNTgsIDIxNCk7XG59XG4udWktc3RhdGUtYWN0aXZlLFxuLnVpLXdpZGdldC1jb250ZW50IC51aS1zdGF0ZS1hY3RpdmUsXG4udWktd2lkZ2V0LWhlYWRlciAudWktc3RhdGUtYWN0aXZlLFxuYS51aS1idXR0b246YWN0aXZlLFxuLnVpLWJ1dHRvbjphY3RpdmUsXG4udWktYnV0dG9uLnVpLXN0YXRlLWFjdGl2ZTpob3ZlciB7XG5cdGJvcmRlcjogMXB4IHNvbGlkICMwMDNlZmY7XG5cdGJhY2tncm91bmQ6ICMwMDdmZmY7XG5cdGZvbnQtd2VpZ2h0OiBub3JtYWw7XG5cdGNvbG9yOiAjZmZmZmZmO1xufVxuLnVpLWljb24tYmFja2dyb3VuZCxcbi51aS1zdGF0ZS1hY3RpdmUgLnVpLWljb24tYmFja2dyb3VuZCB7XG5cdGJvcmRlcjogIzAwM2VmZjtcblx0YmFja2dyb3VuZC1jb2xvcjogI2ZmZmZmZjtcbn1cbi51aS1zdGF0ZS1hY3RpdmUgYSxcbi51aS1zdGF0ZS1hY3RpdmUgYTpsaW5rLFxuLnVpLXN0YXRlLWFjdGl2ZSBhOnZpc2l0ZWQge1xuXHRjb2xvcjogI2ZmZmZmZjtcblx0dGV4dC1kZWNvcmF0aW9uOiBub25lO1xufVxuXG4vKiBJbnRlcmFjdGlvbiBDdWVzXG4tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tKi9cbi51aS1zdGF0ZS1oaWdobGlnaHQsXG4udWktd2lkZ2V0LWNvbnRlbnQgLnVpLXN0YXRlLWhpZ2hsaWdodCxcbi51aS13aWRnZXQtaGVhZGVyIC51aS1zdGF0ZS1oaWdobGlnaHQge1xuXHRib3JkZXI6IDFweCBzb2xpZCAjZGFkNTVlO1xuXHRiYWNrZ3JvdW5kOiAjZmZmYTkwO1xuXHRjb2xvcjogIzc3NzYyMDtcbn1cbi51aS1zdGF0ZS1jaGVja2VkIHtcblx0Ym9yZGVyOiAxcHggc29saWQgI2RhZDU1ZTtcblx0YmFja2dyb3VuZDogI2ZmZmE5MDtcbn1cbi51aS1zdGF0ZS1oaWdobGlnaHQgYSxcbi51aS13aWRnZXQtY29udGVudCAudWktc3RhdGUtaGlnaGxpZ2h0IGEsXG4udWktd2lkZ2V0LWhlYWRlciAudWktc3RhdGUtaGlnaGxpZ2h0IGEge1xuXHRjb2xvcjogIzc3NzYyMDtcbn1cbi51aS1zdGF0ZS1lcnJvcixcbi51aS13aWRnZXQtY29udGVudCAudWktc3RhdGUtZXJyb3IsXG4udWktd2lkZ2V0LWhlYWRlciAudWktc3RhdGUtZXJyb3Ige1xuXHRib3JkZXI6IDFweCBzb2xpZCAjZjFhODk5O1xuXHRiYWNrZ3JvdW5kOiAjZmRkZmRmO1xuXHRjb2xvcjogIzVmM2YzZjtcbn1cbi51aS1zdGF0ZS1lcnJvciBhLFxuLnVpLXdpZGdldC1jb250ZW50IC51aS1zdGF0ZS1lcnJvciBhLFxuLnVpLXdpZGdldC1oZWFkZXIgLnVpLXN0YXRlLWVycm9yIGEge1xuXHRjb2xvcjogIzVmM2YzZjtcbn1cbi51aS1zdGF0ZS1lcnJvci10ZXh0LFxuLnVpLXdpZGdldC1jb250ZW50IC51aS1zdGF0ZS1lcnJvci10ZXh0LFxuLnVpLXdpZGdldC1oZWFkZXIgLnVpLXN0YXRlLWVycm9yLXRleHQge1xuXHRjb2xvcjogIzVmM2YzZjtcbn1cbi51aS1wcmlvcml0eS1wcmltYXJ5LFxuLnVpLXdpZGdldC1jb250ZW50IC51aS1wcmlvcml0eS1wcmltYXJ5LFxuLnVpLXdpZGdldC1oZWFkZXIgLnVpLXByaW9yaXR5LXByaW1hcnkge1xuXHRmb250LXdlaWdodDogYm9sZDtcbn1cbi51aS1wcmlvcml0eS1zZWNvbmRhcnksXG4udWktd2lkZ2V0LWNvbnRlbnQgLnVpLXByaW9yaXR5LXNlY29uZGFyeSxcbi51aS13aWRnZXQtaGVhZGVyIC51aS1wcmlvcml0eS1zZWNvbmRhcnkge1xuXHRvcGFjaXR5OiAuNztcblx0LW1zLWZpbHRlcjogXCJhbHBoYShvcGFjaXR5PTcwKVwiOyAvKiBzdXBwb3J0OiBJRTggKi9cblx0Zm9udC13ZWlnaHQ6IG5vcm1hbDtcbn1cbi51aS1zdGF0ZS1kaXNhYmxlZCxcbi51aS13aWRnZXQtY29udGVudCAudWktc3RhdGUtZGlzYWJsZWQsXG4udWktd2lkZ2V0LWhlYWRlciAudWktc3RhdGUtZGlzYWJsZWQge1xuXHRvcGFjaXR5OiAuMzU7XG5cdC1tcy1maWx0ZXI6IFwiYWxwaGEob3BhY2l0eT0zNSlcIjsgLyogc3VwcG9ydDogSUU4ICovXG5cdGJhY2tncm91bmQtaW1hZ2U6IG5vbmU7XG59XG4udWktc3RhdGUtZGlzYWJsZWQgLnVpLWljb24ge1xuXHQtbXMtZmlsdGVyOiBcImFscGhhKG9wYWNpdHk9MzUpXCI7IC8qIHN1cHBvcnQ6IElFOCAtIFNlZSAjNjA1OSAqL1xufVxuXG4vKiBJY29uc1xuLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLSovXG5cbi8qIHN0YXRlcyBhbmQgaW1hZ2VzICovXG4udWktaWNvbiB7XG5cdHdpZHRoOiAxNnB4O1xuXHRoZWlnaHQ6IDE2cHg7XG59XG4udWktaWNvbixcbi51aS13aWRnZXQtY29udGVudCAudWktaWNvbiB7XG5cdGJhY2tncm91bmQtaW1hZ2U6IHVybChcImltYWdlcy91aS1pY29uc180NDQ0NDRfMjU2eDI0MC5wbmdcIik7XG59XG4udWktd2lkZ2V0LWhlYWRlciAudWktaWNvbiB7XG5cdGJhY2tncm91bmQtaW1hZ2U6IHVybChcImltYWdlcy91aS1pY29uc180NDQ0NDRfMjU2eDI0MC5wbmdcIik7XG59XG4udWktc3RhdGUtaG92ZXIgLnVpLWljb24sXG4udWktc3RhdGUtZm9jdXMgLnVpLWljb24sXG4udWktYnV0dG9uOmhvdmVyIC51aS1pY29uLFxuLnVpLWJ1dHRvbjpmb2N1cyAudWktaWNvbiB7XG5cdGJhY2tncm91bmQtaW1hZ2U6IHVybChcImltYWdlcy91aS1pY29uc181NTU1NTVfMjU2eDI0MC5wbmdcIik7XG59XG4udWktc3RhdGUtYWN0aXZlIC51aS1pY29uLFxuLnVpLWJ1dHRvbjphY3RpdmUgLnVpLWljb24ge1xuXHRiYWNrZ3JvdW5kLWltYWdlOiB1cmwoXCJpbWFnZXMvdWktaWNvbnNfZmZmZmZmXzI1NngyNDAucG5nXCIpO1xufVxuLnVpLXN0YXRlLWhpZ2hsaWdodCAudWktaWNvbixcbi51aS1idXR0b24gLnVpLXN0YXRlLWhpZ2hsaWdodC51aS1pY29uIHtcblx0YmFja2dyb3VuZC1pbWFnZTogdXJsKFwiaW1hZ2VzL3VpLWljb25zXzc3NzYyMF8yNTZ4MjQwLnBuZ1wiKTtcbn1cbi51aS1zdGF0ZS1lcnJvciAudWktaWNvbixcbi51aS1zdGF0ZS1lcnJvci10ZXh0IC51aS1pY29uIHtcblx0YmFja2dyb3VuZC1pbWFnZTogdXJsKFwiaW1hZ2VzL3VpLWljb25zX2NjMDAwMF8yNTZ4MjQwLnBuZ1wiKTtcbn1cbi51aS1idXR0b24gLnVpLWljb24ge1xuXHRiYWNrZ3JvdW5kLWltYWdlOiB1cmwoXCJpbWFnZXMvdWktaWNvbnNfNzc3Nzc3XzI1NngyNDAucG5nXCIpO1xufVxuXG4vKiBwb3NpdGlvbmluZyAqL1xuLyogVGhyZWUgY2xhc3NlcyBuZWVkZWQgdG8gb3ZlcnJpZGUgYC51aS1idXR0b246aG92ZXIgLnVpLWljb25gICovXG4udWktaWNvbi1ibGFuay51aS1pY29uLWJsYW5rLnVpLWljb24tYmxhbmsge1xuXHRiYWNrZ3JvdW5kLWltYWdlOiBub25lO1xufVxuLnVpLWljb24tY2FyZXQtMS1uIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogMCAwOyB9XG4udWktaWNvbi1jYXJldC0xLW5lIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTE2cHggMDsgfVxuLnVpLWljb24tY2FyZXQtMS1lIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTMycHggMDsgfVxuLnVpLWljb24tY2FyZXQtMS1zZSB7IGJhY2tncm91bmQtcG9zaXRpb246IC00OHB4IDA7IH1cbi51aS1pY29uLWNhcmV0LTEtcyB7IGJhY2tncm91bmQtcG9zaXRpb246IC02NXB4IDA7IH1cbi51aS1pY29uLWNhcmV0LTEtc3cgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtODBweCAwOyB9XG4udWktaWNvbi1jYXJldC0xLXcgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtOTZweCAwOyB9XG4udWktaWNvbi1jYXJldC0xLW53IHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTExMnB4IDA7IH1cbi51aS1pY29uLWNhcmV0LTItbi1zIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTEyOHB4IDA7IH1cbi51aS1pY29uLWNhcmV0LTItZS13IHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTE0NHB4IDA7IH1cbi51aS1pY29uLXRyaWFuZ2xlLTEtbiB7IGJhY2tncm91bmQtcG9zaXRpb246IDAgLTE2cHg7IH1cbi51aS1pY29uLXRyaWFuZ2xlLTEtbmUgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtMTZweCAtMTZweDsgfVxuLnVpLWljb24tdHJpYW5nbGUtMS1lIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTMycHggLTE2cHg7IH1cbi51aS1pY29uLXRyaWFuZ2xlLTEtc2UgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtNDhweCAtMTZweDsgfVxuLnVpLWljb24tdHJpYW5nbGUtMS1zIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTY1cHggLTE2cHg7IH1cbi51aS1pY29uLXRyaWFuZ2xlLTEtc3cgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtODBweCAtMTZweDsgfVxuLnVpLWljb24tdHJpYW5nbGUtMS13IHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTk2cHggLTE2cHg7IH1cbi51aS1pY29uLXRyaWFuZ2xlLTEtbncgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtMTEycHggLTE2cHg7IH1cbi51aS1pY29uLXRyaWFuZ2xlLTItbi1zIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTEyOHB4IC0xNnB4OyB9XG4udWktaWNvbi10cmlhbmdsZS0yLWUtdyB7IGJhY2tncm91bmQtcG9zaXRpb246IC0xNDRweCAtMTZweDsgfVxuLnVpLWljb24tYXJyb3ctMS1uIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogMCAtMzJweDsgfVxuLnVpLWljb24tYXJyb3ctMS1uZSB7IGJhY2tncm91bmQtcG9zaXRpb246IC0xNnB4IC0zMnB4OyB9XG4udWktaWNvbi1hcnJvdy0xLWUgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtMzJweCAtMzJweDsgfVxuLnVpLWljb24tYXJyb3ctMS1zZSB7IGJhY2tncm91bmQtcG9zaXRpb246IC00OHB4IC0zMnB4OyB9XG4udWktaWNvbi1hcnJvdy0xLXMgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtNjVweCAtMzJweDsgfVxuLnVpLWljb24tYXJyb3ctMS1zdyB7IGJhY2tncm91bmQtcG9zaXRpb246IC04MHB4IC0zMnB4OyB9XG4udWktaWNvbi1hcnJvdy0xLXcgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtOTZweCAtMzJweDsgfVxuLnVpLWljb24tYXJyb3ctMS1udyB7IGJhY2tncm91bmQtcG9zaXRpb246IC0xMTJweCAtMzJweDsgfVxuLnVpLWljb24tYXJyb3ctMi1uLXMgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtMTI4cHggLTMycHg7IH1cbi51aS1pY29uLWFycm93LTItbmUtc3cgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtMTQ0cHggLTMycHg7IH1cbi51aS1pY29uLWFycm93LTItZS13IHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTE2MHB4IC0zMnB4OyB9XG4udWktaWNvbi1hcnJvdy0yLXNlLW53IHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTE3NnB4IC0zMnB4OyB9XG4udWktaWNvbi1hcnJvd3N0b3AtMS1uIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTE5MnB4IC0zMnB4OyB9XG4udWktaWNvbi1hcnJvd3N0b3AtMS1lIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTIwOHB4IC0zMnB4OyB9XG4udWktaWNvbi1hcnJvd3N0b3AtMS1zIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTIyNHB4IC0zMnB4OyB9XG4udWktaWNvbi1hcnJvd3N0b3AtMS13IHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTI0MHB4IC0zMnB4OyB9XG4udWktaWNvbi1hcnJvd3RoaWNrLTEtbiB7IGJhY2tncm91bmQtcG9zaXRpb246IDFweCAtNDhweDsgfVxuLnVpLWljb24tYXJyb3d0aGljay0xLW5lIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTE2cHggLTQ4cHg7IH1cbi51aS1pY29uLWFycm93dGhpY2stMS1lIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTMycHggLTQ4cHg7IH1cbi51aS1pY29uLWFycm93dGhpY2stMS1zZSB7IGJhY2tncm91bmQtcG9zaXRpb246IC00OHB4IC00OHB4OyB9XG4udWktaWNvbi1hcnJvd3RoaWNrLTEtcyB7IGJhY2tncm91bmQtcG9zaXRpb246IC02NHB4IC00OHB4OyB9XG4udWktaWNvbi1hcnJvd3RoaWNrLTEtc3cgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtODBweCAtNDhweDsgfVxuLnVpLWljb24tYXJyb3d0aGljay0xLXcgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtOTZweCAtNDhweDsgfVxuLnVpLWljb24tYXJyb3d0aGljay0xLW53IHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTExMnB4IC00OHB4OyB9XG4udWktaWNvbi1hcnJvd3RoaWNrLTItbi1zIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTEyOHB4IC00OHB4OyB9XG4udWktaWNvbi1hcnJvd3RoaWNrLTItbmUtc3cgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtMTQ0cHggLTQ4cHg7IH1cbi51aS1pY29uLWFycm93dGhpY2stMi1lLXcgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtMTYwcHggLTQ4cHg7IH1cbi51aS1pY29uLWFycm93dGhpY2stMi1zZS1udyB7IGJhY2tncm91bmQtcG9zaXRpb246IC0xNzZweCAtNDhweDsgfVxuLnVpLWljb24tYXJyb3d0aGlja3N0b3AtMS1uIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTE5MnB4IC00OHB4OyB9XG4udWktaWNvbi1hcnJvd3RoaWNrc3RvcC0xLWUgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtMjA4cHggLTQ4cHg7IH1cbi51aS1pY29uLWFycm93dGhpY2tzdG9wLTEtcyB7IGJhY2tncm91bmQtcG9zaXRpb246IC0yMjRweCAtNDhweDsgfVxuLnVpLWljb24tYXJyb3d0aGlja3N0b3AtMS13IHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTI0MHB4IC00OHB4OyB9XG4udWktaWNvbi1hcnJvd3JldHVybnRoaWNrLTEtdyB7IGJhY2tncm91bmQtcG9zaXRpb246IDAgLTY0cHg7IH1cbi51aS1pY29uLWFycm93cmV0dXJudGhpY2stMS1uIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTE2cHggLTY0cHg7IH1cbi51aS1pY29uLWFycm93cmV0dXJudGhpY2stMS1lIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTMycHggLTY0cHg7IH1cbi51aS1pY29uLWFycm93cmV0dXJudGhpY2stMS1zIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTQ4cHggLTY0cHg7IH1cbi51aS1pY29uLWFycm93cmV0dXJuLTEtdyB7IGJhY2tncm91bmQtcG9zaXRpb246IC02NHB4IC02NHB4OyB9XG4udWktaWNvbi1hcnJvd3JldHVybi0xLW4geyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtODBweCAtNjRweDsgfVxuLnVpLWljb24tYXJyb3dyZXR1cm4tMS1lIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTk2cHggLTY0cHg7IH1cbi51aS1pY29uLWFycm93cmV0dXJuLTEtcyB7IGJhY2tncm91bmQtcG9zaXRpb246IC0xMTJweCAtNjRweDsgfVxuLnVpLWljb24tYXJyb3dyZWZyZXNoLTEtdyB7IGJhY2tncm91bmQtcG9zaXRpb246IC0xMjhweCAtNjRweDsgfVxuLnVpLWljb24tYXJyb3dyZWZyZXNoLTEtbiB7IGJhY2tncm91bmQtcG9zaXRpb246IC0xNDRweCAtNjRweDsgfVxuLnVpLWljb24tYXJyb3dyZWZyZXNoLTEtZSB7IGJhY2tncm91bmQtcG9zaXRpb246IC0xNjBweCAtNjRweDsgfVxuLnVpLWljb24tYXJyb3dyZWZyZXNoLTEtcyB7IGJhY2tncm91bmQtcG9zaXRpb246IC0xNzZweCAtNjRweDsgfVxuLnVpLWljb24tYXJyb3ctNCB7IGJhY2tncm91bmQtcG9zaXRpb246IDAgLTgwcHg7IH1cbi51aS1pY29uLWFycm93LTQtZGlhZyB7IGJhY2tncm91bmQtcG9zaXRpb246IC0xNnB4IC04MHB4OyB9XG4udWktaWNvbi1leHRsaW5rIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTMycHggLTgwcHg7IH1cbi51aS1pY29uLW5ld3dpbiB7IGJhY2tncm91bmQtcG9zaXRpb246IC00OHB4IC04MHB4OyB9XG4udWktaWNvbi1yZWZyZXNoIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTY0cHggLTgwcHg7IH1cbi51aS1pY29uLXNodWZmbGUgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtODBweCAtODBweDsgfVxuLnVpLWljb24tdHJhbnNmZXItZS13IHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTk2cHggLTgwcHg7IH1cbi51aS1pY29uLXRyYW5zZmVydGhpY2stZS13IHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTExMnB4IC04MHB4OyB9XG4udWktaWNvbi1mb2xkZXItY29sbGFwc2VkIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogMCAtOTZweDsgfVxuLnVpLWljb24tZm9sZGVyLW9wZW4geyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtMTZweCAtOTZweDsgfVxuLnVpLWljb24tZG9jdW1lbnQgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtMzJweCAtOTZweDsgfVxuLnVpLWljb24tZG9jdW1lbnQtYiB7IGJhY2tncm91bmQtcG9zaXRpb246IC00OHB4IC05NnB4OyB9XG4udWktaWNvbi1ub3RlIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTY0cHggLTk2cHg7IH1cbi51aS1pY29uLW1haWwtY2xvc2VkIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTgwcHggLTk2cHg7IH1cbi51aS1pY29uLW1haWwtb3BlbiB7IGJhY2tncm91bmQtcG9zaXRpb246IC05NnB4IC05NnB4OyB9XG4udWktaWNvbi1zdWl0Y2FzZSB7IGJhY2tncm91bmQtcG9zaXRpb246IC0xMTJweCAtOTZweDsgfVxuLnVpLWljb24tY29tbWVudCB7IGJhY2tncm91bmQtcG9zaXRpb246IC0xMjhweCAtOTZweDsgfVxuLnVpLWljb24tcGVyc29uIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTE0NHB4IC05NnB4OyB9XG4udWktaWNvbi1wcmludCB7IGJhY2tncm91bmQtcG9zaXRpb246IC0xNjBweCAtOTZweDsgfVxuLnVpLWljb24tdHJhc2ggeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtMTc2cHggLTk2cHg7IH1cbi51aS1pY29uLWxvY2tlZCB7IGJhY2tncm91bmQtcG9zaXRpb246IC0xOTJweCAtOTZweDsgfVxuLnVpLWljb24tdW5sb2NrZWQgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtMjA4cHggLTk2cHg7IH1cbi51aS1pY29uLWJvb2ttYXJrIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTIyNHB4IC05NnB4OyB9XG4udWktaWNvbi10YWcgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtMjQwcHggLTk2cHg7IH1cbi51aS1pY29uLWhvbWUgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAwIC0xMTJweDsgfVxuLnVpLWljb24tZmxhZyB7IGJhY2tncm91bmQtcG9zaXRpb246IC0xNnB4IC0xMTJweDsgfVxuLnVpLWljb24tY2FsZW5kYXIgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtMzJweCAtMTEycHg7IH1cbi51aS1pY29uLWNhcnQgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtNDhweCAtMTEycHg7IH1cbi51aS1pY29uLXBlbmNpbCB7IGJhY2tncm91bmQtcG9zaXRpb246IC02NHB4IC0xMTJweDsgfVxuLnVpLWljb24tY2xvY2sgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtODBweCAtMTEycHg7IH1cbi51aS1pY29uLWRpc2sgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtOTZweCAtMTEycHg7IH1cbi51aS1pY29uLWNhbGN1bGF0b3IgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtMTEycHggLTExMnB4OyB9XG4udWktaWNvbi16b29taW4geyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtMTI4cHggLTExMnB4OyB9XG4udWktaWNvbi16b29tb3V0IHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTE0NHB4IC0xMTJweDsgfVxuLnVpLWljb24tc2VhcmNoIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTE2MHB4IC0xMTJweDsgfVxuLnVpLWljb24td3JlbmNoIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTE3NnB4IC0xMTJweDsgfVxuLnVpLWljb24tZ2VhciB7IGJhY2tncm91bmQtcG9zaXRpb246IC0xOTJweCAtMTEycHg7IH1cbi51aS1pY29uLWhlYXJ0IHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTIwOHB4IC0xMTJweDsgfVxuLnVpLWljb24tc3RhciB7IGJhY2tncm91bmQtcG9zaXRpb246IC0yMjRweCAtMTEycHg7IH1cbi51aS1pY29uLWxpbmsgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtMjQwcHggLTExMnB4OyB9XG4udWktaWNvbi1jYW5jZWwgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAwIC0xMjhweDsgfVxuLnVpLWljb24tcGx1cyB7IGJhY2tncm91bmQtcG9zaXRpb246IC0xNnB4IC0xMjhweDsgfVxuLnVpLWljb24tcGx1c3RoaWNrIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTMycHggLTEyOHB4OyB9XG4udWktaWNvbi1taW51cyB7IGJhY2tncm91bmQtcG9zaXRpb246IC00OHB4IC0xMjhweDsgfVxuLnVpLWljb24tbWludXN0aGljayB7IGJhY2tncm91bmQtcG9zaXRpb246IC02NHB4IC0xMjhweDsgfVxuLnVpLWljb24tY2xvc2UgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtODBweCAtMTI4cHg7IH1cbi51aS1pY29uLWNsb3NldGhpY2sgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtOTZweCAtMTI4cHg7IH1cbi51aS1pY29uLWtleSB7IGJhY2tncm91bmQtcG9zaXRpb246IC0xMTJweCAtMTI4cHg7IH1cbi51aS1pY29uLWxpZ2h0YnVsYiB7IGJhY2tncm91bmQtcG9zaXRpb246IC0xMjhweCAtMTI4cHg7IH1cbi51aS1pY29uLXNjaXNzb3JzIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTE0NHB4IC0xMjhweDsgfVxuLnVpLWljb24tY2xpcGJvYXJkIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTE2MHB4IC0xMjhweDsgfVxuLnVpLWljb24tY29weSB7IGJhY2tncm91bmQtcG9zaXRpb246IC0xNzZweCAtMTI4cHg7IH1cbi51aS1pY29uLWNvbnRhY3QgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtMTkycHggLTEyOHB4OyB9XG4udWktaWNvbi1pbWFnZSB7IGJhY2tncm91bmQtcG9zaXRpb246IC0yMDhweCAtMTI4cHg7IH1cbi51aS1pY29uLXZpZGVvIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTIyNHB4IC0xMjhweDsgfVxuLnVpLWljb24tc2NyaXB0IHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTI0MHB4IC0xMjhweDsgfVxuLnVpLWljb24tYWxlcnQgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAwIC0xNDRweDsgfVxuLnVpLWljb24taW5mbyB7IGJhY2tncm91bmQtcG9zaXRpb246IC0xNnB4IC0xNDRweDsgfVxuLnVpLWljb24tbm90aWNlIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTMycHggLTE0NHB4OyB9XG4udWktaWNvbi1oZWxwIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTQ4cHggLTE0NHB4OyB9XG4udWktaWNvbi1jaGVjayB7IGJhY2tncm91bmQtcG9zaXRpb246IC02NHB4IC0xNDRweDsgfVxuLnVpLWljb24tYnVsbGV0IHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTgwcHggLTE0NHB4OyB9XG4udWktaWNvbi1yYWRpby1vbiB7IGJhY2tncm91bmQtcG9zaXRpb246IC05NnB4IC0xNDRweDsgfVxuLnVpLWljb24tcmFkaW8tb2ZmIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTExMnB4IC0xNDRweDsgfVxuLnVpLWljb24tcGluLXcgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtMTI4cHggLTE0NHB4OyB9XG4udWktaWNvbi1waW4tcyB7IGJhY2tncm91bmQtcG9zaXRpb246IC0xNDRweCAtMTQ0cHg7IH1cbi51aS1pY29uLXBsYXkgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAwIC0xNjBweDsgfVxuLnVpLWljb24tcGF1c2UgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtMTZweCAtMTYwcHg7IH1cbi51aS1pY29uLXNlZWstbmV4dCB7IGJhY2tncm91bmQtcG9zaXRpb246IC0zMnB4IC0xNjBweDsgfVxuLnVpLWljb24tc2Vlay1wcmV2IHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTQ4cHggLTE2MHB4OyB9XG4udWktaWNvbi1zZWVrLWVuZCB7IGJhY2tncm91bmQtcG9zaXRpb246IC02NHB4IC0xNjBweDsgfVxuLnVpLWljb24tc2Vlay1zdGFydCB7IGJhY2tncm91bmQtcG9zaXRpb246IC04MHB4IC0xNjBweDsgfVxuLyogdWktaWNvbi1zZWVrLWZpcnN0IGlzIGRlcHJlY2F0ZWQsIHVzZSB1aS1pY29uLXNlZWstc3RhcnQgaW5zdGVhZCAqL1xuLnVpLWljb24tc2Vlay1maXJzdCB7IGJhY2tncm91bmQtcG9zaXRpb246IC04MHB4IC0xNjBweDsgfVxuLnVpLWljb24tc3RvcCB7IGJhY2tncm91bmQtcG9zaXRpb246IC05NnB4IC0xNjBweDsgfVxuLnVpLWljb24tZWplY3QgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtMTEycHggLTE2MHB4OyB9XG4udWktaWNvbi12b2x1bWUtb2ZmIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTEyOHB4IC0xNjBweDsgfVxuLnVpLWljb24tdm9sdW1lLW9uIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTE0NHB4IC0xNjBweDsgfVxuLnVpLWljb24tcG93ZXIgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAwIC0xNzZweDsgfVxuLnVpLWljb24tc2lnbmFsLWRpYWcgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtMTZweCAtMTc2cHg7IH1cbi51aS1pY29uLXNpZ25hbCB7IGJhY2tncm91bmQtcG9zaXRpb246IC0zMnB4IC0xNzZweDsgfVxuLnVpLWljb24tYmF0dGVyeS0wIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTQ4cHggLTE3NnB4OyB9XG4udWktaWNvbi1iYXR0ZXJ5LTEgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtNjRweCAtMTc2cHg7IH1cbi51aS1pY29uLWJhdHRlcnktMiB7IGJhY2tncm91bmQtcG9zaXRpb246IC04MHB4IC0xNzZweDsgfVxuLnVpLWljb24tYmF0dGVyeS0zIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTk2cHggLTE3NnB4OyB9XG4udWktaWNvbi1jaXJjbGUtcGx1cyB7IGJhY2tncm91bmQtcG9zaXRpb246IDAgLTE5MnB4OyB9XG4udWktaWNvbi1jaXJjbGUtbWludXMgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtMTZweCAtMTkycHg7IH1cbi51aS1pY29uLWNpcmNsZS1jbG9zZSB7IGJhY2tncm91bmQtcG9zaXRpb246IC0zMnB4IC0xOTJweDsgfVxuLnVpLWljb24tY2lyY2xlLXRyaWFuZ2xlLWUgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtNDhweCAtMTkycHg7IH1cbi51aS1pY29uLWNpcmNsZS10cmlhbmdsZS1zIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTY0cHggLTE5MnB4OyB9XG4udWktaWNvbi1jaXJjbGUtdHJpYW5nbGUtdyB7IGJhY2tncm91bmQtcG9zaXRpb246IC04MHB4IC0xOTJweDsgfVxuLnVpLWljb24tY2lyY2xlLXRyaWFuZ2xlLW4geyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtOTZweCAtMTkycHg7IH1cbi51aS1pY29uLWNpcmNsZS1hcnJvdy1lIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTExMnB4IC0xOTJweDsgfVxuLnVpLWljb24tY2lyY2xlLWFycm93LXMgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtMTI4cHggLTE5MnB4OyB9XG4udWktaWNvbi1jaXJjbGUtYXJyb3ctdyB7IGJhY2tncm91bmQtcG9zaXRpb246IC0xNDRweCAtMTkycHg7IH1cbi51aS1pY29uLWNpcmNsZS1hcnJvdy1uIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTE2MHB4IC0xOTJweDsgfVxuLnVpLWljb24tY2lyY2xlLXpvb21pbiB7IGJhY2tncm91bmQtcG9zaXRpb246IC0xNzZweCAtMTkycHg7IH1cbi51aS1pY29uLWNpcmNsZS16b29tb3V0IHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTE5MnB4IC0xOTJweDsgfVxuLnVpLWljb24tY2lyY2xlLWNoZWNrIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTIwOHB4IC0xOTJweDsgfVxuLnVpLWljb24tY2lyY2xlc21hbGwtcGx1cyB7IGJhY2tncm91bmQtcG9zaXRpb246IDAgLTIwOHB4OyB9XG4udWktaWNvbi1jaXJjbGVzbWFsbC1taW51cyB7IGJhY2tncm91bmQtcG9zaXRpb246IC0xNnB4IC0yMDhweDsgfVxuLnVpLWljb24tY2lyY2xlc21hbGwtY2xvc2UgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtMzJweCAtMjA4cHg7IH1cbi51aS1pY29uLXNxdWFyZXNtYWxsLXBsdXMgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtNDhweCAtMjA4cHg7IH1cbi51aS1pY29uLXNxdWFyZXNtYWxsLW1pbnVzIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTY0cHggLTIwOHB4OyB9XG4udWktaWNvbi1zcXVhcmVzbWFsbC1jbG9zZSB7IGJhY2tncm91bmQtcG9zaXRpb246IC04MHB4IC0yMDhweDsgfVxuLnVpLWljb24tZ3JpcC1kb3R0ZWQtdmVydGljYWwgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAwIC0yMjRweDsgfVxuLnVpLWljb24tZ3JpcC1kb3R0ZWQtaG9yaXpvbnRhbCB7IGJhY2tncm91bmQtcG9zaXRpb246IC0xNnB4IC0yMjRweDsgfVxuLnVpLWljb24tZ3JpcC1zb2xpZC12ZXJ0aWNhbCB7IGJhY2tncm91bmQtcG9zaXRpb246IC0zMnB4IC0yMjRweDsgfVxuLnVpLWljb24tZ3JpcC1zb2xpZC1ob3Jpem9udGFsIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTQ4cHggLTIyNHB4OyB9XG4udWktaWNvbi1ncmlwc21hbGwtZGlhZ29uYWwtc2UgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtNjRweCAtMjI0cHg7IH1cbi51aS1pY29uLWdyaXAtZGlhZ29uYWwtc2UgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtODBweCAtMjI0cHg7IH1cblxuXG4vKiBNaXNjIHZpc3VhbHNcbi0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0qL1xuXG4vKiBDb3JuZXIgcmFkaXVzICovXG4udWktY29ybmVyLWFsbCxcbi51aS1jb3JuZXItdG9wLFxuLnVpLWNvcm5lci1sZWZ0LFxuLnVpLWNvcm5lci10bCB7XG5cdGJvcmRlci10b3AtbGVmdC1yYWRpdXM6IDNweDtcbn1cbi51aS1jb3JuZXItYWxsLFxuLnVpLWNvcm5lci10b3AsXG4udWktY29ybmVyLXJpZ2h0LFxuLnVpLWNvcm5lci10ciB7XG5cdGJvcmRlci10b3AtcmlnaHQtcmFkaXVzOiAzcHg7XG59XG4udWktY29ybmVyLWFsbCxcbi51aS1jb3JuZXItYm90dG9tLFxuLnVpLWNvcm5lci1sZWZ0LFxuLnVpLWNvcm5lci1ibCB7XG5cdGJvcmRlci1ib3R0b20tbGVmdC1yYWRpdXM6IDNweDtcbn1cbi51aS1jb3JuZXItYWxsLFxuLnVpLWNvcm5lci1ib3R0b20sXG4udWktY29ybmVyLXJpZ2h0LFxuLnVpLWNvcm5lci1iciB7XG5cdGJvcmRlci1ib3R0b20tcmlnaHQtcmFkaXVzOiAzcHg7XG59XG5cbi8qIE92ZXJsYXlzICovXG4udWktd2lkZ2V0LW92ZXJsYXkge1xuXHRiYWNrZ3JvdW5kOiAjYWFhYWFhO1xuXHRvcGFjaXR5OiAuMDAzO1xuXHQtbXMtZmlsdGVyOiBcImFscGhhKG9wYWNpdHk9LjMpXCI7IC8qIHN1cHBvcnQ6IElFOCAqL1xufVxuLnVpLXdpZGdldC1zaGFkb3cge1xuXHQtd2Via2l0LWJveC1zaGFkb3c6IDBweCAwcHggNXB4ICM2NjY2NjY7XG5cdGJveC1zaGFkb3c6IDBweCAwcHggNXB4ICM2NjY2NjY7XG59XG4iXSwic291cmNlUm9vdCI6IiJ9 */</style><style>/*!
* jQuery UI CSS Framework 1.13.3
* https://jqueryui.com
*
* Copyright OpenJS Foundation and other contributors
* Released under the MIT license.
* https://jquery.org/license
*
* https://api.jqueryui.com/category/theming/
*
* To view and modify this theme, visit https://jqueryui.com/themeroller/?bgShadowXPos=&bgOverlayXPos=&bgErrorXPos=&bgHighlightXPos=&bgContentXPos=&bgHeaderXPos=&bgActiveXPos=&bgHoverXPos=&bgDefaultXPos=&bgShadowYPos=&bgOverlayYPos=&bgErrorYPos=&bgHighlightYPos=&bgContentYPos=&bgHeaderYPos=&bgActiveYPos=&bgHoverYPos=&bgDefaultYPos=&bgShadowRepeat=&bgOverlayRepeat=&bgErrorRepeat=&bgHighlightRepeat=&bgContentRepeat=&bgHeaderRepeat=&bgActiveRepeat=&bgHoverRepeat=&bgDefaultRepeat=&iconsHover=url(%22images%2Fui-icons_555555_256x240.png%22)&iconsHighlight=url(%22images%2Fui-icons_777620_256x240.png%22)&iconsHeader=url(%22images%2Fui-icons_444444_256x240.png%22)&iconsError=url(%22images%2Fui-icons_cc0000_256x240.png%22)&iconsDefault=url(%22images%2Fui-icons_777777_256x240.png%22)&iconsContent=url(%22images%2Fui-icons_444444_256x240.png%22)&iconsActive=url(%22images%2Fui-icons_ffffff_256x240.png%22)&bgImgUrlShadow=&bgImgUrlOverlay=&bgImgUrlHover=&bgImgUrlHighlight=&bgImgUrlHeader=&bgImgUrlError=&bgImgUrlDefault=&bgImgUrlContent=&bgImgUrlActive=&opacityFilterShadow=%22alpha(opacity%3D30)%22&opacityFilterOverlay=%22alpha(opacity%3D30)%22&opacityShadowPerc=30&opacityOverlayPerc=30&iconColorHover=%23555555&iconColorHighlight=%23777620&iconColorHeader=%23444444&iconColorError=%23cc0000&iconColorDefault=%23777777&iconColorContent=%23444444&iconColorActive=%23ffffff&bgImgOpacityShadow=0&bgImgOpacityOverlay=0&bgImgOpacityError=95&bgImgOpacityHighlight=55&bgImgOpacityContent=75&bgImgOpacityHeader=75&bgImgOpacityActive=65&bgImgOpacityHover=75&bgImgOpacityDefault=75&bgTextureShadow=flat&bgTextureOverlay=flat&bgTextureError=flat&bgTextureHighlight=flat&bgTextureContent=flat&bgTextureHeader=flat&bgTextureActive=flat&bgTextureHover=flat&bgTextureDefault=flat&cornerRadius=3px&fwDefault=normal&ffDefault=Arial%2CHelvetica%2Csans-serif&fsDefault=1em&cornerRadiusShadow=8px&thicknessShadow=5px&offsetLeftShadow=0px&offsetTopShadow=0px&opacityShadow=.3&bgColorShadow=%23666666&opacityOverlay=.3&bgColorOverlay=%23aaaaaa&fcError=%235f3f3f&borderColorError=%23f1a899&bgColorError=%23fddfdf&fcHighlight=%23777620&borderColorHighlight=%23dad55e&bgColorHighlight=%23fffa90&fcContent=%23333333&borderColorContent=%23dddddd&bgColorContent=%23ffffff&fcHeader=%23333333&borderColorHeader=%23dddddd&bgColorHeader=%23e9e9e9&fcActive=%23ffffff&borderColorActive=%23003eff&bgColorActive=%23007fff&fcHover=%232b2b2b&borderColorHover=%23cccccc&bgColorHover=%23ededed&fcDefault=%23454545&borderColorDefault=%23c5c5c5&bgColorDefault=%23f6f6f6
*/


/* Component containers
----------------------------------*/
.ui-widget {
font-family: Arial,Helvetica,sans-serif;
font-size: 1em;
}
.ui-widget .ui-widget {
font-size: 1em;
}
.ui-widget input,
.ui-widget select,
.ui-widget textarea,
.ui-widget button {
font-family: Arial,Helvetica,sans-serif;
font-size: 1em;
}
.ui-widget.ui-widget-content {
border: 1px solid #c5c5c5;
}
.ui-widget-content {
border: 1px solid #dddddd;
background: #ffffff;
color: #333333;
}
.ui-widget-content a {
color: #333333;
}
.ui-widget-header {
border: 1px solid #dddddd;
background: #e9e9e9;
color: #333333;
font-weight: bold;
}
.ui-widget-header a {
color: #333333;
}

/* Interaction states
----------------------------------*/
.ui-state-default,
.ui-widget-content .ui-state-default,
.ui-widget-header .ui-state-default,
.ui-button,

/* We use html here because we need a greater specificity to make sure disabled
works properly when clicked or hovered */
html .ui-button.ui-state-disabled:hover,
html .ui-button.ui-state-disabled:active {
border: 1px solid #c5c5c5;
background: #f6f6f6;
font-weight: normal;
color: #454545;
}
.ui-state-default a,
.ui-state-default a:link,
.ui-state-default a:visited,
a.ui-button,
a:link.ui-button,
a:visited.ui-button,
.ui-button {
color: #454545;
text-decoration: none;
}
.ui-state-hover,
.ui-widget-content .ui-state-hover,
.ui-widget-header .ui-state-hover,
.ui-state-focus,
.ui-widget-content .ui-state-focus,
.ui-widget-header .ui-state-focus,
.ui-button:hover,
.ui-button:focus {
border: 1px solid #cccccc;
background: #ededed;
font-weight: normal;
color: #2b2b2b;
}
.ui-state-hover a,
.ui-state-hover a:hover,
.ui-state-hover a:link,
.ui-state-hover a:visited,
.ui-state-focus a,
.ui-state-focus a:hover,
.ui-state-focus a:link,
.ui-state-focus a:visited,
a.ui-button:hover,
a.ui-button:focus {
color: #2b2b2b;
text-decoration: none;
}

.ui-visual-focus {
box-shadow: 0 0 3px 1px rgb(94, 158, 214);
}
.ui-state-active,
.ui-widget-content .ui-state-active,
.ui-widget-header .ui-state-active,
a.ui-button:active,
.ui-button:active,
.ui-button.ui-state-active:hover {
border: 1px solid #003eff;
background: #007fff;
font-weight: normal;
color: #ffffff;
}
.ui-icon-background,
.ui-state-active .ui-icon-background {
border: #003eff;
background-color: #ffffff;
}
.ui-state-active a,
.ui-state-active a:link,
.ui-state-active a:visited {
color: #ffffff;
text-decoration: none;
}

/* Interaction Cues
----------------------------------*/
.ui-state-highlight,
.ui-widget-content .ui-state-highlight,
.ui-widget-header .ui-state-highlight {
border: 1px solid #dad55e;
background: #fffa90;
color: #777620;
}
.ui-state-checked {
border: 1px solid #dad55e;
background: #fffa90;
}
.ui-state-highlight a,
.ui-widget-content .ui-state-highlight a,
.ui-widget-header .ui-state-highlight a {
color: #777620;
}
.ui-state-error,
.ui-widget-content .ui-state-error,
.ui-widget-header .ui-state-error {
border: 1px solid #f1a899;
background: #fddfdf;
color: #5f3f3f;
}
.ui-state-error a,
.ui-widget-content .ui-state-error a,
.ui-widget-header .ui-state-error a {
color: #5f3f3f;
}
.ui-state-error-text,
.ui-widget-content .ui-state-error-text,
.ui-widget-header .ui-state-error-text {
color: #5f3f3f;
}
.ui-priority-primary,
.ui-widget-content .ui-priority-primary,
.ui-widget-header .ui-priority-primary {
font-weight: bold;
}
.ui-priority-secondary,
.ui-widget-content .ui-priority-secondary,
.ui-widget-header .ui-priority-secondary {
opacity: .7;
-ms-filter: "alpha(opacity=70)"; /* support: IE8 */
font-weight: normal;
}
.ui-state-disabled,
.ui-widget-content .ui-state-disabled,
.ui-widget-header .ui-state-disabled {
opacity: .35;
-ms-filter: "alpha(opacity=35)"; /* support: IE8 */
background-image: none;
}
.ui-state-disabled .ui-icon {
-ms-filter: "alpha(opacity=35)"; /* support: IE8 - See #6059 */
}

/* Icons
----------------------------------*/

/* states and images */
.ui-icon {
width: 16px;
height: 16px;
}
.ui-icon,
.ui-widget-content .ui-icon {
background-image: url(data:image/png;base64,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);
}
.ui-widget-header .ui-icon {
background-image: url(data:image/png;base64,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);
}
.ui-state-hover .ui-icon,
.ui-state-focus .ui-icon,
.ui-button:hover .ui-icon,
.ui-button:focus .ui-icon {
background-image: url(data:image/png;base64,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);
}
.ui-state-active .ui-icon,
.ui-button:active .ui-icon {
background-image: url(data:image/png;base64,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);
}
.ui-state-highlight .ui-icon,
.ui-button .ui-state-highlight.ui-icon {
background-image: url(data:image/png;base64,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);
}
.ui-state-error .ui-icon,
.ui-state-error-text .ui-icon {
background-image: url(data:image/png;base64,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);
}
.ui-button .ui-icon {
background-image: url(data:image/png;base64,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);
}

/* positioning */
/* Three classes needed to override `.ui-button:hover .ui-icon` */
.ui-icon-blank.ui-icon-blank.ui-icon-blank {
background-image: none;
}
.ui-icon-caret-1-n { background-position: 0 0; }
.ui-icon-caret-1-ne { background-position: -16px 0; }
.ui-icon-caret-1-e { background-position: -32px 0; }
.ui-icon-caret-1-se { background-position: -48px 0; }
.ui-icon-caret-1-s { background-position: -65px 0; }
.ui-icon-caret-1-sw { background-position: -80px 0; }
.ui-icon-caret-1-w { background-position: -96px 0; }
.ui-icon-caret-1-nw { background-position: -112px 0; }
.ui-icon-caret-2-n-s { background-position: -128px 0; }
.ui-icon-caret-2-e-w { background-position: -144px 0; }
.ui-icon-triangle-1-n { background-position: 0 -16px; }
.ui-icon-triangle-1-ne { background-position: -16px -16px; }
.ui-icon-triangle-1-e { background-position: -32px -16px; }
.ui-icon-triangle-1-se { background-position: -48px -16px; }
.ui-icon-triangle-1-s { background-position: -65px -16px; }
.ui-icon-triangle-1-sw { background-position: -80px -16px; }
.ui-icon-triangle-1-w { background-position: -96px -16px; }
.ui-icon-triangle-1-nw { background-position: -112px -16px; }
.ui-icon-triangle-2-n-s { background-position: -128px -16px; }
.ui-icon-triangle-2-e-w { background-position: -144px -16px; }
.ui-icon-arrow-1-n { background-position: 0 -32px; }
.ui-icon-arrow-1-ne { background-position: -16px -32px; }
.ui-icon-arrow-1-e { background-position: -32px -32px; }
.ui-icon-arrow-1-se { background-position: -48px -32px; }
.ui-icon-arrow-1-s { background-position: -65px -32px; }
.ui-icon-arrow-1-sw { background-position: -80px -32px; }
.ui-icon-arrow-1-w { background-position: -96px -32px; }
.ui-icon-arrow-1-nw { background-position: -112px -32px; }
.ui-icon-arrow-2-n-s { background-position: -128px -32px; }
.ui-icon-arrow-2-ne-sw { background-position: -144px -32px; }
.ui-icon-arrow-2-e-w { background-position: -160px -32px; }
.ui-icon-arrow-2-se-nw { background-position: -176px -32px; }
.ui-icon-arrowstop-1-n { background-position: -192px -32px; }
.ui-icon-arrowstop-1-e { background-position: -208px -32px; }
.ui-icon-arrowstop-1-s { background-position: -224px -32px; }
.ui-icon-arrowstop-1-w { background-position: -240px -32px; }
.ui-icon-arrowthick-1-n { background-position: 1px -48px; }
.ui-icon-arrowthick-1-ne { background-position: -16px -48px; }
.ui-icon-arrowthick-1-e { background-position: -32px -48px; }
.ui-icon-arrowthick-1-se { background-position: -48px -48px; }
.ui-icon-arrowthick-1-s { background-position: -64px -48px; }
.ui-icon-arrowthick-1-sw { background-position: -80px -48px; }
.ui-icon-arrowthick-1-w { background-position: -96px -48px; }
.ui-icon-arrowthick-1-nw { background-position: -112px -48px; }
.ui-icon-arrowthick-2-n-s { background-position: -128px -48px; }
.ui-icon-arrowthick-2-ne-sw { background-position: -144px -48px; }
.ui-icon-arrowthick-2-e-w { background-position: -160px -48px; }
.ui-icon-arrowthick-2-se-nw { background-position: -176px -48px; }
.ui-icon-arrowthickstop-1-n { background-position: -192px -48px; }
.ui-icon-arrowthickstop-1-e { background-position: -208px -48px; }
.ui-icon-arrowthickstop-1-s { background-position: -224px -48px; }
.ui-icon-arrowthickstop-1-w { background-position: -240px -48px; }
.ui-icon-arrowreturnthick-1-w { background-position: 0 -64px; }
.ui-icon-arrowreturnthick-1-n { background-position: -16px -64px; }
.ui-icon-arrowreturnthick-1-e { background-position: -32px -64px; }
.ui-icon-arrowreturnthick-1-s { background-position: -48px -64px; }
.ui-icon-arrowreturn-1-w { background-position: -64px -64px; }
.ui-icon-arrowreturn-1-n { background-position: -80px -64px; }
.ui-icon-arrowreturn-1-e { background-position: -96px -64px; }
.ui-icon-arrowreturn-1-s { background-position: -112px -64px; }
.ui-icon-arrowrefresh-1-w { background-position: -128px -64px; }
.ui-icon-arrowrefresh-1-n { background-position: -144px -64px; }
.ui-icon-arrowrefresh-1-e { background-position: -160px -64px; }
.ui-icon-arrowrefresh-1-s { background-position: -176px -64px; }
.ui-icon-arrow-4 { background-position: 0 -80px; }
.ui-icon-arrow-4-diag { background-position: -16px -80px; }
.ui-icon-extlink { background-position: -32px -80px; }
.ui-icon-newwin { background-position: -48px -80px; }
.ui-icon-refresh { background-position: -64px -80px; }
.ui-icon-shuffle { background-position: -80px -80px; }
.ui-icon-transfer-e-w { background-position: -96px -80px; }
.ui-icon-transferthick-e-w { background-position: -112px -80px; }
.ui-icon-folder-collapsed { background-position: 0 -96px; }
.ui-icon-folder-open { background-position: -16px -96px; }
.ui-icon-document { background-position: -32px -96px; }
.ui-icon-document-b { background-position: -48px -96px; }
.ui-icon-note { background-position: -64px -96px; }
.ui-icon-mail-closed { background-position: -80px -96px; }
.ui-icon-mail-open { background-position: -96px -96px; }
.ui-icon-suitcase { background-position: -112px -96px; }
.ui-icon-comment { background-position: -128px -96px; }
.ui-icon-person { background-position: -144px -96px; }
.ui-icon-print { background-position: -160px -96px; }
.ui-icon-trash { background-position: -176px -96px; }
.ui-icon-locked { background-position: -192px -96px; }
.ui-icon-unlocked { background-position: -208px -96px; }
.ui-icon-bookmark { background-position: -224px -96px; }
.ui-icon-tag { background-position: -240px -96px; }
.ui-icon-home { background-position: 0 -112px; }
.ui-icon-flag { background-position: -16px -112px; }
.ui-icon-calendar { background-position: -32px -112px; }
.ui-icon-cart { background-position: -48px -112px; }
.ui-icon-pencil { background-position: -64px -112px; }
.ui-icon-clock { background-position: -80px -112px; }
.ui-icon-disk { background-position: -96px -112px; }
.ui-icon-calculator { background-position: -112px -112px; }
.ui-icon-zoomin { background-position: -128px -112px; }
.ui-icon-zoomout { background-position: -144px -112px; }
.ui-icon-search { background-position: -160px -112px; }
.ui-icon-wrench { background-position: -176px -112px; }
.ui-icon-gear { background-position: -192px -112px; }
.ui-icon-heart { background-position: -208px -112px; }
.ui-icon-star { background-position: -224px -112px; }
.ui-icon-link { background-position: -240px -112px; }
.ui-icon-cancel { background-position: 0 -128px; }
.ui-icon-plus { background-position: -16px -128px; }
.ui-icon-plusthick { background-position: -32px -128px; }
.ui-icon-minus { background-position: -48px -128px; }
.ui-icon-minusthick { background-position: -64px -128px; }
.ui-icon-close { background-position: -80px -128px; }
.ui-icon-closethick { background-position: -96px -128px; }
.ui-icon-key { background-position: -112px -128px; }
.ui-icon-lightbulb { background-position: -128px -128px; }
.ui-icon-scissors { background-position: -144px -128px; }
.ui-icon-clipboard { background-position: -160px -128px; }
.ui-icon-copy { background-position: -176px -128px; }
.ui-icon-contact { background-position: -192px -128px; }
.ui-icon-image { background-position: -208px -128px; }
.ui-icon-video { background-position: -224px -128px; }
.ui-icon-script { background-position: -240px -128px; }
.ui-icon-alert { background-position: 0 -144px; }
.ui-icon-info { background-position: -16px -144px; }
.ui-icon-notice { background-position: -32px -144px; }
.ui-icon-help { background-position: -48px -144px; }
.ui-icon-check { background-position: -64px -144px; }
.ui-icon-bullet { background-position: -80px -144px; }
.ui-icon-radio-on { background-position: -96px -144px; }
.ui-icon-radio-off { background-position: -112px -144px; }
.ui-icon-pin-w { background-position: -128px -144px; }
.ui-icon-pin-s { background-position: -144px -144px; }
.ui-icon-play { background-position: 0 -160px; }
.ui-icon-pause { background-position: -16px -160px; }
.ui-icon-seek-next { background-position: -32px -160px; }
.ui-icon-seek-prev { background-position: -48px -160px; }
.ui-icon-seek-end { background-position: -64px -160px; }
.ui-icon-seek-start { background-position: -80px -160px; }
/* ui-icon-seek-first is deprecated, use ui-icon-seek-start instead */
.ui-icon-seek-first { background-position: -80px -160px; }
.ui-icon-stop { background-position: -96px -160px; }
.ui-icon-eject { background-position: -112px -160px; }
.ui-icon-volume-off { background-position: -128px -160px; }
.ui-icon-volume-on { background-position: -144px -160px; }
.ui-icon-power { background-position: 0 -176px; }
.ui-icon-signal-diag { background-position: -16px -176px; }
.ui-icon-signal { background-position: -32px -176px; }
.ui-icon-battery-0 { background-position: -48px -176px; }
.ui-icon-battery-1 { background-position: -64px -176px; }
.ui-icon-battery-2 { background-position: -80px -176px; }
.ui-icon-battery-3 { background-position: -96px -176px; }
.ui-icon-circle-plus { background-position: 0 -192px; }
.ui-icon-circle-minus { background-position: -16px -192px; }
.ui-icon-circle-close { background-position: -32px -192px; }
.ui-icon-circle-triangle-e { background-position: -48px -192px; }
.ui-icon-circle-triangle-s { background-position: -64px -192px; }
.ui-icon-circle-triangle-w { background-position: -80px -192px; }
.ui-icon-circle-triangle-n { background-position: -96px -192px; }
.ui-icon-circle-arrow-e { background-position: -112px -192px; }
.ui-icon-circle-arrow-s { background-position: -128px -192px; }
.ui-icon-circle-arrow-w { background-position: -144px -192px; }
.ui-icon-circle-arrow-n { background-position: -160px -192px; }
.ui-icon-circle-zoomin { background-position: -176px -192px; }
.ui-icon-circle-zoomout { background-position: -192px -192px; }
.ui-icon-circle-check { background-position: -208px -192px; }
.ui-icon-circlesmall-plus { background-position: 0 -208px; }
.ui-icon-circlesmall-minus { background-position: -16px -208px; }
.ui-icon-circlesmall-close { background-position: -32px -208px; }
.ui-icon-squaresmall-plus { background-position: -48px -208px; }
.ui-icon-squaresmall-minus { background-position: -64px -208px; }
.ui-icon-squaresmall-close { background-position: -80px -208px; }
.ui-icon-grip-dotted-vertical { background-position: 0 -224px; }
.ui-icon-grip-dotted-horizontal { background-position: -16px -224px; }
.ui-icon-grip-solid-vertical { background-position: -32px -224px; }
.ui-icon-grip-solid-horizontal { background-position: -48px -224px; }
.ui-icon-gripsmall-diagonal-se { background-position: -64px -224px; }
.ui-icon-grip-diagonal-se { background-position: -80px -224px; }


/* Misc visuals
----------------------------------*/

/* Corner radius */
.ui-corner-all,
.ui-corner-top,
.ui-corner-left,
.ui-corner-tl {
border-top-left-radius: 3px;
}
.ui-corner-all,
.ui-corner-top,
.ui-corner-right,
.ui-corner-tr {
border-top-right-radius: 3px;
}
.ui-corner-all,
.ui-corner-bottom,
.ui-corner-left,
.ui-corner-bl {
border-bottom-left-radius: 3px;
}
.ui-corner-all,
.ui-corner-bottom,
.ui-corner-right,
.ui-corner-br {
border-bottom-right-radius: 3px;
}

/* Overlays */
.ui-widget-overlay {
background: #aaaaaa;
opacity: .003;
-ms-filter: "alpha(opacity=.3)"; /* support: IE8 */
}
.ui-widget-shadow {
-webkit-box-shadow: 0px 0px 5px #666666;
box-shadow: 0px 0px 5px #666666;
}

/*# sourceMappingURL=data:application/json;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIndlYnBhY2s6Ly8uL25vZGVfbW9kdWxlcy9qcXVlcnktdWktZGlzdC9qcXVlcnktdWkudGhlbWUuY3NzIl0sIm5hbWVzIjpbXSwibWFwcGluZ3MiOiJBQUFBOzs7Ozs7Ozs7OztFQVdFOzs7QUFHRjttQ0FDbUM7QUFDbkM7Q0FDQyx1Q0FBdUM7Q0FDdkMsY0FBYztBQUNmO0FBQ0E7Q0FDQyxjQUFjO0FBQ2Y7QUFDQTs7OztDQUlDLHVDQUF1QztDQUN2QyxjQUFjO0FBQ2Y7QUFDQTtDQUNDLHlCQUF5QjtBQUMxQjtBQUNBO0NBQ0MseUJBQXlCO0NBQ3pCLG1CQUFtQjtDQUNuQixjQUFjO0FBQ2Y7QUFDQTtDQUNDLGNBQWM7QUFDZjtBQUNBO0NBQ0MseUJBQXlCO0NBQ3pCLG1CQUFtQjtDQUNuQixjQUFjO0NBQ2QsaUJBQWlCO0FBQ2xCO0FBQ0E7Q0FDQyxjQUFjO0FBQ2Y7O0FBRUE7bUNBQ21DO0FBQ25DOzs7Ozs7Ozs7Q0FTQyx5QkFBeUI7Q0FDekIsbUJBQW1CO0NBQ25CLG1CQUFtQjtDQUNuQixjQUFjO0FBQ2Y7QUFDQTs7Ozs7OztDQU9DLGNBQWM7Q0FDZCxxQkFBcUI7QUFDdEI7QUFDQTs7Ozs7Ozs7Q0FRQyx5QkFBeUI7Q0FDekIsbUJBQW1CO0NBQ25CLG1CQUFtQjtDQUNuQixjQUFjO0FBQ2Y7QUFDQTs7Ozs7Ozs7OztDQVVDLGNBQWM7Q0FDZCxxQkFBcUI7QUFDdEI7O0FBRUE7Q0FDQyx5Q0FBeUM7QUFDMUM7QUFDQTs7Ozs7O0NBTUMseUJBQXlCO0NBQ3pCLG1CQUFtQjtDQUNuQixtQkFBbUI7Q0FDbkIsY0FBYztBQUNmO0FBQ0E7O0NBRUMsZUFBZTtDQUNmLHlCQUF5QjtBQUMxQjtBQUNBOzs7Q0FHQyxjQUFjO0NBQ2QscUJBQXFCO0FBQ3RCOztBQUVBO21DQUNtQztBQUNuQzs7O0NBR0MseUJBQXlCO0NBQ3pCLG1CQUFtQjtDQUNuQixjQUFjO0FBQ2Y7QUFDQTtDQUNDLHlCQUF5QjtDQUN6QixtQkFBbUI7QUFDcEI7QUFDQTs7O0NBR0MsY0FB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LGtDQUFrQyxFQUFFO0FBQzlELDBCQUEwQixrQ0FBa0MsRUFBRTtBQUM5RCx5QkFBeUIsa0NBQWtDLEVBQUU7QUFDN0QsMEJBQTBCLGtDQUFrQyxFQUFFO0FBQzlELHdCQUF3QixrQ0FBa0MsRUFBRTtBQUM1RCw0QkFBNEIsNkJBQTZCLEVBQUU7QUFDM0QsNkJBQTZCLGlDQUFpQyxFQUFFO0FBQ2hFLDZCQUE2QixpQ0FBaUMsRUFBRTtBQUNoRSw0QkFBNEIsaUNBQWlDLEVBQUU7QUFDL0QsNkJBQTZCLGlDQUFpQyxFQUFFO0FBQ2hFLDZCQUE2QixpQ0FBaUMsRUFBRTtBQUNoRSxnQ0FBZ0MsNkJBQTZCLEVBQUU7QUFDL0Qsa0NBQWtDLGlDQUFpQyxFQUFFO0FBQ3JFLCtCQUErQixpQ0FBaUMsRUFBRTtBQUNsRSxpQ0FBaUMsaUNBQWlDLEVBQUU7QUFDcEUsaUNBQWlDLGlDQUFpQyxFQUFFO0FBQ3BFLDRCQUE0QixpQ0FBaUMsRUFBRTs7O0FBRy9EO21DQUNtQzs7QUFFbkMsa0JBQWtCO0FBQ2xCOzs7O0NBSUMsMkJBQTJCO0FBQzVCO0FBQ0E7Ozs7Q0FJQyw0QkFBNEI7QUFDN0I7QUFDQTs7OztDQUlDLDhCQUE4QjtBQUMvQjtBQUNBOzs7O0NBSUMsK0JBQStCO0FBQ2hDOztBQUVBLGFBQWE7QUFDYjtDQUNDLG1CQUFtQjtDQUNuQixhQUFhO0NBQ2IsK0JBQStCLEVBQUUsaUJBQWlCO0FBQ25EO0FBQ0E7Q0FDQyx1Q0FBdUM7Q0FDdkMsK0JBQStCO0FBQ2hDIiwic291cmNlc0NvbnRlbnQiOlsiLyohXG4gKiBqUXVlcnkgVUkgQ1NTIEZyYW1ld29yayAxLjEzLjNcbiAqIGh0dHBzOi8vanF1ZXJ5dWkuY29tXG4gKlxuICogQ29weXJpZ2h0IE9wZW5KUyBGb3VuZGF0aW9uIGFuZCBvdGhlciBjb250cmlidXRvcnNcbiAqIFJlbGVhc2VkIHVuZGVyIHRoZSBNSVQgbGljZW5zZS5cbiAqIGh0dHBzOi8vanF1ZXJ5Lm9yZy9saWNlbnNlXG4gKlxuICogaHR0cHM6Ly9hcGkuanF1ZXJ5dWkuY29tL2NhdGVnb3J5L3RoZW1pbmcvXG4gKlxuICogVG8gdmlldyBhbmQgbW9kaWZ5IHRoaXMgdGhlbWUsIHZpc2l0IGh0dHBzOi8vanF1ZXJ5dWkuY29tL3RoZW1lcm9sbGVyLz9iZ1NoYWRvd1hQb3M9JmJnT3ZlcmxheVhQb3M9JmJnRXJyb3JYUG9zPSZiZ0hpZ2hsaWdodFhQb3M9JmJnQ29udGVudFhQb3M9JmJnSGVhZGVyWFBvcz0mYmdBY3RpdmVYUG9zPSZiZ0hvdmVyWFBvcz0mYmdEZWZhdWx0WFBvcz0mYmdTaGFkb3dZUG9zPSZiZ092ZXJsYXlZUG9zPSZiZ0Vycm9yWVBvcz0mYmdIaWdobGlnaHRZUG9zPSZiZ0NvbnRlbnRZUG9zPSZiZ0hlYWRlcllQb3M9JmJnQWN0aXZlWVBvcz0mYmdIb3ZlcllQb3M9JmJnRGVmYXVsdFlQb3M9JmJnU2hhZG93UmVwZWF0PSZiZ092ZXJsYXlSZXBlYXQ9JmJnRXJyb3JSZXBlYXQ9JmJnSGlnaGxpZ2h0UmVwZWF0PSZiZ0NvbnRlbnRSZXBlYXQ9JmJnSGVhZGVyUmVwZWF0PSZiZ0FjdGl2ZVJlcGVhdD0mYmdIb3ZlclJlcGVhdD0mYmdEZWZhdWx0UmVwZWF0PSZpY29uc0hvdmVyPXVybCglMjJpbWFnZXMlMkZ1aS1pY29uc181NTU1NTVfMjU2eDI0MC5wbmclMjIpJmljb25zSGlnaGxpZ2h0PXVybCglMjJpbWFnZXMlMkZ1aS1pY29uc183Nzc2MjBfMjU2eDI0MC5wbmclMjIpJmljb25zSGVhZGVyPXVybCglMjJpbWFnZXMlMkZ1aS1pY29uc180NDQ0NDRfMjU2eDI0MC5wbmclMjIpJmljb25zRXJyb3I9dXJsKCUyMmltYWdlcyUyRnVpLWljb25zX2NjMDAwMF8yNTZ4MjQwLnBuZyUyMikmaWNvbnNEZWZhdWx0PXVybCglMjJpbWFnZXMlMkZ1aS1pY29uc183Nzc3NzdfMjU2eDI0MC5wbmclMjIpJmljb25zQ29udGVudD11cmwoJTIyaW1hZ2VzJTJGdWktaWNvbnNfNDQ0NDQ0XzI1NngyNDAucG5nJTIyKSZpY29uc0FjdGl2ZT11cmwoJTIyaW1hZ2VzJTJGdWktaWNvbnNfZmZmZmZmXzI1NngyNDAucG5nJTIyKSZiZ0ltZ1VybFNoYWRvdz0mYmdJbWdVcmxPdmVybGF5PSZiZ0ltZ1VybEhvdmVyPSZiZ0ltZ1VybEhpZ2hsaWdodD0mYmdJbWdVcmxIZWFkZXI9JmJnSW1nVXJsRXJyb3I9JmJnSW1nVXJsRGVmYXVsdD0mYmdJbWdVcmxDb250ZW50PSZiZ0ltZ1VybEFjdGl2ZT0mb3BhY2l0eUZpbHRlclNoYWRvdz0lMjJhbHBoYShvcGFjaXR5JTNEMzApJTIyJm9wYWNpdHlGaWx0ZXJPdmVybGF5PSUyMmFscGhhKG9wYWNpdHklM0QzMCklMjImb3BhY2l0eVNoYWRvd1BlcmM9MzAmb3BhY2l0eU92ZXJsYXlQZXJjPTMwJmljb25Db2xvckhvdmVyPSUyMzU1NTU1NSZpY29uQ29sb3JIaWdobGlnaHQ9JTIzNzc3NjIwJmljb25Db2xvckhlYWRlcj0lMjM0NDQ0NDQmaWNvbkNvbG9yRXJyb3I9JTIzY2MwMDAwJmljb25Db2xvckRlZmF1bHQ9JTIzNzc3Nzc3Jmljb25Db2xvckNvbnRlbnQ9JTIzNDQ0NDQ0Jmljb25Db2xvckFjdGl2ZT0lMjNmZmZmZmYmYmdJbWdPcGFjaXR5U2hhZG93PTAmYmdJbWdPcGFjaXR5T3ZlcmxheT0wJmJnSW1nT3BhY2l0eUVycm9yPTk1JmJnSW1nT3BhY2l0eUhpZ2hsaWdodD01NSZiZ0ltZ09wYWNpdHlDb250ZW50PTc1JmJnSW1nT3BhY2l0eUhlYWRlcj03NSZiZ0ltZ09wYWNpdHlBY3RpdmU9NjUmYmdJbWdPcGFjaXR5SG92ZXI9NzUmYmdJbWdPcGFjaXR5RGVmYXVsdD03NSZiZ1RleHR1cmVTaGFkb3c9ZmxhdCZiZ1RleHR1cmVPdmVybGF5PWZsYXQmYmdUZXh0dXJlRXJyb3I9ZmxhdCZiZ1RleHR1cmVIaWdobGlnaHQ9ZmxhdCZiZ1RleHR1cmVDb250ZW50PWZsYXQmYmdUZXh0dXJlSGVhZGVyPWZsYXQmYmdUZXh0dXJlQWN0aXZlPWZsYXQmYmdUZXh0dXJlSG92ZXI9ZmxhdCZiZ1RleHR1cmVEZWZhdWx0PWZsYXQmY29ybmVyUmFkaXVzPTNweCZmd0RlZmF1bHQ9bm9ybWFsJmZmRGVmYXVsdD1BcmlhbCUyQ0hlbHZldGljYSUyQ3NhbnMtc2VyaWYmZnNEZWZhdWx0PTFlbSZjb3JuZXJSYWRpdXNTaGFkb3c9OHB4JnRoaWNrbmVzc1NoYWRvdz01cHgmb2Zmc2V0TGVmdFNoYWRvdz0wcHgmb2Zmc2V0VG9wU2hhZG93PTBweCZvcGFjaXR5U2hhZG93PS4zJmJnQ29sb3JTaGFkb3c9JTIzNjY2NjY2Jm9wYWNpdHlPdmVybGF5PS4zJmJnQ29sb3JPdmVybGF5PSUyM2FhYWFhYSZmY0Vycm9yPSUyMzVmM2YzZiZib3JkZXJDb2xvckVycm9yPSUyM2YxYTg5OSZiZ0NvbG9yRXJyb3I9JTIzZmRkZmRmJmZjSGlnaGxpZ2h0PSUyMzc3NzYyMCZib3JkZXJDb2xvckhpZ2hsaWdodD0lMjNkYWQ1NWUmYmdDb2xvckhpZ2hsaWdodD0lMjNmZmZhOTAmZmNDb250ZW50PSUyMzMzMzMzMyZib3JkZXJDb2xvckNvbnRlbnQ9JTIzZGRkZGRkJmJnQ29sb3JDb250ZW50PSUyM2ZmZmZmZiZmY0hlYWRlcj0lMjMzMzMzMzMmYm9yZGVyQ29sb3JIZWFkZXI9JTIzZGRkZGRkJmJnQ29sb3JIZWFkZXI9JTIzZTllOWU5JmZjQWN0aXZlPSUyM2ZmZmZmZiZib3JkZXJDb2xvckFjdGl2ZT0lMjMwMDNlZmYmYmdDb2xvckFjdGl2ZT0lMjMwMDdmZmYmZmNIb3Zlcj0lMjMyYjJiMmImYm9yZGVyQ29sb3JIb3Zlcj0lMjNjY2NjY2MmYmdDb2xvckhvdmVyPSUyM2VkZWRlZCZmY0RlZmF1bHQ9JTIzNDU0NTQ1JmJvcmRlckNvbG9yRGVmYXVsdD0lMjNjNWM1YzUmYmdDb2xvckRlZmF1bHQ9JTIzZjZmNmY2XG4gKi9cblxuXG4vKiBDb21wb25lbnQgY29udGFpbmVyc1xuLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLSovXG4udWktd2lkZ2V0IHtcblx0Zm9udC1mYW1pbHk6IEFyaWFsLEhlbHZldGljYSxzYW5zLXNlcmlmO1xuXHRmb250LXNpemU6IDFlbTtcbn1cbi51aS13aWRnZXQgLnVpLXdpZGdldCB7XG5cdGZvbnQtc2l6ZTogMWVtO1xufVxuLnVpLXdpZGdldCBpbnB1dCxcbi51aS13aWRnZXQgc2VsZWN0LFxuLnVpLXdpZGdldCB0ZXh0YXJlYSxcbi51aS13aWRnZXQgYnV0dG9uIHtcblx0Zm9udC1mYW1pbHk6IEFyaWFsLEhlbHZldGljYSxzYW5zLXNlcmlmO1xuXHRmb250LXNpemU6IDFlbTtcbn1cbi51aS13aWRnZXQudWktd2lkZ2V0LWNvbnRlbnQge1xuXHRib3JkZXI6IDFweCBzb2xpZCAjYzVjNWM1O1xufVxuLnVpLXdpZGdldC1jb250ZW50IHtcblx0Ym9yZGVyOiAxcHggc29saWQgI2RkZGRkZDtcblx0YmFja2dyb3VuZDogI2ZmZmZmZjtcblx0Y29sb3I6ICMzMzMzMzM7XG59XG4udWktd2lkZ2V0LWNvbnRlbnQgYSB7XG5cdGNvbG9yOiAjMzMzMzMzO1xufVxuLnVpLXdpZGdldC1oZWFkZXIge1xuXHRib3JkZXI6IDFweCBzb2xpZCAjZGRkZGRkO1xuXHRiYWNrZ3JvdW5kOiAjZTllOWU5O1xuXHRjb2xvcjogIzMzMzMzMztcblx0Zm9udC13ZWlnaHQ6IGJvbGQ7XG59XG4udWktd2lkZ2V0LWhlYWRlciBhIHtcblx0Y29sb3I6ICMzMzMzMzM7XG59XG5cbi8qIEludGVyYWN0aW9uIHN0YXRlc1xuLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLSovXG4udWktc3RhdGUtZGVmYXVsdCxcbi51aS13aWRnZXQtY29udGVudCAudWktc3RhdGUtZGVmYXVsdCxcbi51aS13aWRnZXQtaGVhZGVyIC51aS1zdGF0ZS1kZWZhdWx0LFxuLnVpLWJ1dHRvbixcblxuLyogV2UgdXNlIGh0bWwgaGVyZSBiZWNhdXNlIHdlIG5lZWQgYSBncmVhdGVyIHNwZWNpZmljaXR5IHRvIG1ha2Ugc3VyZSBkaXNhYmxlZFxud29ya3MgcHJvcGVybHkgd2hlbiBjbGlja2VkIG9yIGhvdmVyZWQgKi9cbmh0bWwgLnVpLWJ1dHRvbi51aS1zdGF0ZS1kaXNhYmxlZDpob3Zlcixcbmh0bWwgLnVpLWJ1dHRvbi51aS1zdGF0ZS1kaXNhYmxlZDphY3RpdmUge1xuXHRib3JkZXI6IDFweCBzb2xpZCAjYzVjNWM1O1xuXHRiYWNrZ3JvdW5kOiAjZjZmNmY2O1xuXHRmb250LXdlaWdodDogbm9ybWFsO1xuXHRjb2xvcjogIzQ1NDU0NTtcbn1cbi51aS1zdGF0ZS1kZWZhdWx0IGEsXG4udWktc3RhdGUtZGVmYXVsdCBhOmxpbmssXG4udWktc3RhdGUtZGVmYXVsdCBhOnZpc2l0ZWQsXG5hLnVpLWJ1dHRvbixcbmE6bGluay51aS1idXR0b24sXG5hOnZpc2l0ZWQudWktYnV0dG9uLFxuLnVpLWJ1dHRvbiB7XG5cdGNvbG9yOiAjNDU0NTQ1O1xuXHR0ZXh0LWRlY29yYXRpb246IG5vbmU7XG59XG4udWktc3RhdGUtaG92ZXIsXG4udWktd2lkZ2V0LWNvbnRlbnQgLnVpLXN0YXRlLWhvdmVyLFxuLnVpLXdpZGdldC1oZWFkZXIgLnVpLXN0YXRlLWhvdmVyLFxuLnVpLXN0YXRlLWZvY3VzLFxuLnVpLXdpZGdldC1jb250ZW50IC51aS1zdGF0ZS1mb2N1cyxcbi51aS13aWRnZXQtaGVhZGVyIC51aS1zdGF0ZS1mb2N1cyxcbi51aS1idXR0b246aG92ZXIsXG4udWktYnV0dG9uOmZvY3VzIHtcblx0Ym9yZGVyOiAxcHggc29saWQgI2NjY2NjYztcblx0YmFja2dyb3VuZDogI2VkZWRlZDtcblx0Zm9udC13ZWlnaHQ6IG5vcm1hbDtcblx0Y29sb3I6ICMyYjJiMmI7XG59XG4udWktc3RhdGUtaG92ZXIgYSxcbi51aS1zdGF0ZS1ob3ZlciBhOmhvdmVyLFxuLnVpLXN0YXRlLWhvdmVyIGE6bGluayxcbi51aS1zdGF0ZS1ob3ZlciBhOnZpc2l0ZWQsXG4udWktc3RhdGUtZm9jdXMgYSxcbi51aS1zdGF0ZS1mb2N1cyBhOmhvdmVyLFxuLnVpLXN0YXRlLWZvY3VzIGE6bGluayxcbi51aS1zdGF0ZS1mb2N1cyBhOnZpc2l0ZWQsXG5hLnVpLWJ1dHRvbjpob3ZlcixcbmEudWktYnV0dG9uOmZvY3VzIHtcblx0Y29sb3I6ICMyYjJiMmI7XG5cdHRleHQtZGVjb3JhdGlvbjogbm9uZTtcbn1cblxuLnVpLXZpc3VhbC1mb2N1cyB7XG5cdGJveC1zaGFkb3c6IDAgMCAzcHggMXB4IHJnYig5NCwgMTU4LCAyMTQpO1xufVxuLnVpLXN0YXRlLWFjdGl2ZSxcbi51aS13aWRnZXQtY29udGVudCAudWktc3RhdGUtYWN0aXZlLFxuLnVpLXdpZGdldC1oZWFkZXIgLnVpLXN0YXRlLWFjdGl2ZSxcbmEudWktYnV0dG9uOmFjdGl2ZSxcbi51aS1idXR0b246YWN0aXZlLFxuLnVpLWJ1dHRvbi51aS1zdGF0ZS1hY3RpdmU6aG92ZXIge1xuXHRib3JkZXI6IDFweCBzb2xpZCAjMDAzZWZmO1xuXHRiYWNrZ3JvdW5kOiAjMDA3ZmZmO1xuXHRmb250LXdlaWdodDogbm9ybWFsO1xuXHRjb2xvcjogI2ZmZmZmZjtcbn1cbi51aS1pY29uLWJhY2tncm91bmQsXG4udWktc3RhdGUtYWN0aXZlIC51aS1pY29uLWJhY2tncm91bmQge1xuXHRib3JkZXI6ICMwMDNlZmY7XG5cdGJhY2tncm91bmQtY29sb3I6ICNmZmZmZmY7XG59XG4udWktc3RhdGUtYWN0aXZlIGEsXG4udWktc3RhdGUtYWN0aXZlIGE6bGluayxcbi51aS1zdGF0ZS1hY3RpdmUgYTp2aXNpdGVkIHtcblx0Y29sb3I6ICNmZmZmZmY7XG5cdHRleHQtZGVjb3JhdGlvbjogbm9uZTtcbn1cblxuLyogSW50ZXJhY3Rpb24gQ3Vlc1xuLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLSovXG4udWktc3RhdGUtaGlnaGxpZ2h0LFxuLnVpLXdpZGdldC1jb250ZW50IC51aS1zdGF0ZS1oaWdobGlnaHQsXG4udWktd2lkZ2V0LWhlYWRlciAudWktc3RhdGUtaGlnaGxpZ2h0IHtcblx0Ym9yZGVyOiAxcHggc29saWQgI2RhZDU1ZTtcblx0YmFja2dyb3VuZDogI2ZmZmE5MDtcblx0Y29sb3I6ICM3Nzc2MjA7XG59XG4udWktc3RhdGUtY2hlY2tlZCB7XG5cdGJvcmRlcjogMXB4IHNvbGlkICNkYWQ1NWU7XG5cdGJhY2tncm91bmQ6ICNmZmZhOTA7XG59XG4udWktc3RhdGUtaGlnaGxpZ2h0IGEsXG4udWktd2lkZ2V0LWNvbnRlbnQgLnVpLXN0YXRlLWhpZ2hsaWdodCBhLFxuLnVpLXdpZGdldC1oZWFkZXIgLnVpLXN0YXRlLWhpZ2hsaWdodCBhIHtcblx0Y29sb3I6ICM3Nzc2MjA7XG59XG4udWktc3RhdGUtZXJyb3IsXG4udWktd2lkZ2V0LWNvbnRlbnQgLnVpLXN0YXRlLWVycm9yLFxuLnVpLXdpZGdldC1oZWFkZXIgLnVpLXN0YXRlLWVycm9yIHtcblx0Ym9yZGVyOiAxcHggc29saWQgI2YxYTg5OTtcblx0YmFja2dyb3VuZDogI2ZkZGZkZjtcblx0Y29sb3I6ICM1ZjNmM2Y7XG59XG4udWktc3RhdGUtZXJyb3IgYSxcbi51aS13aWRnZXQtY29udGVudCAudWktc3RhdGUtZXJyb3IgYSxcbi51aS13aWRnZXQtaGVhZGVyIC51aS1zdGF0ZS1lcnJvciBhIHtcblx0Y29sb3I6ICM1ZjNmM2Y7XG59XG4udWktc3RhdGUtZXJyb3ItdGV4dCxcbi51aS13aWRnZXQtY29udGVudCAudWktc3RhdGUtZXJyb3ItdGV4dCxcbi51aS13aWRnZXQtaGVhZGVyIC51aS1zdGF0ZS1lcnJvci10ZXh0IHtcblx0Y29sb3I6ICM1ZjNmM2Y7XG59XG4udWktcHJpb3JpdHktcHJpbWFyeSxcbi51aS13aWRnZXQtY29udGVudCAudWktcHJpb3JpdHktcHJpbWFyeSxcbi51aS13aWRnZXQtaGVhZGVyIC51aS1wcmlvcml0eS1wcmltYXJ5IHtcblx0Zm9udC13ZWlnaHQ6IGJvbGQ7XG59XG4udWktcHJpb3JpdHktc2Vjb25kYXJ5LFxuLnVpLXdpZGdldC1jb250ZW50IC51aS1wcmlvcml0eS1zZWNvbmRhcnksXG4udWktd2lkZ2V0LWhlYWRlciAudWktcHJpb3JpdHktc2Vjb25kYXJ5IHtcblx0b3BhY2l0eTogLjc7XG5cdC1tcy1maWx0ZXI6IFwiYWxwaGEob3BhY2l0eT03MClcIjsgLyogc3VwcG9ydDogSUU4ICovXG5cdGZvbnQtd2VpZ2h0OiBub3JtYWw7XG59XG4udWktc3RhdGUtZGlzYWJsZWQsXG4udWktd2lkZ2V0LWNvbnRlbnQgLnVpLXN0YXRlLWRpc2FibGVkLFxuLnVpLXdpZGdldC1oZWFkZXIgLnVpLXN0YXRlLWRpc2FibGVkIHtcblx0b3BhY2l0eTogLjM1O1xuXHQtbXMtZmlsdGVyOiBcImFscGhhKG9wYWNpdHk9MzUpXCI7IC8qIHN1cHBvcnQ6IElFOCAqL1xuXHRiYWNrZ3JvdW5kLWltYWdlOiBub25lO1xufVxuLnVpLXN0YXRlLWRpc2FibGVkIC51aS1pY29uIHtcblx0LW1zLWZpbHRlcjogXCJhbHBoYShvcGFjaXR5PTM1KVwiOyAvKiBzdXBwb3J0OiBJRTggLSBTZWUgIzYwNTkgKi9cbn1cblxuLyogSWNvbnNcbi0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0qL1xuXG4vKiBzdGF0ZXMgYW5kIGltYWdlcyAqL1xuLnVpLWljb24ge1xuXHR3aWR0aDogMTZweDtcblx0aGVpZ2h0OiAxNnB4O1xufVxuLnVpLWljb24sXG4udWktd2lkZ2V0LWNvbnRlbnQgLnVpLWljb24ge1xuXHRiYWNrZ3JvdW5kLWltYWdlOiB1cmwoXCJpbWFnZXMvdWktaWNvbnNfNDQ0NDQ0XzI1NngyNDAucG5nXCIpO1xufVxuLnVpLXdpZGdldC1oZWFkZXIgLnVpLWljb24ge1xuXHRiYWNrZ3JvdW5kLWltYWdlOiB1cmwoXCJpbWFnZXMvdWktaWNvbnNfNDQ0NDQ0XzI1NngyNDAucG5nXCIpO1xufVxuLnVpLXN0YXRlLWhvdmVyIC51aS1pY29uLFxuLnVpLXN0YXRlLWZvY3VzIC51aS1pY29uLFxuLnVpLWJ1dHRvbjpob3ZlciAudWktaWNvbixcbi51aS1idXR0b246Zm9jdXMgLnVpLWljb24ge1xuXHRiYWNrZ3JvdW5kLWltYWdlOiB1cmwoXCJpbWFnZXMvdWktaWNvbnNfNTU1NTU1XzI1NngyNDAucG5nXCIpO1xufVxuLnVpLXN0YXRlLWFjdGl2ZSAudWktaWNvbixcbi51aS1idXR0b246YWN0aXZlIC51aS1pY29uIHtcblx0YmFja2dyb3VuZC1pbWFnZTogdXJsKFwiaW1hZ2VzL3VpLWljb25zX2ZmZmZmZl8yNTZ4MjQwLnBuZ1wiKTtcbn1cbi51aS1zdGF0ZS1oaWdobGlnaHQgLnVpLWljb24sXG4udWktYnV0dG9uIC51aS1zdGF0ZS1oaWdobGlnaHQudWktaWNvbiB7XG5cdGJhY2tncm91bmQtaW1hZ2U6IHVybChcImltYWdlcy91aS1pY29uc183Nzc2MjBfMjU2eDI0MC5wbmdcIik7XG59XG4udWktc3RhdGUtZXJyb3IgLnVpLWljb24sXG4udWktc3RhdGUtZXJyb3ItdGV4dCAudWktaWNvbiB7XG5cdGJhY2tncm91bmQtaW1hZ2U6IHVybChcImltYWdlcy91aS1pY29uc19jYzAwMDBfMjU2eDI0MC5wbmdcIik7XG59XG4udWktYnV0dG9uIC51aS1pY29uIHtcblx0YmFja2dyb3VuZC1pbWFnZTogdXJsKFwiaW1hZ2VzL3VpLWljb25zXzc3Nzc3N18yNTZ4MjQwLnBuZ1wiKTtcbn1cblxuLyogcG9zaXRpb25pbmcgKi9cbi8qIFRocmVlIGNsYXNzZXMgbmVlZGVkIHRvIG92ZXJyaWRlIGAudWktYnV0dG9uOmhvdmVyIC51aS1pY29uYCAqL1xuLnVpLWljb24tYmxhbmsudWktaWNvbi1ibGFuay51aS1pY29uLWJsYW5rIHtcblx0YmFja2dyb3VuZC1pbWFnZTogbm9uZTtcbn1cbi51aS1pY29uLWNhcmV0LTEtbiB7IGJhY2tncm91bmQtcG9zaXRpb246IDAgMDsgfVxuLnVpLWljb24tY2FyZXQtMS1uZSB7IGJhY2tncm91bmQtcG9zaXRpb246IC0xNnB4IDA7IH1cbi51aS1pY29uLWNhcmV0LTEtZSB7IGJhY2tncm91bmQtcG9zaXRpb246IC0zMnB4IDA7IH1cbi51aS1pY29uLWNhcmV0LTEtc2UgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtNDhweCAwOyB9XG4udWktaWNvbi1jYXJldC0xLXMgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtNjVweCAwOyB9XG4udWktaWNvbi1jYXJldC0xLXN3IHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTgwcHggMDsgfVxuLnVpLWljb24tY2FyZXQtMS13IHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTk2cHggMDsgfVxuLnVpLWljb24tY2FyZXQtMS1udyB7IGJhY2tncm91bmQtcG9zaXRpb246IC0xMTJweCAwOyB9XG4udWktaWNvbi1jYXJldC0yLW4tcyB7IGJhY2tncm91bmQtcG9zaXRpb246IC0xMjhweCAwOyB9XG4udWktaWNvbi1jYXJldC0yLWUtdyB7IGJhY2tncm91bmQtcG9zaXRpb246IC0xNDRweCAwOyB9XG4udWktaWNvbi10cmlhbmdsZS0xLW4geyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAwIC0xNnB4OyB9XG4udWktaWNvbi10cmlhbmdsZS0xLW5lIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTE2cHggLTE2cHg7IH1cbi51aS1pY29uLXRyaWFuZ2xlLTEtZSB7IGJhY2tncm91bmQtcG9zaXRpb246IC0zMnB4IC0xNnB4OyB9XG4udWktaWNvbi10cmlhbmdsZS0xLXNlIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTQ4cHggLTE2cHg7IH1cbi51aS1pY29uLXRyaWFuZ2xlLTEtcyB7IGJhY2tncm91bmQtcG9zaXRpb246IC02NXB4IC0xNnB4OyB9XG4udWktaWNvbi10cmlhbmdsZS0xLXN3IHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTgwcHggLTE2cHg7IH1cbi51aS1pY29uLXRyaWFuZ2xlLTEtdyB7IGJhY2tncm91bmQtcG9zaXRpb246IC05NnB4IC0xNnB4OyB9XG4udWktaWNvbi10cmlhbmdsZS0xLW53IHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTExMnB4IC0xNnB4OyB9XG4udWktaWNvbi10cmlhbmdsZS0yLW4tcyB7IGJhY2tncm91bmQtcG9zaXRpb246IC0xMjhweCAtMTZweDsgfVxuLnVpLWljb24tdHJpYW5nbGUtMi1lLXcgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtMTQ0cHggLTE2cHg7IH1cbi51aS1pY29uLWFycm93LTEtbiB7IGJhY2tncm91bmQtcG9zaXRpb246IDAgLTMycHg7IH1cbi51aS1pY29uLWFycm93LTEtbmUgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtMTZweCAtMzJweDsgfVxuLnVpLWljb24tYXJyb3ctMS1lIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTMycHggLTMycHg7IH1cbi51aS1pY29uLWFycm93LTEtc2UgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtNDhweCAtMzJweDsgfVxuLnVpLWljb24tYXJyb3ctMS1zIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTY1cHggLTMycHg7IH1cbi51aS1pY29uLWFycm93LTEtc3cgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtODBweCAtMzJweDsgfVxuLnVpLWljb24tYXJyb3ctMS13IHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTk2cHggLTMycHg7IH1cbi51aS1pY29uLWFycm93LTEtbncgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtMTEycHggLTMycHg7IH1cbi51aS1pY29uLWFycm93LTItbi1zIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTEyOHB4IC0zMnB4OyB9XG4udWktaWNvbi1hcnJvdy0yLW5lLXN3IHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTE0NHB4IC0zMnB4OyB9XG4udWktaWNvbi1hcnJvdy0yLWUtdyB7IGJhY2tncm91bmQtcG9zaXRpb246IC0xNjBweCAtMzJweDsgfVxuLnVpLWljb24tYXJyb3ctMi1zZS1udyB7IGJhY2tncm91bmQtcG9zaXRpb246IC0xNzZweCAtMzJweDsgfVxuLnVpLWljb24tYXJyb3dzdG9wLTEtbiB7IGJhY2tncm91bmQtcG9zaXRpb246IC0xOTJweCAtMzJweDsgfVxuLnVpLWljb24tYXJyb3dzdG9wLTEtZSB7IGJhY2tncm91bmQtcG9zaXRpb246IC0yMDhweCAtMzJweDsgfVxuLnVpLWljb24tYXJyb3dzdG9wLTEtcyB7IGJhY2tncm91bmQtcG9zaXRpb246IC0yMjRweCAtMzJweDsgfVxuLnVpLWljb24tYXJyb3dzdG9wLTEtdyB7IGJhY2tncm91bmQtcG9zaXRpb246IC0yNDBweCAtMzJweDsgfVxuLnVpLWljb24tYXJyb3d0aGljay0xLW4geyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAxcHggLTQ4cHg7IH1cbi51aS1pY29uLWFycm93dGhpY2stMS1uZSB7IGJhY2tncm91bmQtcG9zaXRpb246IC0xNnB4IC00OHB4OyB9XG4udWktaWNvbi1hcnJvd3RoaWNrLTEtZSB7IGJhY2tncm91bmQtcG9zaXRpb246IC0zMnB4IC00OHB4OyB9XG4udWktaWNvbi1hcnJvd3RoaWNrLTEtc2UgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtNDhweCAtNDhweDsgfVxuLnVpLWljb24tYXJyb3d0aGljay0xLXMgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtNjRweCAtNDhweDsgfVxuLnVpLWljb24tYXJyb3d0aGljay0xLXN3IHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTgwcHggLTQ4cHg7IH1cbi51aS1pY29uLWFycm93dGhpY2stMS13IHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTk2cHggLTQ4cHg7IH1cbi51aS1pY29uLWFycm93dGhpY2stMS1udyB7IGJhY2tncm91bmQtcG9zaXRpb246IC0xMTJweCAtNDhweDsgfVxuLnVpLWljb24tYXJyb3d0aGljay0yLW4tcyB7IGJhY2tncm91bmQtcG9zaXRpb246IC0xMjhweCAtNDhweDsgfVxuLnVpLWljb24tYXJyb3d0aGljay0yLW5lLXN3IHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTE0NHB4IC00OHB4OyB9XG4udWktaWNvbi1hcnJvd3RoaWNrLTItZS13IHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTE2MHB4IC00OHB4OyB9XG4udWktaWNvbi1hcnJvd3RoaWNrLTItc2UtbncgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtMTc2cHggLTQ4cHg7IH1cbi51aS1pY29uLWFycm93dGhpY2tzdG9wLTEtbiB7IGJhY2tncm91bmQtcG9zaXRpb246IC0xOTJweCAtNDhweDsgfVxuLnVpLWljb24tYXJyb3d0aGlja3N0b3AtMS1lIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTIwOHB4IC00OHB4OyB9XG4udWktaWNvbi1hcnJvd3RoaWNrc3RvcC0xLXMgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtMjI0cHggLTQ4cHg7IH1cbi51aS1pY29uLWFycm93dGhpY2tzdG9wLTEtdyB7IGJhY2tncm91bmQtcG9zaXRpb246IC0yNDBweCAtNDhweDsgfVxuLnVpLWljb24tYXJyb3dyZXR1cm50aGljay0xLXcgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAwIC02NHB4OyB9XG4udWktaWNvbi1hcnJvd3JldHVybnRoaWNrLTEtbiB7IGJhY2tncm91bmQtcG9zaXRpb246IC0xNnB4IC02NHB4OyB9XG4udWktaWNvbi1hcnJvd3JldHVybnRoaWNrLTEtZSB7IGJhY2tncm91bmQtcG9zaXRpb246IC0zMnB4IC02NHB4OyB9XG4udWktaWNvbi1hcnJvd3JldHVybnRoaWNrLTEtcyB7IGJhY2tncm91bmQtcG9zaXRpb246IC00OHB4IC02NHB4OyB9XG4udWktaWNvbi1hcnJvd3JldHVybi0xLXcgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtNjRweCAtNjRweDsgfVxuLnVpLWljb24tYXJyb3dyZXR1cm4tMS1uIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTgwcHggLTY0cHg7IH1cbi51aS1pY29uLWFycm93cmV0dXJuLTEtZSB7IGJhY2tncm91bmQtcG9zaXRpb246IC05NnB4IC02NHB4OyB9XG4udWktaWNvbi1hcnJvd3JldHVybi0xLXMgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtMTEycHggLTY0cHg7IH1cbi51aS1pY29uLWFycm93cmVmcmVzaC0xLXcgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtMTI4cHggLTY0cHg7IH1cbi51aS1pY29uLWFycm93cmVmcmVzaC0xLW4geyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtMTQ0cHggLTY0cHg7IH1cbi51aS1pY29uLWFycm93cmVmcmVzaC0xLWUgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtMTYwcHggLTY0cHg7IH1cbi51aS1pY29uLWFycm93cmVmcmVzaC0xLXMgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtMTc2cHggLTY0cHg7IH1cbi51aS1pY29uLWFycm93LTQgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAwIC04MHB4OyB9XG4udWktaWNvbi1hcnJvdy00LWRpYWcgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtMTZweCAtODBweDsgfVxuLnVpLWljb24tZXh0bGluayB7IGJhY2tncm91bmQtcG9zaXRpb246IC0zMnB4IC04MHB4OyB9XG4udWktaWNvbi1uZXd3aW4geyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtNDhweCAtODBweDsgfVxuLnVpLWljb24tcmVmcmVzaCB7IGJhY2tncm91bmQtcG9zaXRpb246IC02NHB4IC04MHB4OyB9XG4udWktaWNvbi1zaHVmZmxlIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTgwcHggLTgwcHg7IH1cbi51aS1pY29uLXRyYW5zZmVyLWUtdyB7IGJhY2tncm91bmQtcG9zaXRpb246IC05NnB4IC04MHB4OyB9XG4udWktaWNvbi10cmFuc2ZlcnRoaWNrLWUtdyB7IGJhY2tncm91bmQtcG9zaXRpb246IC0xMTJweCAtODBweDsgfVxuLnVpLWljb24tZm9sZGVyLWNvbGxhcHNlZCB7IGJhY2tncm91bmQtcG9zaXRpb246IDAgLTk2cHg7IH1cbi51aS1pY29uLWZvbGRlci1vcGVuIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTE2cHggLTk2cHg7IH1cbi51aS1pY29uLWRvY3VtZW50IHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTMycHggLTk2cHg7IH1cbi51aS1pY29uLWRvY3VtZW50LWIgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtNDhweCAtOTZweDsgfVxuLnVpLWljb24tbm90ZSB7IGJhY2tncm91bmQtcG9zaXRpb246IC02NHB4IC05NnB4OyB9XG4udWktaWNvbi1tYWlsLWNsb3NlZCB7IGJhY2tncm91bmQtcG9zaXRpb246IC04MHB4IC05NnB4OyB9XG4udWktaWNvbi1tYWlsLW9wZW4geyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtOTZweCAtOTZweDsgfVxuLnVpLWljb24tc3VpdGNhc2UgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtMTEycHggLTk2cHg7IH1cbi51aS1pY29uLWNvbW1lbnQgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtMTI4cHggLTk2cHg7IH1cbi51aS1pY29uLXBlcnNvbiB7IGJhY2tncm91bmQtcG9zaXRpb246IC0xNDRweCAtOTZweDsgfVxuLnVpLWljb24tcHJpbnQgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtMTYwcHggLTk2cHg7IH1cbi51aS1pY29uLXRyYXNoIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTE3NnB4IC05NnB4OyB9XG4udWktaWNvbi1sb2NrZWQgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtMTkycHggLTk2cHg7IH1cbi51aS1pY29uLXVubG9ja2VkIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTIwOHB4IC05NnB4OyB9XG4udWktaWNvbi1ib29rbWFyayB7IGJhY2tncm91bmQtcG9zaXRpb246IC0yMjRweCAtOTZweDsgfVxuLnVpLWljb24tdGFnIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTI0MHB4IC05NnB4OyB9XG4udWktaWNvbi1ob21lIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogMCAtMTEycHg7IH1cbi51aS1pY29uLWZsYWcgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtMTZweCAtMTEycHg7IH1cbi51aS1pY29uLWNhbGVuZGFyIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTMycHggLTExMnB4OyB9XG4udWktaWNvbi1jYXJ0IHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTQ4cHggLTExMnB4OyB9XG4udWktaWNvbi1wZW5jaWwgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtNjRweCAtMTEycHg7IH1cbi51aS1pY29uLWNsb2NrIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTgwcHggLTExMnB4OyB9XG4udWktaWNvbi1kaXNrIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTk2cHggLTExMnB4OyB9XG4udWktaWNvbi1jYWxjdWxhdG9yIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTExMnB4IC0xMTJweDsgfVxuLnVpLWljb24tem9vbWluIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTEyOHB4IC0xMTJweDsgfVxuLnVpLWljb24tem9vbW91dCB7IGJhY2tncm91bmQtcG9zaXRpb246IC0xNDRweCAtMTEycHg7IH1cbi51aS1pY29uLXNlYXJjaCB7IGJhY2tncm91bmQtcG9zaXRpb246IC0xNjBweCAtMTEycHg7IH1cbi51aS1pY29uLXdyZW5jaCB7IGJhY2tncm91bmQtcG9zaXRpb246IC0xNzZweCAtMTEycHg7IH1cbi51aS1pY29uLWdlYXIgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtMTkycHggLTExMnB4OyB9XG4udWktaWNvbi1oZWFydCB7IGJhY2tncm91bmQtcG9zaXRpb246IC0yMDhweCAtMTEycHg7IH1cbi51aS1pY29uLXN0YXIgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtMjI0cHggLTExMnB4OyB9XG4udWktaWNvbi1saW5rIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTI0MHB4IC0xMTJweDsgfVxuLnVpLWljb24tY2FuY2VsIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogMCAtMTI4cHg7IH1cbi51aS1pY29uLXBsdXMgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtMTZweCAtMTI4cHg7IH1cbi51aS1pY29uLXBsdXN0aGljayB7IGJhY2tncm91bmQtcG9zaXRpb246IC0zMnB4IC0xMjhweDsgfVxuLnVpLWljb24tbWludXMgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtNDhweCAtMTI4cHg7IH1cbi51aS1pY29uLW1pbnVzdGhpY2sgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtNjRweCAtMTI4cHg7IH1cbi51aS1pY29uLWNsb3NlIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTgwcHggLTEyOHB4OyB9XG4udWktaWNvbi1jbG9zZXRoaWNrIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTk2cHggLTEyOHB4OyB9XG4udWktaWNvbi1rZXkgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtMTEycHggLTEyOHB4OyB9XG4udWktaWNvbi1saWdodGJ1bGIgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtMTI4cHggLTEyOHB4OyB9XG4udWktaWNvbi1zY2lzc29ycyB7IGJhY2tncm91bmQtcG9zaXRpb246IC0xNDRweCAtMTI4cHg7IH1cbi51aS1pY29uLWNsaXBib2FyZCB7IGJhY2tncm91bmQtcG9zaXRpb246IC0xNjBweCAtMTI4cHg7IH1cbi51aS1pY29uLWNvcHkgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtMTc2cHggLTEyOHB4OyB9XG4udWktaWNvbi1jb250YWN0IHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTE5MnB4IC0xMjhweDsgfVxuLnVpLWljb24taW1hZ2UgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtMjA4cHggLTEyOHB4OyB9XG4udWktaWNvbi12aWRlbyB7IGJhY2tncm91bmQtcG9zaXRpb246IC0yMjRweCAtMTI4cHg7IH1cbi51aS1pY29uLXNjcmlwdCB7IGJhY2tncm91bmQtcG9zaXRpb246IC0yNDBweCAtMTI4cHg7IH1cbi51aS1pY29uLWFsZXJ0IHsgYmFja2dyb3VuZC1wb3NpdGlvbjogMCAtMTQ0cHg7IH1cbi51aS1pY29uLWluZm8geyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtMTZweCAtMTQ0cHg7IH1cbi51aS1pY29uLW5vdGljZSB7IGJhY2tncm91bmQtcG9zaXRpb246IC0zMnB4IC0xNDRweDsgfVxuLnVpLWljb24taGVscCB7IGJhY2tncm91bmQtcG9zaXRpb246IC00OHB4IC0xNDRweDsgfVxuLnVpLWljb24tY2hlY2sgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtNjRweCAtMTQ0cHg7IH1cbi51aS1pY29uLWJ1bGxldCB7IGJhY2tncm91bmQtcG9zaXRpb246IC04MHB4IC0xNDRweDsgfVxuLnVpLWljb24tcmFkaW8tb24geyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtOTZweCAtMTQ0cHg7IH1cbi51aS1pY29uLXJhZGlvLW9mZiB7IGJhY2tncm91bmQtcG9zaXRpb246IC0xMTJweCAtMTQ0cHg7IH1cbi51aS1pY29uLXBpbi13IHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTEyOHB4IC0xNDRweDsgfVxuLnVpLWljb24tcGluLXMgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtMTQ0cHggLTE0NHB4OyB9XG4udWktaWNvbi1wbGF5IHsgYmFja2dyb3VuZC1wb3NpdGlvbjogMCAtMTYwcHg7IH1cbi51aS1pY29uLXBhdXNlIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTE2cHggLTE2MHB4OyB9XG4udWktaWNvbi1zZWVrLW5leHQgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtMzJweCAtMTYwcHg7IH1cbi51aS1pY29uLXNlZWstcHJldiB7IGJhY2tncm91bmQtcG9zaXRpb246IC00OHB4IC0xNjBweDsgfVxuLnVpLWljb24tc2Vlay1lbmQgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtNjRweCAtMTYwcHg7IH1cbi51aS1pY29uLXNlZWstc3RhcnQgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtODBweCAtMTYwcHg7IH1cbi8qIHVpLWljb24tc2Vlay1maXJzdCBpcyBkZXByZWNhdGVkLCB1c2UgdWktaWNvbi1zZWVrLXN0YXJ0IGluc3RlYWQgKi9cbi51aS1pY29uLXNlZWstZmlyc3QgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtODBweCAtMTYwcHg7IH1cbi51aS1pY29uLXN0b3AgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtOTZweCAtMTYwcHg7IH1cbi51aS1pY29uLWVqZWN0IHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTExMnB4IC0xNjBweDsgfVxuLnVpLWljb24tdm9sdW1lLW9mZiB7IGJhY2tncm91bmQtcG9zaXRpb246IC0xMjhweCAtMTYwcHg7IH1cbi51aS1pY29uLXZvbHVtZS1vbiB7IGJhY2tncm91bmQtcG9zaXRpb246IC0xNDRweCAtMTYwcHg7IH1cbi51aS1pY29uLXBvd2VyIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogMCAtMTc2cHg7IH1cbi51aS1pY29uLXNpZ25hbC1kaWFnIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTE2cHggLTE3NnB4OyB9XG4udWktaWNvbi1zaWduYWwgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtMzJweCAtMTc2cHg7IH1cbi51aS1pY29uLWJhdHRlcnktMCB7IGJhY2tncm91bmQtcG9zaXRpb246IC00OHB4IC0xNzZweDsgfVxuLnVpLWljb24tYmF0dGVyeS0xIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTY0cHggLTE3NnB4OyB9XG4udWktaWNvbi1iYXR0ZXJ5LTIgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtODBweCAtMTc2cHg7IH1cbi51aS1pY29uLWJhdHRlcnktMyB7IGJhY2tncm91bmQtcG9zaXRpb246IC05NnB4IC0xNzZweDsgfVxuLnVpLWljb24tY2lyY2xlLXBsdXMgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAwIC0xOTJweDsgfVxuLnVpLWljb24tY2lyY2xlLW1pbnVzIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTE2cHggLTE5MnB4OyB9XG4udWktaWNvbi1jaXJjbGUtY2xvc2UgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtMzJweCAtMTkycHg7IH1cbi51aS1pY29uLWNpcmNsZS10cmlhbmdsZS1lIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTQ4cHggLTE5MnB4OyB9XG4udWktaWNvbi1jaXJjbGUtdHJpYW5nbGUtcyB7IGJhY2tncm91bmQtcG9zaXRpb246IC02NHB4IC0xOTJweDsgfVxuLnVpLWljb24tY2lyY2xlLXRyaWFuZ2xlLXcgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtODBweCAtMTkycHg7IH1cbi51aS1pY29uLWNpcmNsZS10cmlhbmdsZS1uIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTk2cHggLTE5MnB4OyB9XG4udWktaWNvbi1jaXJjbGUtYXJyb3ctZSB7IGJhY2tncm91bmQtcG9zaXRpb246IC0xMTJweCAtMTkycHg7IH1cbi51aS1pY29uLWNpcmNsZS1hcnJvdy1zIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTEyOHB4IC0xOTJweDsgfVxuLnVpLWljb24tY2lyY2xlLWFycm93LXcgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtMTQ0cHggLTE5MnB4OyB9XG4udWktaWNvbi1jaXJjbGUtYXJyb3ctbiB7IGJhY2tncm91bmQtcG9zaXRpb246IC0xNjBweCAtMTkycHg7IH1cbi51aS1pY29uLWNpcmNsZS16b29taW4geyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtMTc2cHggLTE5MnB4OyB9XG4udWktaWNvbi1jaXJjbGUtem9vbW91dCB7IGJhY2tncm91bmQtcG9zaXRpb246IC0xOTJweCAtMTkycHg7IH1cbi51aS1pY29uLWNpcmNsZS1jaGVjayB7IGJhY2tncm91bmQtcG9zaXRpb246IC0yMDhweCAtMTkycHg7IH1cbi51aS1pY29uLWNpcmNsZXNtYWxsLXBsdXMgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAwIC0yMDhweDsgfVxuLnVpLWljb24tY2lyY2xlc21hbGwtbWludXMgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtMTZweCAtMjA4cHg7IH1cbi51aS1pY29uLWNpcmNsZXNtYWxsLWNsb3NlIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTMycHggLTIwOHB4OyB9XG4udWktaWNvbi1zcXVhcmVzbWFsbC1wbHVzIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTQ4cHggLTIwOHB4OyB9XG4udWktaWNvbi1zcXVhcmVzbWFsbC1taW51cyB7IGJhY2tncm91bmQtcG9zaXRpb246IC02NHB4IC0yMDhweDsgfVxuLnVpLWljb24tc3F1YXJlc21hbGwtY2xvc2UgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtODBweCAtMjA4cHg7IH1cbi51aS1pY29uLWdyaXAtZG90dGVkLXZlcnRpY2FsIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogMCAtMjI0cHg7IH1cbi51aS1pY29uLWdyaXAtZG90dGVkLWhvcml6b250YWwgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtMTZweCAtMjI0cHg7IH1cbi51aS1pY29uLWdyaXAtc29saWQtdmVydGljYWwgeyBiYWNrZ3JvdW5kLXBvc2l0aW9uOiAtMzJweCAtMjI0cHg7IH1cbi51aS1pY29uLWdyaXAtc29saWQtaG9yaXpvbnRhbCB7IGJhY2tncm91bmQtcG9zaXRpb246IC00OHB4IC0yMjRweDsgfVxuLnVpLWljb24tZ3JpcHNtYWxsLWRpYWdvbmFsLXNlIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTY0cHggLTIyNHB4OyB9XG4udWktaWNvbi1ncmlwLWRpYWdvbmFsLXNlIHsgYmFja2dyb3VuZC1wb3NpdGlvbjogLTgwcHggLTIyNHB4OyB9XG5cblxuLyogTWlzYyB2aXN1YWxzXG4tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tKi9cblxuLyogQ29ybmVyIHJhZGl1cyAqL1xuLnVpLWNvcm5lci1hbGwsXG4udWktY29ybmVyLXRvcCxcbi51aS1jb3JuZXItbGVmdCxcbi51aS1jb3JuZXItdGwge1xuXHRib3JkZXItdG9wLWxlZnQtcmFkaXVzOiAzcHg7XG59XG4udWktY29ybmVyLWFsbCxcbi51aS1jb3JuZXItdG9wLFxuLnVpLWNvcm5lci1yaWdodCxcbi51aS1jb3JuZXItdHIge1xuXHRib3JkZXItdG9wLXJpZ2h0LXJhZGl1czogM3B4O1xufVxuLnVpLWNvcm5lci1hbGwsXG4udWktY29ybmVyLWJvdHRvbSxcbi51aS1jb3JuZXItbGVmdCxcbi51aS1jb3JuZXItYmwge1xuXHRib3JkZXItYm90dG9tLWxlZnQtcmFkaXVzOiAzcHg7XG59XG4udWktY29ybmVyLWFsbCxcbi51aS1jb3JuZXItYm90dG9tLFxuLnVpLWNvcm5lci1yaWdodCxcbi51aS1jb3JuZXItYnIge1xuXHRib3JkZXItYm90dG9tLXJpZ2h0LXJhZGl1czogM3B4O1xufVxuXG4vKiBPdmVybGF5cyAqL1xuLnVpLXdpZGdldC1vdmVybGF5IHtcblx0YmFja2dyb3VuZDogI2FhYWFhYTtcblx0b3BhY2l0eTogLjAwMztcblx0LW1zLWZpbHRlcjogXCJhbHBoYShvcGFjaXR5PS4zKVwiOyAvKiBzdXBwb3J0OiBJRTggKi9cbn1cbi51aS13aWRnZXQtc2hhZG93IHtcblx0LXdlYmtpdC1ib3gtc2hhZG93OiAwcHggMHB4IDVweCAjNjY2NjY2O1xuXHRib3gtc2hhZG93OiAwcHggMHB4IDVweCAjNjY2NjY2O1xufVxuIl0sInNvdXJjZVJvb3QiOiIifQ== */</style><style>/*
Version: @@ver@@ Timestamp: @@timestamp@@
*/
.select2-container {
margin: 0;
position: relative;
display: inline-block;
/* inline-block for ie7 */
zoom: 1;
*display: inline;
vertical-align: middle;
}

.select2-container,
.select2-drop,
.select2-search,
.select2-search input {
/*
Force border-box so that % widths fit the parent
container without overlap because of margin/padding.
More Info : http://www.quirksmode.org/css/box.html
*/
-webkit-box-sizing: border-box; /* webkit */
 -moz-box-sizing: border-box; /* firefox */
      box-sizing: border-box; /* css3 */
}

.select2-container .select2-choice {
display: block;
height: 26px;
padding: 0 0 0 8px;
overflow: hidden;
position: relative;

border: 1px solid #aaa;
white-space: nowrap;
line-height: 26px;
color: #444;
text-decoration: none;

border-radius: 4px;

background-clip: padding-box;

-webkit-touch-callout: none;
  -webkit-user-select: none;
     -moz-user-select: none;
      -ms-user-select: none;
          user-select: none;

background-color: #fff;
background-image: -webkit-gradient(linear, left bottom, left top, color-stop(0, #eee), color-stop(0.5, #fff));
background-image: -webkit-linear-gradient(center bottom, #eee 0%, #fff 50%);
background-image: -moz-linear-gradient(center bottom, #eee 0%, #fff 50%);
filter: progid:DXImageTransform.Microsoft.gradient(startColorstr = '#ffffff', endColorstr = '#eeeeee', GradientType = 0);
background-image: linear-gradient(to top, #eee 0%, #fff 50%);
}

html[dir="rtl"] .select2-container .select2-choice {
padding: 0 8px 0 0;
}

.select2-container.select2-drop-above .select2-choice {
border-bottom-color: #aaa;

border-radius: 0 0 4px 4px;

background-image: -webkit-gradient(linear, left bottom, left top, color-stop(0, #eee), color-stop(0.9, #fff));
background-image: -webkit-linear-gradient(center bottom, #eee 0%, #fff 90%);
background-image: -moz-linear-gradient(center bottom, #eee 0%, #fff 90%);
filter: progid:DXImageTransform.Microsoft.gradient(startColorstr='#ffffff', endColorstr='#eeeeee', GradientType=0);
background-image: linear-gradient(to bottom, #eee 0%, #fff 90%);
}

.select2-container.select2-allowclear .select2-choice .select2-chosen {
margin-right: 42px;
}

.select2-container .select2-choice > .select2-chosen {
margin-right: 26px;
display: block;
overflow: hidden;

white-space: nowrap;

text-overflow: ellipsis;
float: none;
width: auto;
}

html[dir="rtl"] .select2-container .select2-choice > .select2-chosen {
margin-left: 26px;
margin-right: 0;
}

.select2-container .select2-choice abbr {
display: none;
width: 12px;
height: 12px;
position: absolute;
right: 24px;
top: 8px;

font-size: 1px;
text-decoration: none;

border: 0;
background: url(data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAADwAAAAoCAYAAACiu5n/AAACLElEQVR42u3Zz0sUYRzH8bUISoyF1i5iXSooyYgOEXapZNYNojwU/aAfUAT9A4YhUgdxt1To0KFIBCMIvEcUEXntUtivpYuUhYFIdDBMmD69he/hObgsbSnb13ngdZjZhX3eO8/MDrMpSctKErwsg//HUSgU7uNYsB3hHla4CybqEoRPaMJGFCEMewxuxnsIk5iALPqg1yVdj9eQGUdjiuE1eAs+QOYztrsMJqwFk8EyHguW95klD+ZD08gsYvBFCBPYgHXBOT1UNpg3ncQpnAicRbrCCQ3j8SIf5QvYEWxvxnlb0mWDr0MIvcOaCiayC78gRKmlH+WDbaIjkJnDzgq/+VHIvMWqag3ehBkIAxXGdkAIDVRlsE24H9//4ty9hju4Hej710c5m83WYging32HMYjMnwSvx75UlQ+iOiDEaEMLZiA8dPc7TFQDnkGYxQ8Iz9Hs8k4riqIa4l5ApojVbm8tiduPL5CZRs5lMGFH8DNYxo+C5d3tMfgohJeow0qMQujxuqRb0RBsZ3DA2ZIuP5LgJDgJToKr4ZHOWjTOy+fzNa6DiezCFGReod1lMGF3IYzjMm5B5rirYIJyEJ4iHezfjW+YRr2n4EHE2LrAa1cg5DwFj2DWLlKljn67p+B+CIdKPAaOsddTcBOEKbTZvjp0Qvjo8Sp9DjJFfIVMjBsef4f34AHeYAxX0VfqMbDnfw97IXMTta6DLbobcxBa3Qdb9BPE2LZQ8G98530ecQi/2QAAAABJRU5ErkJggg==) right top no-repeat;
cursor: pointer;
outline: 0;
}

.select2-container.select2-allowclear .select2-choice abbr {
display: inline-block;
}

.select2-container .select2-choice abbr:hover {
background-position: right -11px;
cursor: pointer;
}

.select2-drop-mask {
border: 0;
margin: 0;
padding: 0;
position: fixed;
left: 0;
top: 0;
min-height: 100%;
min-width: 100%;
height: auto;
width: auto;
opacity: 0;
z-index: 9998;
/* styles required for IE to work */
background-color: #fff;
filter: alpha(opacity=0);
}

.select2-drop {
width: 100%;
margin-top: -1px;
position: absolute;
z-index: 9999;
top: 100%;

background: #fff;
color: #000;
border: 1px solid #aaa;
border-top: 0;

border-radius: 0 0 4px 4px;

-webkit-box-shadow: 0 4px 5px rgba(0, 0, 0, .15);
        box-shadow: 0 4px 5px rgba(0, 0, 0, .15);
}

.select2-drop.select2-drop-above {
margin-top: 1px;
border-top: 1px solid #aaa;
border-bottom: 0;

border-radius: 4px 4px 0 0;

-webkit-box-shadow: 0 -4px 5px rgba(0, 0, 0, .15);
        box-shadow: 0 -4px 5px rgba(0, 0, 0, .15);
}

.select2-drop-active {
border: 1px solid #5897fb;
border-top: none;
}

.select2-drop.select2-drop-above.select2-drop-active {
border-top: 1px solid #5897fb;
}

.select2-drop-auto-width {
border-top: 1px solid #aaa;
width: auto;
}

.select2-drop-auto-width .select2-search {
padding-top: 4px;
}

.select2-container .select2-choice .select2-arrow {
display: inline-block;
width: 18px;
height: 100%;
position: absolute;
right: 0;
top: 0;

border-left: 1px solid #aaa;
border-radius: 0 4px 4px 0;

background-clip: padding-box;

background: #ccc;
background-image: -webkit-gradient(linear, left bottom, left top, color-stop(0, #ccc), color-stop(0.6, #eee));
background-image: -webkit-linear-gradient(center bottom, #ccc 0%, #eee 60%);
background-image: -moz-linear-gradient(center bottom, #ccc 0%, #eee 60%);
filter: progid:DXImageTransform.Microsoft.gradient(startColorstr = '#eeeeee', endColorstr = '#cccccc', GradientType = 0);
background-image: linear-gradient(to top, #ccc 0%, #eee 60%);
}

html[dir="rtl"] .select2-container .select2-choice .select2-arrow {
left: 0;
right: auto;

border-left: none;
border-right: 1px solid #aaa;
border-radius: 4px 0 0 4px;
}

.select2-container .select2-choice .select2-arrow b {
display: block;
width: 100%;
height: 100%;
background: url(data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAADwAAAAoCAYAAACiu5n/AAACLElEQVR42u3Zz0sUYRzH8bUISoyF1i5iXSooyYgOEXapZNYNojwU/aAfUAT9A4YhUgdxt1To0KFIBCMIvEcUEXntUtivpYuUhYFIdDBMmD69he/hObgsbSnb13ngdZjZhX3eO8/MDrMpSctKErwsg//HUSgU7uNYsB3hHla4CybqEoRPaMJGFCEMewxuxnsIk5iALPqg1yVdj9eQGUdjiuE1eAs+QOYztrsMJqwFk8EyHguW95klD+ZD08gsYvBFCBPYgHXBOT1UNpg3ncQpnAicRbrCCQ3j8SIf5QvYEWxvxnlb0mWDr0MIvcOaCiayC78gRKmlH+WDbaIjkJnDzgq/+VHIvMWqag3ehBkIAxXGdkAIDVRlsE24H9//4ty9hju4Hej710c5m83WYging32HMYjMnwSvx75UlQ+iOiDEaEMLZiA8dPc7TFQDnkGYxQ8Iz9Hs8k4riqIa4l5ApojVbm8tiduPL5CZRs5lMGFH8DNYxo+C5d3tMfgohJeow0qMQujxuqRb0RBsZ3DA2ZIuP5LgJDgJToKr4ZHOWjTOy+fzNa6DiezCFGReod1lMGF3IYzjMm5B5rirYIJyEJ4iHezfjW+YRr2n4EHE2LrAa1cg5DwFj2DWLlKljn67p+B+CIdKPAaOsddTcBOEKbTZvjp0Qvjo8Sp9DjJFfIVMjBsef4f34AHeYAxX0VfqMbDnfw97IXMTta6DLbobcxBa3Qdb9BPE2LZQ8G98530ecQi/2QAAAABJRU5ErkJggg==) no-repeat 0 1px;
}

html[dir="rtl"] .select2-container .select2-choice .select2-arrow b {
background-position: 2px 1px;
}

.select2-search {
display: inline-block;
width: 100%;
min-height: 26px;
margin: 0;
padding-left: 4px;
padding-right: 4px;

position: relative;
z-index: 10000;

white-space: nowrap;
}

.select2-search input {
width: 100%;
height: auto !important;
min-height: 26px;
padding: 4px 20px 4px 5px;
margin: 0;

outline: 0;
font-family: sans-serif;
font-size: 1em;

border: 1px solid #aaa;
border-radius: 0;

-webkit-box-shadow: none;
        box-shadow: none;

background: #fff url(data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAADwAAAAoCAYAAACiu5n/AAACLElEQVR42u3Zz0sUYRzH8bUISoyF1i5iXSooyYgOEXapZNYNojwU/aAfUAT9A4YhUgdxt1To0KFIBCMIvEcUEXntUtivpYuUhYFIdDBMmD69he/hObgsbSnb13ngdZjZhX3eO8/MDrMpSctKErwsg//HUSgU7uNYsB3hHla4CybqEoRPaMJGFCEMewxuxnsIk5iALPqg1yVdj9eQGUdjiuE1eAs+QOYztrsMJqwFk8EyHguW95klD+ZD08gsYvBFCBPYgHXBOT1UNpg3ncQpnAicRbrCCQ3j8SIf5QvYEWxvxnlb0mWDr0MIvcOaCiayC78gRKmlH+WDbaIjkJnDzgq/+VHIvMWqag3ehBkIAxXGdkAIDVRlsE24H9//4ty9hju4Hej710c5m83WYging32HMYjMnwSvx75UlQ+iOiDEaEMLZiA8dPc7TFQDnkGYxQ8Iz9Hs8k4riqIa4l5ApojVbm8tiduPL5CZRs5lMGFH8DNYxo+C5d3tMfgohJeow0qMQujxuqRb0RBsZ3DA2ZIuP5LgJDgJToKr4ZHOWjTOy+fzNa6DiezCFGReod1lMGF3IYzjMm5B5rirYIJyEJ4iHezfjW+YRr2n4EHE2LrAa1cg5DwFj2DWLlKljn67p+B+CIdKPAaOsddTcBOEKbTZvjp0Qvjo8Sp9DjJFfIVMjBsef4f34AHeYAxX0VfqMbDnfw97IXMTta6DLbobcxBa3Qdb9BPE2LZQ8G98530ecQi/2QAAAABJRU5ErkJggg==) no-repeat 100% -22px;
background: url(data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAADwAAAAoCAYAAACiu5n/AAACLElEQVR42u3Zz0sUYRzH8bUISoyF1i5iXSooyYgOEXapZNYNojwU/aAfUAT9A4YhUgdxt1To0KFIBCMIvEcUEXntUtivpYuUhYFIdDBMmD69he/hObgsbSnb13ngdZjZhX3eO8/MDrMpSctKErwsg//HUSgU7uNYsB3hHla4CybqEoRPaMJGFCEMewxuxnsIk5iALPqg1yVdj9eQGUdjiuE1eAs+QOYztrsMJqwFk8EyHguW95klD+ZD08gsYvBFCBPYgHXBOT1UNpg3ncQpnAicRbrCCQ3j8SIf5QvYEWxvxnlb0mWDr0MIvcOaCiayC78gRKmlH+WDbaIjkJnDzgq/+VHIvMWqag3ehBkIAxXGdkAIDVRlsE24H9//4ty9hju4Hej710c5m83WYging32HMYjMnwSvx75UlQ+iOiDEaEMLZiA8dPc7TFQDnkGYxQ8Iz9Hs8k4riqIa4l5ApojVbm8tiduPL5CZRs5lMGFH8DNYxo+C5d3tMfgohJeow0qMQujxuqRb0RBsZ3DA2ZIuP5LgJDgJToKr4ZHOWjTOy+fzNa6DiezCFGReod1lMGF3IYzjMm5B5rirYIJyEJ4iHezfjW+YRr2n4EHE2LrAa1cg5DwFj2DWLlKljn67p+B+CIdKPAaOsddTcBOEKbTZvjp0Qvjo8Sp9DjJFfIVMjBsef4f34AHeYAxX0VfqMbDnfw97IXMTta6DLbobcxBa3Qdb9BPE2LZQ8G98530ecQi/2QAAAABJRU5ErkJggg==) no-repeat 100% -22px, -webkit-gradient(linear, left bottom, left top, color-stop(0.85, #fff), color-stop(0.99, #eee));
background: url(data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAADwAAAAoCAYAAACiu5n/AAACLElEQVR42u3Zz0sUYRzH8bUISoyF1i5iXSooyYgOEXapZNYNojwU/aAfUAT9A4YhUgdxt1To0KFIBCMIvEcUEXntUtivpYuUhYFIdDBMmD69he/hObgsbSnb13ngdZjZhX3eO8/MDrMpSctKErwsg//HUSgU7uNYsB3hHla4CybqEoRPaMJGFCEMewxuxnsIk5iALPqg1yVdj9eQGUdjiuE1eAs+QOYztrsMJqwFk8EyHguW95klD+ZD08gsYvBFCBPYgHXBOT1UNpg3ncQpnAicRbrCCQ3j8SIf5QvYEWxvxnlb0mWDr0MIvcOaCiayC78gRKmlH+WDbaIjkJnDzgq/+VHIvMWqag3ehBkIAxXGdkAIDVRlsE24H9//4ty9hju4Hej710c5m83WYging32HMYjMnwSvx75UlQ+iOiDEaEMLZiA8dPc7TFQDnkGYxQ8Iz9Hs8k4riqIa4l5ApojVbm8tiduPL5CZRs5lMGFH8DNYxo+C5d3tMfgohJeow0qMQujxuqRb0RBsZ3DA2ZIuP5LgJDgJToKr4ZHOWjTOy+fzNa6DiezCFGReod1lMGF3IYzjMm5B5rirYIJyEJ4iHezfjW+YRr2n4EHE2LrAa1cg5DwFj2DWLlKljn67p+B+CIdKPAaOsddTcBOEKbTZvjp0Qvjo8Sp9DjJFfIVMjBsef4f34AHeYAxX0VfqMbDnfw97IXMTta6DLbobcxBa3Qdb9BPE2LZQ8G98530ecQi/2QAAAABJRU5ErkJggg==) no-repeat 100% -22px, -webkit-linear-gradient(center bottom, #fff 85%, #eee 99%);
background: url(data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAADwAAAAoCAYAAACiu5n/AAACLElEQVR42u3Zz0sUYRzH8bUISoyF1i5iXSooyYgOEXapZNYNojwU/aAfUAT9A4YhUgdxt1To0KFIBCMIvEcUEXntUtivpYuUhYFIdDBMmD69he/hObgsbSnb13ngdZjZhX3eO8/MDrMpSctKErwsg//HUSgU7uNYsB3hHla4CybqEoRPaMJGFCEMewxuxnsIk5iALPqg1yVdj9eQGUdjiuE1eAs+QOYztrsMJqwFk8EyHguW95klD+ZD08gsYvBFCBPYgHXBOT1UNpg3ncQpnAicRbrCCQ3j8SIf5QvYEWxvxnlb0mWDr0MIvcOaCiayC78gRKmlH+WDbaIjkJnDzgq/+VHIvMWqag3ehBkIAxXGdkAIDVRlsE24H9//4ty9hju4Hej710c5m83WYging32HMYjMnwSvx75UlQ+iOiDEaEMLZiA8dPc7TFQDnkGYxQ8Iz9Hs8k4riqIa4l5ApojVbm8tiduPL5CZRs5lMGFH8DNYxo+C5d3tMfgohJeow0qMQujxuqRb0RBsZ3DA2ZIuP5LgJDgJToKr4ZHOWjTOy+fzNa6DiezCFGReod1lMGF3IYzjMm5B5rirYIJyEJ4iHezfjW+YRr2n4EHE2LrAa1cg5DwFj2DWLlKljn67p+B+CIdKPAaOsddTcBOEKbTZvjp0Qvjo8Sp9DjJFfIVMjBsef4f34AHeYAxX0VfqMbDnfw97IXMTta6DLbobcxBa3Qdb9BPE2LZQ8G98530ecQi/2QAAAABJRU5ErkJggg==) no-repeat 100% -22px, -moz-linear-gradient(center bottom, #fff 85%, #eee 99%);
background: url(data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAADwAAAAoCAYAAACiu5n/AAACLElEQVR42u3Zz0sUYRzH8bUISoyF1i5iXSooyYgOEXapZNYNojwU/aAfUAT9A4YhUgdxt1To0KFIBCMIvEcUEXntUtivpYuUhYFIdDBMmD69he/hObgsbSnb13ngdZjZhX3eO8/MDrMpSctKErwsg//HUSgU7uNYsB3hHla4CybqEoRPaMJGFCEMewxuxnsIk5iALPqg1yVdj9eQGUdjiuE1eAs+QOYztrsMJqwFk8EyHguW95klD+ZD08gsYvBFCBPYgHXBOT1UNpg3ncQpnAicRbrCCQ3j8SIf5QvYEWxvxnlb0mWDr0MIvcOaCiayC78gRKmlH+WDbaIjkJnDzgq/+VHIvMWqag3ehBkIAxXGdkAIDVRlsE24H9//4ty9hju4Hej710c5m83WYging32HMYjMnwSvx75UlQ+iOiDEaEMLZiA8dPc7TFQDnkGYxQ8Iz9Hs8k4riqIa4l5ApojVbm8tiduPL5CZRs5lMGFH8DNYxo+C5d3tMfgohJeow0qMQujxuqRb0RBsZ3DA2ZIuP5LgJDgJToKr4ZHOWjTOy+fzNa6DiezCFGReod1lMGF3IYzjMm5B5rirYIJyEJ4iHezfjW+YRr2n4EHE2LrAa1cg5DwFj2DWLlKljn67p+B+CIdKPAaOsddTcBOEKbTZvjp0Qvjo8Sp9DjJFfIVMjBsef4f34AHeYAxX0VfqMbDnfw97IXMTta6DLbobcxBa3Qdb9BPE2LZQ8G98530ecQi/2QAAAABJRU5ErkJggg==) no-repeat 100% -22px, linear-gradient(to bottom, #fff 85%, #eee 99%) 0 0;
}

html[dir="rtl"] .select2-search input {
padding: 4px 5px 4px 20px;

background: #fff url(data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAADwAAAAoCAYAAACiu5n/AAACLElEQVR42u3Zz0sUYRzH8bUISoyF1i5iXSooyYgOEXapZNYNojwU/aAfUAT9A4YhUgdxt1To0KFIBCMIvEcUEXntUtivpYuUhYFIdDBMmD69he/hObgsbSnb13ngdZjZhX3eO8/MDrMpSctKErwsg//HUSgU7uNYsB3hHla4CybqEoRPaMJGFCEMewxuxnsIk5iALPqg1yVdj9eQGUdjiuE1eAs+QOYztrsMJqwFk8EyHguW95klD+ZD08gsYvBFCBPYgHXBOT1UNpg3ncQpnAicRbrCCQ3j8SIf5QvYEWxvxnlb0mWDr0MIvcOaCiayC78gRKmlH+WDbaIjkJnDzgq/+VHIvMWqag3ehBkIAxXGdkAIDVRlsE24H9//4ty9hju4Hej710c5m83WYging32HMYjMnwSvx75UlQ+iOiDEaEMLZiA8dPc7TFQDnkGYxQ8Iz9Hs8k4riqIa4l5ApojVbm8tiduPL5CZRs5lMGFH8DNYxo+C5d3tMfgohJeow0qMQujxuqRb0RBsZ3DA2ZIuP5LgJDgJToKr4ZHOWjTOy+fzNa6DiezCFGReod1lMGF3IYzjMm5B5rirYIJyEJ4iHezfjW+YRr2n4EHE2LrAa1cg5DwFj2DWLlKljn67p+B+CIdKPAaOsddTcBOEKbTZvjp0Qvjo8Sp9DjJFfIVMjBsef4f34AHeYAxX0VfqMbDnfw97IXMTta6DLbobcxBa3Qdb9BPE2LZQ8G98530ecQi/2QAAAABJRU5ErkJggg==) no-repeat -37px -22px;
background: url(data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAADwAAAAoCAYAAACiu5n/AAACLElEQVR42u3Zz0sUYRzH8bUISoyF1i5iXSooyYgOEXapZNYNojwU/aAfUAT9A4YhUgdxt1To0KFIBCMIvEcUEXntUtivpYuUhYFIdDBMmD69he/hObgsbSnb13ngdZjZhX3eO8/MDrMpSctKErwsg//HUSgU7uNYsB3hHla4CybqEoRPaMJGFCEMewxuxnsIk5iALPqg1yVdj9eQGUdjiuE1eAs+QOYztrsMJqwFk8EyHguW95klD+ZD08gsYvBFCBPYgHXBOT1UNpg3ncQpnAicRbrCCQ3j8SIf5QvYEWxvxnlb0mWDr0MIvcOaCiayC78gRKmlH+WDbaIjkJnDzgq/+VHIvMWqag3ehBkIAxXGdkAIDVRlsE24H9//4ty9hju4Hej710c5m83WYging32HMYjMnwSvx75UlQ+iOiDEaEMLZiA8dPc7TFQDnkGYxQ8Iz9Hs8k4riqIa4l5ApojVbm8tiduPL5CZRs5lMGFH8DNYxo+C5d3tMfgohJeow0qMQujxuqRb0RBsZ3DA2ZIuP5LgJDgJToKr4ZHOWjTOy+fzNa6DiezCFGReod1lMGF3IYzjMm5B5rirYIJyEJ4iHezfjW+YRr2n4EHE2LrAa1cg5DwFj2DWLlKljn67p+B+CIdKPAaOsddTcBOEKbTZvjp0Qvjo8Sp9DjJFfIVMjBsef4f34AHeYAxX0VfqMbDnfw97IXMTta6DLbobcxBa3Qdb9BPE2LZQ8G98530ecQi/2QAAAABJRU5ErkJggg==) no-repeat -37px -22px, -webkit-gradient(linear, left bottom, left top, color-stop(0.85, #fff), color-stop(0.99, #eee));
background: url(data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAADwAAAAoCAYAAACiu5n/AAACLElEQVR42u3Zz0sUYRzH8bUISoyF1i5iXSooyYgOEXapZNYNojwU/aAfUAT9A4YhUgdxt1To0KFIBCMIvEcUEXntUtivpYuUhYFIdDBMmD69he/hObgsbSnb13ngdZjZhX3eO8/MDrMpSctKErwsg//HUSgU7uNYsB3hHla4CybqEoRPaMJGFCEMewxuxnsIk5iALPqg1yVdj9eQGUdjiuE1eAs+QOYztrsMJqwFk8EyHguW95klD+ZD08gsYvBFCBPYgHXBOT1UNpg3ncQpnAicRbrCCQ3j8SIf5QvYEWxvxnlb0mWDr0MIvcOaCiayC78gRKmlH+WDbaIjkJnDzgq/+VHIvMWqag3ehBkIAxXGdkAIDVRlsE24H9//4ty9hju4Hej710c5m83WYging32HMYjMnwSvx75UlQ+iOiDEaEMLZiA8dPc7TFQDnkGYxQ8Iz9Hs8k4riqIa4l5ApojVbm8tiduPL5CZRs5lMGFH8DNYxo+C5d3tMfgohJeow0qMQujxuqRb0RBsZ3DA2ZIuP5LgJDgJToKr4ZHOWjTOy+fzNa6DiezCFGReod1lMGF3IYzjMm5B5rirYIJyEJ4iHezfjW+YRr2n4EHE2LrAa1cg5DwFj2DWLlKljn67p+B+CIdKPAaOsddTcBOEKbTZvjp0Qvjo8Sp9DjJFfIVMjBsef4f34AHeYAxX0VfqMbDnfw97IXMTta6DLbobcxBa3Qdb9BPE2LZQ8G98530ecQi/2QAAAABJRU5ErkJggg==) no-repeat -37px -22px, -webkit-linear-gradient(center bottom, #fff 85%, #eee 99%);
background: url(data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAADwAAAAoCAYAAACiu5n/AAACLElEQVR42u3Zz0sUYRzH8bUISoyF1i5iXSooyYgOEXapZNYNojwU/aAfUAT9A4YhUgdxt1To0KFIBCMIvEcUEXntUtivpYuUhYFIdDBMmD69he/hObgsbSnb13ngdZjZhX3eO8/MDrMpSctKErwsg//HUSgU7uNYsB3hHla4CybqEoRPaMJGFCEMewxuxnsIk5iALPqg1yVdj9eQGUdjiuE1eAs+QOYztrsMJqwFk8EyHguW95klD+ZD08gsYvBFCBPYgHXBOT1UNpg3ncQpnAicRbrCCQ3j8SIf5QvYEWxvxnlb0mWDr0MIvcOaCiayC78gRKmlH+WDbaIjkJnDzgq/+VHIvMWqag3ehBkIAxXGdkAIDVRlsE24H9//4ty9hju4Hej710c5m83WYging32HMYjMnwSvx75UlQ+iOiDEaEMLZiA8dPc7TFQDnkGYxQ8Iz9Hs8k4riqIa4l5ApojVbm8tiduPL5CZRs5lMGFH8DNYxo+C5d3tMfgohJeow0qMQujxuqRb0RBsZ3DA2ZIuP5LgJDgJToKr4ZHOWjTOy+fzNa6DiezCFGReod1lMGF3IYzjMm5B5rirYIJyEJ4iHezfjW+YRr2n4EHE2LrAa1cg5DwFj2DWLlKljn67p+B+CIdKPAaOsddTcBOEKbTZvjp0Qvjo8Sp9DjJFfIVMjBsef4f34AHeYAxX0VfqMbDnfw97IXMTta6DLbobcxBa3Qdb9BPE2LZQ8G98530ecQi/2QAAAABJRU5ErkJggg==) no-repeat -37px -22px, -moz-linear-gradient(center bottom, #fff 85%, #eee 99%);
background: url(data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAADwAAAAoCAYAAACiu5n/AAACLElEQVR42u3Zz0sUYRzH8bUISoyF1i5iXSooyYgOEXapZNYNojwU/aAfUAT9A4YhUgdxt1To0KFIBCMIvEcUEXntUtivpYuUhYFIdDBMmD69he/hObgsbSnb13ngdZjZhX3eO8/MDrMpSctKErwsg//HUSgU7uNYsB3hHla4CybqEoRPaMJGFCEMewxuxnsIk5iALPqg1yVdj9eQGUdjiuE1eAs+QOYztrsMJqwFk8EyHguW95klD+ZD08gsYvBFCBPYgHXBOT1UNpg3ncQpnAicRbrCCQ3j8SIf5QvYEWxvxnlb0mWDr0MIvcOaCiayC78gRKmlH+WDbaIjkJnDzgq/+VHIvMWqag3ehBkIAxXGdkAIDVRlsE24H9//4ty9hju4Hej710c5m83WYging32HMYjMnwSvx75UlQ+iOiDEaEMLZiA8dPc7TFQDnkGYxQ8Iz9Hs8k4riqIa4l5ApojVbm8tiduPL5CZRs5lMGFH8DNYxo+C5d3tMfgohJeow0qMQujxuqRb0RBsZ3DA2ZIuP5LgJDgJToKr4ZHOWjTOy+fzNa6DiezCFGReod1lMGF3IYzjMm5B5rirYIJyEJ4iHezfjW+YRr2n4EHE2LrAa1cg5DwFj2DWLlKljn67p+B+CIdKPAaOsddTcBOEKbTZvjp0Qvjo8Sp9DjJFfIVMjBsef4f34AHeYAxX0VfqMbDnfw97IXMTta6DLbobcxBa3Qdb9BPE2LZQ8G98530ecQi/2QAAAABJRU5ErkJggg==) no-repeat -37px -22px, linear-gradient(to bottom, #fff 85%, #eee 99%) 0 0;
}

.select2-drop.select2-drop-above .select2-search input {
margin-top: 4px;
}

.select2-search input.select2-active {
background: #fff url(data:image/gif;base64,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) no-repeat 100%;
background: url(data:image/gif;base64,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) no-repeat 100%, -webkit-gradient(linear, left bottom, left top, color-stop(0.85, #fff), color-stop(0.99, #eee));
background: url(data:image/gif;base64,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) no-repeat 100%, -webkit-linear-gradient(center bottom, #fff 85%, #eee 99%);
background: url(data:image/gif;base64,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) no-repeat 100%, -moz-linear-gradient(center bottom, #fff 85%, #eee 99%);
background: url(data:image/gif;base64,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) no-repeat 100%, linear-gradient(to bottom, #fff 85%, #eee 99%) 0 0;
}

.select2-container-active .select2-choice,
.select2-container-active .select2-choices {
border: 1px solid #5897fb;
outline: none;

-webkit-box-shadow: 0 0 5px rgba(0, 0, 0, .3);
        box-shadow: 0 0 5px rgba(0, 0, 0, .3);
}

.select2-dropdown-open .select2-choice {
border-bottom-color: transparent;
-webkit-box-shadow: 0 1px 0 #fff inset;
        box-shadow: 0 1px 0 #fff inset;

border-bottom-left-radius: 0;
border-bottom-right-radius: 0;

background-color: #eee;
background-image: -webkit-gradient(linear, left bottom, left top, color-stop(0, #fff), color-stop(0.5, #eee));
background-image: -webkit-linear-gradient(center bottom, #fff 0%, #eee 50%);
background-image: -moz-linear-gradient(center bottom, #fff 0%, #eee 50%);
filter: progid:DXImageTransform.Microsoft.gradient(startColorstr='#eeeeee', endColorstr='#ffffff', GradientType=0);
background-image: linear-gradient(to top, #fff 0%, #eee 50%);
}

.select2-dropdown-open.select2-drop-above .select2-choice,
.select2-dropdown-open.select2-drop-above .select2-choices {
border: 1px solid #5897fb;
border-top-color: transparent;

background-image: -webkit-gradient(linear, left top, left bottom, color-stop(0, #fff), color-stop(0.5, #eee));
background-image: -webkit-linear-gradient(center top, #fff 0%, #eee 50%);
background-image: -moz-linear-gradient(center top, #fff 0%, #eee 50%);
filter: progid:DXImageTransform.Microsoft.gradient(startColorstr='#eeeeee', endColorstr='#ffffff', GradientType=0);
background-image: linear-gradient(to bottom, #fff 0%, #eee 50%);
}

.select2-dropdown-open .select2-choice .select2-arrow {
background: transparent;
border-left: none;
filter: none;
}
html[dir="rtl"] .select2-dropdown-open .select2-choice .select2-arrow {
border-right: none;
}

.select2-dropdown-open .select2-choice .select2-arrow b {
background-position: -18px 1px;
}

html[dir="rtl"] .select2-dropdown-open .select2-choice .select2-arrow b {
background-position: -16px 1px;
}

.select2-hidden-accessible {
border: 0;
clip: rect(0 0 0 0);
height: 1px;
margin: -1px;
overflow: hidden;
padding: 0;
position: absolute;
width: 1px;
}

/* results */
.select2-results {
max-height: 200px;
padding: 0 0 0 4px;
margin: 4px 4px 4px 0;
position: relative;
overflow-x: hidden;
overflow-y: auto;
-webkit-tap-highlight-color: rgba(0, 0, 0, 0);
}

html[dir="rtl"] .select2-results {
padding: 0 4px 0 0;
margin: 4px 0 4px 4px;
}

.select2-results ul.select2-result-sub {
margin: 0;
padding-left: 0;
}

.select2-results li {
list-style: none;
display: list-item;
background-image: none;
}

.select2-results li.select2-result-with-children > .select2-result-label {
font-weight: bold;
}

.select2-results .select2-result-label {
padding: 3px 7px 4px;
margin: 0;
cursor: pointer;

min-height: 1em;

-webkit-touch-callout: none;
  -webkit-user-select: none;
     -moz-user-select: none;
      -ms-user-select: none;
          user-select: none;
}

.select2-results-dept-1 .select2-result-label { padding-left: 20px }
.select2-results-dept-2 .select2-result-label { padding-left: 40px }
.select2-results-dept-3 .select2-result-label { padding-left: 60px }
.select2-results-dept-4 .select2-result-label { padding-left: 80px }
.select2-results-dept-5 .select2-result-label { padding-left: 100px }
.select2-results-dept-6 .select2-result-label { padding-left: 110px }
.select2-results-dept-7 .select2-result-label { padding-left: 120px }

.select2-results .select2-highlighted {
background: #3875d7;
color: #fff;
}

.select2-results li em {
background: #feffde;
font-style: normal;
}

.select2-results .select2-highlighted em {
background: transparent;
}

.select2-results .select2-highlighted ul {
background: #fff;
color: #000;
}

.select2-results .select2-no-results,
.select2-results .select2-searching,
.select2-results .select2-ajax-error,
.select2-results .select2-selection-limit {
background: #f4f4f4;
display: list-item;
padding-left: 5px;
}

/*
disabled look for disabled choices in the results dropdown
*/
.select2-results .select2-disabled.select2-highlighted {
color: #666;
background: #f4f4f4;
display: list-item;
cursor: default;
}
.select2-results .select2-disabled {
background: #f4f4f4;
display: list-item;
cursor: default;
}

.select2-results .select2-selected {
display: none;
}

.select2-more-results.select2-active {
background: #f4f4f4 url(data:image/gif;base64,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) no-repeat 100%;
}

.select2-results .select2-ajax-error {
background: rgba(255, 50, 50, .2);
}

.select2-more-results {
background: #f4f4f4;
display: list-item;
}

/* disabled styles */

.select2-container.select2-container-disabled .select2-choice {
background-color: #f4f4f4;
background-image: none;
border: 1px solid #ddd;
cursor: default;
}

.select2-container.select2-container-disabled .select2-choice .select2-arrow {
background-color: #f4f4f4;
background-image: none;
border-left: 0;
}

.select2-container.select2-container-disabled .select2-choice abbr {
display: none;
}


/* multiselect */

.select2-container-multi .select2-choices {
height: auto !important;
height: 1%;
margin: 0;
padding: 0 5px 0 0;
position: relative;

border: 1px solid #aaa;
cursor: text;
overflow: hidden;

background-color: #fff;
background-image: -webkit-gradient(linear, 0% 0%, 0% 100%, color-stop(1%, #eee), color-stop(15%, #fff));
background-image: -webkit-linear-gradient(top, #eee 1%, #fff 15%);
background-image: -moz-linear-gradient(top, #eee 1%, #fff 15%);
background-image: linear-gradient(to bottom, #eee 1%, #fff 15%);
}

html[dir="rtl"] .select2-container-multi .select2-choices {
padding: 0 0 0 5px;
}

.select2-locked {
padding: 3px 5px 3px 5px !important;
}

.select2-container-multi .select2-choices {
min-height: 26px;
}

.select2-container-multi.select2-container-active .select2-choices {
border: 1px solid #5897fb;
outline: none;

-webkit-box-shadow: 0 0 5px rgba(0, 0, 0, .3);
        box-shadow: 0 0 5px rgba(0, 0, 0, .3);
}
.select2-container-multi .select2-choices li {
float: left;
list-style: none;
}
html[dir="rtl"] .select2-container-multi .select2-choices li
{
float: right;
}
.select2-container-multi .select2-choices .select2-search-field {
margin: 0;
padding: 0;
white-space: nowrap;
}

.select2-container-multi .select2-choices .select2-search-field input {
padding: 5px;
margin: 1px 0;

font-family: sans-serif;
font-size: 100%;
color: #666;
outline: 0;
border: 0;
-webkit-box-shadow: none;
        box-shadow: none;
background: transparent !important;
}

.select2-container-multi .select2-choices .select2-search-field input.select2-active {
background: #fff url(data:image/gif;base64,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) no-repeat 100% !important;
}

.select2-default {
color: #999 !important;
}

.select2-container-multi .select2-choices .select2-search-choice {
padding: 3px 5px 3px 18px;
margin: 3px 0 3px 5px;
position: relative;

line-height: 13px;
color: #333;
cursor: default;
border: 1px solid #aaaaaa;

border-radius: 3px;

-webkit-box-shadow: 0 0 2px #fff inset, 0 1px 0 rgba(0, 0, 0, 0.05);
        box-shadow: 0 0 2px #fff inset, 0 1px 0 rgba(0, 0, 0, 0.05);

background-clip: padding-box;

-webkit-touch-callout: none;
  -webkit-user-select: none;
     -moz-user-select: none;
      -ms-user-select: none;
          user-select: none;

background-color: #e4e4e4;
filter: progid:DXImageTransform.Microsoft.gradient(startColorstr='#eeeeee', endColorstr='#f4f4f4', GradientType=0);
background-image: -webkit-gradient(linear, 0% 0%, 0% 100%, color-stop(20%, #f4f4f4), color-stop(50%, #f0f0f0), color-stop(52%, #e8e8e8), color-stop(100%, #eee));
background-image: -webkit-linear-gradient(top, #f4f4f4 20%, #f0f0f0 50%, #e8e8e8 52%, #eee 100%);
background-image: -moz-linear-gradient(top, #f4f4f4 20%, #f0f0f0 50%, #e8e8e8 52%, #eee 100%);
background-image: linear-gradient(to bottom, #f4f4f4 20%, #f0f0f0 50%, #e8e8e8 52%, #eee 100%);
}
html[dir="rtl"] .select2-container-multi .select2-choices .select2-search-choice
{
margin: 3px 5px 3px 0;
padding: 3px 18px 3px 5px;
}
.select2-container-multi .select2-choices .select2-search-choice .select2-chosen {
cursor: default;
}
.select2-container-multi .select2-choices .select2-search-choice-focus {
background: #d4d4d4;
}

.select2-search-choice-close {
display: block;
width: 12px;
height: 13px;
position: absolute;
right: 3px;
top: 4px;

font-size: 1px;
outline: none;
background: url(data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAADwAAAAoCAYAAACiu5n/AAACLElEQVR42u3Zz0sUYRzH8bUISoyF1i5iXSooyYgOEXapZNYNojwU/aAfUAT9A4YhUgdxt1To0KFIBCMIvEcUEXntUtivpYuUhYFIdDBMmD69he/hObgsbSnb13ngdZjZhX3eO8/MDrMpSctKErwsg//HUSgU7uNYsB3hHla4CybqEoRPaMJGFCEMewxuxnsIk5iALPqg1yVdj9eQGUdjiuE1eAs+QOYztrsMJqwFk8EyHguW95klD+ZD08gsYvBFCBPYgHXBOT1UNpg3ncQpnAicRbrCCQ3j8SIf5QvYEWxvxnlb0mWDr0MIvcOaCiayC78gRKmlH+WDbaIjkJnDzgq/+VHIvMWqag3ehBkIAxXGdkAIDVRlsE24H9//4ty9hju4Hej710c5m83WYging32HMYjMnwSvx75UlQ+iOiDEaEMLZiA8dPc7TFQDnkGYxQ8Iz9Hs8k4riqIa4l5ApojVbm8tiduPL5CZRs5lMGFH8DNYxo+C5d3tMfgohJeow0qMQujxuqRb0RBsZ3DA2ZIuP5LgJDgJToKr4ZHOWjTOy+fzNa6DiezCFGReod1lMGF3IYzjMm5B5rirYIJyEJ4iHezfjW+YRr2n4EHE2LrAa1cg5DwFj2DWLlKljn67p+B+CIdKPAaOsddTcBOEKbTZvjp0Qvjo8Sp9DjJFfIVMjBsef4f34AHeYAxX0VfqMbDnfw97IXMTta6DLbobcxBa3Qdb9BPE2LZQ8G98530ecQi/2QAAAABJRU5ErkJggg==) right top no-repeat;
}
html[dir="rtl"] .select2-search-choice-close {
right: auto;
left: 3px;
}

.select2-container-multi .select2-search-choice-close {
left: 3px;
}

html[dir="rtl"] .select2-container-multi .select2-search-choice-close {
left: auto;
right: 2px;
}

.select2-container-multi .select2-choices .select2-search-choice .select2-search-choice-close:hover {
background-position: right -11px;
}
.select2-container-multi .select2-choices .select2-search-choice-focus .select2-search-choice-close {
background-position: right -11px;
}

/* disabled styles */
.select2-container-multi.select2-container-disabled .select2-choices {
background-color: #f4f4f4;
background-image: none;
border: 1px solid #ddd;
cursor: default;
}

.select2-container-multi.select2-container-disabled .select2-choices .select2-search-choice {
padding: 3px 5px 3px 5px;
border: 1px solid #ddd;
background-image: none;
background-color: #f4f4f4;
}

.select2-container-multi.select2-container-disabled .select2-choices .select2-search-choice .select2-search-choice-close {    display: none;
background: none;
}
/* end multiselect */


.select2-result-selectable .select2-match,
.select2-result-unselectable .select2-match {
text-decoration: underline;
}

.select2-offscreen, .select2-offscreen:focus {
clip: rect(0 0 0 0) !important;
width: 1px !important;
height: 1px !important;
border: 0 !important;
margin: 0 !important;
padding: 0 !important;
overflow: hidden !important;
position: absolute !important;
outline: 0 !important;
left: 0px !important;
top: 0px !important;
}

.select2-display-none {
display: none;
}

.select2-measure-scrollbar {
position: absolute;
top: -10000px;
left: -10000px;
width: 100px;
height: 100px;
overflow: scroll;
}

/* Retina-ize icons */

@media only screen and (-webkit-min-device-pixel-ratio: 1.5), only screen and (min-resolution: 2dppx)  {
.select2-search input,
.select2-search-choice-close,
.select2-container .select2-choice abbr,
.select2-container .select2-choice .select2-arrow b {
    background-image: url(data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAHgAAABQCAYAAADSm7GJAAADFElEQVR42u2dsW4TQRBAI0ERCYpDpAUdJX/hAlxQ3SekovYXIIvKEiBRIUF1lHT+BP+Br0TCCCsFLW5cmCS3jKWNNFrdZu+EOG7sd9Irkl0p8r3s7Mzs5XLinIMD5uhvAIIBwYBgaMnNNZvNyj0nkUvPQbAdtDjnCSU3zkGwEbS4iOToHATbE6wptVwEGyUhcaW/JkTbT7JcCpIse4K7SC4pk4wRXreE5ZUMUwezgh03lT0YyKKBOhjoZHUi1oCf7mkYohd9ACVFrj50HgxzmtQifKwF15L1fxC8UD9/EQxzHtxC8KiD4FHPNWMhuIACwd33h3kLuXOZ2mc4yyLRZS1kCG6H3uc2Mbl+LO9Z8FRwEaYINnpDdWKVIEdwC/QVC4l97nk6sUqwQHA3wbGEa9Sj4CCxSlIguHtZMg8Tq/4Edy/bLNXB4/G4FKJ1sJ7zTwTrhMuTU3f+NVqc84SSG+bEJR99a3BoaHERybE5HDYYFKwptVwEGyUhcRX5PufBRoiH4Tg80WFMcBfJPJNljfC6JSzzVCUrGMHswUAWDdTBQCcLOveiCdEBnCYBb9kBBAOCAcGAYEDw0XP0NwDBgGBAMCAYEAwIHvD7QzJhIlSCE2rF0o9lav4eBBt5JWHR8EfzdYATfgkFgg2g5J4LdSD1WrjyXDeIPkfwsNErV6/Y38J34aXwWHgkvBJWwi74RSgQPGD8nrtRwrbCe+G0YX9+KHzyc2rPRsgQPFzBEyVrJ7xLvNTsjvBBuFQreYLg4Qpeqv32m3BP+YxJPhUulOAKwQMl2HsnymNK8mudeCF44IK9rCcdBD8XrhBsS/BTBBOibwTPCNEGCFqSX4X7LeSeCRdK8BLBwy6TdIPjo3A3kUF/pkyy1+ioPVsv8KxB7gPhi7BVcndCpqYheKCtSt1+vBR+CG+EZ8IL4a3wU69cRYlgC4cN4UFD/LDBNVAi2NZxYa0Ixe5ikhFs58B/2SC48mOZUMYkI/jw/61diWDzgtOSEWxdcFpyhWDTgtOSEWxccCgZwfZJ9akrJXiKYEDwMfAHMSYobVemsdsAAAAASUVORK5CYII=) !important;
    background-repeat: no-repeat !important;
    background-size: 60px 40px !important;
}

.select2-search input {
    background-position: 100% -21px !important;
}
}

/*# sourceMappingURL=data:application/json;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIndlYnBhY2s6Ly8uL25vZGVfbW9kdWxlcy9zZWxlY3QyL3NlbGVjdDIuY3NzIl0sIm5hbWVzIjpbXSwibWFwcGluZ3MiOiJBQUFBOztDQUVDO0FBQ0Q7SUFDSSxTQUFTO0lBQ1Qsa0JBQWtCO0lBQ2xCLHFCQUFxQjtJQUNyQix5QkFBeUI7SUFDekIsT0FBTztLQUNQLGVBQWdCO0lBQ2hCLHNCQUFzQjtBQUMxQjs7QUFFQTs7OztFQUlFOzs7O0dBSUM7RUFDRCw4QkFBOEIsRUFBRSxXQUFXO0tBQ3hDLDJCQUEyQixFQUFFLFlBQVk7VUFDcEMsc0JBQXNCLEVBQUUsU0FBUztBQUMzQzs7QUFFQTtJQUNJLGNBQWM7SUFDZCxZQUFZO0lBQ1osa0JBQWtCO0lBQ2xCLGdCQUFnQjtJQUNoQixrQkFBa0I7O0lBRWxCLHNCQUFzQjtJQUN0QixtQkFBbUI7SUFDbkIsaUJBQWlCO0lBQ2pCLFdBQVc7SUFDWCxxQkFBcUI7O0lBRXJCLGtCQUFrQjs7SUFFbEIsNEJBQTRCOztJQUU1QiwyQkFBMkI7TUFDekIseUJBQXlCO1NBQ3RCLHNCQUFzQjtVQUNyQixxQkFBcUI7Y0FDakIsaUJBQWlCOztJQUUzQixzQkFBc0I7SUFDdEIsNkdBQTZHO0lBQzdHLDJFQUEyRTtJQUMzRSx3RUFBd0U7SUFDeEUsd0hBQXdIO0lBQ3hILDREQUE0RDtBQUNoRTs7QUFFQTtJQUNJLGtCQUFrQjtBQUN0Qjs7QUFFQTtJQUNJLHlCQUF5Qjs7SUFFekIsMEJBQTBCOztJQUUxQiw2R0FBNkc7SUFDN0csMkVBQTJFO0lBQzNFLHdFQUF3RTtJQUN4RSxrSEFBa0g7SUFDbEgsK0RBQStEO0FBQ25FOztBQUVBO0lBQ0ksa0JBQWtCO0FBQ3RCOztBQUVBO0lBQ0ksa0JBQWtCO0lBQ2xCLGNBQWM7SUFDZCxnQkFBZ0I7O0lBRWhCLG1CQUFtQjs7SUFFbkIsdUJBQXVCO0lBQ3ZCLFdBQVc7SUFDWCxXQUFXO0FBQ2Y7O0FBRUE7SUFDSSxpQkFBaUI7SUFDakIsZUFBZTtBQUNuQjs7QUFFQTtJQUNJLGFBQWE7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QUF3QjtJQUN4QixzQkFBc0I7SUFDdEIsc0JBQXNCO0lBQ3RCLHlCQUF5QjtBQUM3Qjs7QUFFQSw4SEFBOEgsYUFBYTtJQUN2SSxnQkFBZ0I7QUFDcEI7QUFDQSxvQkFBb0I7OztBQUdwQjs7SUFFSSwwQkFBMEI7QUFDOUI7O0FBRUE7SUFDSSw4QkFBOEI7SUFDOUIscUJBQXFCO0lBQ3JCLHNCQUFzQjtJQUN0QixvQkFBb0I7SUFDcEIsb0JBQW9CO0lBQ3BCLHFCQUFxQjtJQUNyQiwyQkFBMkI7SUFDM0IsNkJBQTZCO0lBQzdCLHFCQUFxQjtJQUNyQixvQkFBb0I7SUFDcEIsbUJBQW1CO0FBQ3ZCOztBQUVBO0lBQ0ksYUFBYTtBQUNqQjs7QUFFQTtJQUNJLGtCQUFrQjtJQUNsQixhQUFhO0lBQ2IsY0FBYztJQUNkLFlBQVk7SUFDWixhQUFhO0lBQ2IsZ0JBQWdCO0FBQ3BCOztBQUVBLHFCQUFxQjs7QUFFckI7SUFDSTs7OztRQUlJLG9FQUFpRDtRQUNqRCx1Q0FBdUM7UUFDdkMscUNBQXFDO0lBQ3pDOztJQUVBO1FBQ0ksMENBQTBDO0lBQzlDO0FBQ0oiLCJzb3VyY2VzQ29udGVudCI6WyIvKlxuVmVyc2lvbjogQEB2ZXJAQCBUaW1lc3RhbXA6IEBAdGltZXN0YW1wQEBcbiovXG4uc2VsZWN0Mi1jb250YWluZXIge1xuICAgIG1hcmdpbjogMDtcbiAgICBwb3NpdGlvbjogcmVsYXRpdmU7XG4gICAgZGlzcGxheTogaW5saW5lLWJsb2NrO1xuICAgIC8qIGlubGluZS1ibG9jayBmb3IgaWU3ICovXG4gICAgem9vbTogMTtcbiAgICAqZGlzcGxheTogaW5saW5lO1xuICAgIHZlcnRpY2FsLWFsaWduOiBtaWRkbGU7XG59XG5cbi5zZWxlY3QyLWNvbnRhaW5lcixcbi5zZWxlY3QyLWRyb3AsXG4uc2VsZWN0Mi1zZWFyY2gsXG4uc2VsZWN0Mi1zZWFyY2ggaW5wdXQge1xuICAvKlxuICAgIEZvcmNlIGJvcmRlci1ib3ggc28gdGhhdCAlIHdpZHRocyBmaXQgdGhlIHBhcmVudFxuICAgIGNvbnRhaW5lciB3aXRob3V0IG92ZXJsYXAgYmVjYXVzZSBvZiBtYXJnaW4vcGFkZGluZy5cbiAgICBNb3JlIEluZm8gOiBodHRwOi8vd3d3LnF1aXJrc21vZGUub3JnL2Nzcy9ib3guaHRtbFxuICAqL1xuICAtd2Via2l0LWJveC1zaXppbmc6IGJvcmRlci1ib3g7IC8qIHdlYmtpdCAqL1xuICAgICAtbW96LWJveC1zaXppbmc6IGJvcmRlci1ib3g7IC8qIGZpcmVmb3ggKi9cbiAgICAgICAgICBib3gtc2l6aW5nOiBib3JkZXItYm94OyAvKiBjc3MzICovXG59XG5cbi5zZWxlY3QyLWNvbnRhaW5lciAuc2VsZWN0Mi1jaG9pY2Uge1xuICAgIGRpc3BsYXk6IGJsb2NrO1xuICAgIGhlaWdodDogMjZweDtcbiAgICBwYWRkaW5nOiAwIDAgMCA4cHg7XG4gICAgb3ZlcmZsb3c6IGhpZGRlbjtcbiAgICBwb3NpdGlvbjogcmVsYXRpdmU7XG5cbiAgICBib3JkZXI6IDFweCBzb2xpZCAjYWFhO1xuICAgIHdoaXRlLXNwYWNlOiBub3dyYXA7XG4gICAgbGluZS1oZWlnaHQ6IDI2cHg7XG4gICAgY29sb3I6ICM0NDQ7XG4gICAgdGV4dC1kZWNvcmF0aW9uOiBub25lO1xuXG4gICAgYm9yZGVyLXJhZGl1czogNHB4O1xuXG4gICAgYmFja2dyb3VuZC1jbGlwOiBwYWRkaW5nLWJveDtcblxuICAgIC13ZWJraXQtdG91Y2gtY2FsbG91dDogbm9uZTtcbiAgICAgIC13ZWJraXQtdXNlci1zZWxlY3Q6IG5vbmU7XG4gICAgICAgICAtbW96LXVzZXItc2VsZWN0OiBub25lO1xuICAgICAgICAgIC1tcy11c2VyLXNlbGVjdDogbm9uZTtcbiAgICAgICAgICAgICAgdXNlci1zZWxlY3Q6IG5vbmU7XG5cbiAgICBiYWNrZ3JvdW5kLWNvbG9yOiAjZmZmO1xuICAgIGJhY2tncm91bmQtaW1hZ2U6IC13ZWJraXQtZ3JhZGllbnQobGluZWFyLCBsZWZ0IGJvdHRvbSwgbGVmdCB0b3AsIGNvbG9yLXN0b3AoMCwgI2VlZSksIGNvbG9yLXN0b3AoMC41LCAjZmZmKSk7XG4gICAgYmFja2dyb3VuZC1pbWFnZTogLXdlYmtpdC1saW5lYXItZ3JhZGllbnQoY2VudGVyIGJvdHRvbSwgI2VlZSAwJSwgI2ZmZiA1MCUpO1xuICAgIGJhY2tncm91bmQtaW1hZ2U6IC1tb3otbGluZWFyLWdyYWRpZW50KGNlbnRlciBib3R0b20sICNlZWUgMCUsICNmZmYgNTAlKTtcbiAgICBmaWx0ZXI6IHByb2dpZDpEWEltYWdlVHJhbnNmb3JtLk1pY3Jvc29mdC5ncmFkaWVudChzdGFydENvbG9yc3RyID0gJyNmZmZmZmYnLCBlbmRDb2xvcnN0ciA9ICcjZWVlZWVlJywgR3JhZGllbnRUeXBlID0gMCk7XG4gICAgYmFja2dyb3VuZC1pbWFnZTogbGluZWFyLWdyYWRpZW50KHRvIHRvcCwgI2VlZSAwJSwgI2ZmZiA1MCUpO1xufVxuXG5odG1sW2Rpcj1cInJ0bFwiXSAuc2VsZWN0Mi1jb250YWluZXIgLnNlbGVjdDItY2hvaWNlIHtcbiAgICBwYWRkaW5nOiAwIDhweCAwIDA7XG59XG5cbi5zZWxlY3QyLWNvbnRhaW5lci5zZWxlY3QyLWRyb3AtYWJvdmUgLnNlbGVjdDItY2hvaWNlIHtcbiAgICBib3JkZXItYm90dG9tLWNvbG9yOiAjYWFhO1xuXG4gICAgYm9yZGVyLXJhZGl1czogMCAwIDRweCA0cHg7XG5cbiAgICBiYWNrZ3JvdW5kLWltYWdlOiAtd2Via2l0LWdyYWRpZW50KGxpbmVhciwgbGVmdCBib3R0b20sIGxlZnQgdG9wLCBjb2xvci1zdG9wKDAsICNlZWUpLCBjb2xvci1zdG9wKDAuOSwgI2ZmZikpO1xuICAgIGJhY2tncm91bmQtaW1hZ2U6IC13ZWJraXQtbGluZWFyLWdyYWRpZW50KGNlbnRlciBib3R0b20sICNlZWUgMCUsICNmZmYgOTAlKTtcbiAgICBiYWNrZ3JvdW5kLWltYWdlOiAtbW96LWxpbmVhci1ncmFkaWVudChjZW50ZXIgYm90dG9tLCAjZWVlIDAlLCAjZmZmIDkwJSk7XG4gICAgZmlsdGVyOiBwcm9naWQ6RFhJbWFnZVRyYW5zZm9ybS5NaWNyb3NvZnQuZ3JhZGllbnQoc3RhcnRDb2xvcnN0cj0nI2ZmZmZmZicsIGVuZENvbG9yc3RyPScjZWVlZWVlJywgR3JhZGllbnRUeXBlPTApO1xuICAgIGJhY2tncm91bmQtaW1hZ2U6IGxpbmVhci1ncmFkaWVudCh0byBib3R0b20sICNlZWUgMCUsICNmZmYgOTAlKTtcbn1cblxuLnNlbGVjdDItY29udGFpbmVyLnNlbGVjdDItYWxsb3djbGVhciAuc2VsZWN0Mi1jaG9pY2UgLnNlbGVjdDItY2hvc2VuIHtcbiAgICBtYXJnaW4tcmlnaHQ6IDQycHg7XG59XG5cbi5zZWxlY3QyLWNvbnRhaW5lciAuc2VsZWN0Mi1jaG9pY2UgPiAuc2VsZWN0Mi1jaG9zZW4ge1xuICAgIG1hcmdpbi1yaWdodDogMjZweDtcbiAgICBkaXNwbGF5OiBibG9jaztcbiAgICBvdmVyZmxvdzogaGlkZGVuO1xuXG4gICAgd2hpdGUtc3BhY2U6IG5vd3JhcDtcblxuICAgIHRleHQtb3ZlcmZsb3c6IGVsbGlwc2lzO1xuICAgIGZsb2F0OiBub25lO1xuICAgIHdpZHRoOiBhdXRvO1xufVxuXG5odG1sW2Rpcj1cInJ0bFwiXSAuc2VsZWN0Mi1jb250YWluZXIgLnNlbGVjdDItY2hvaWNlID4gLnNlbGVjdDItY2hvc2VuIHtcbiAgICBtYXJnaW4tbGVmdDogMjZweDtcbiAgICBtYXJnaW4tcmlnaHQ6IDA7XG59XG5cbi5zZWxlY3QyLWNvbnRhaW5lciAuc2VsZWN0Mi1jaG9pY2UgYWJiciB7XG4gICAgZGlzcGxheTogbm9uZTtcbiAgICB3aWR0aDogMTJweDtcbiAgICBoZWlnaHQ6IDEycHg7XG4gICAgcG9zaXRpb246IGFic29sdXRlO1xuICAgIHJpZ2h0OiAyNHB4O1xuICAgIHRvcDogOHB4O1xuXG4gICAgZm9udC1zaXplOiAxcHg7XG4gICAgdGV4dC1kZWNvcmF0aW9uOiBub25lO1xuXG4gICAgYm9yZGVyOiAwO1xuICAgIGJhY2tncm91bmQ6IHVybCgnc2VsZWN0Mi5wbmcnKSByaWdodCB0b3Agbm8tcmVwZWF0O1xuICAgIGN1cnNvcjogcG9pbnRlcjtcbiAgICBvdXRsaW5lOiAwO1xufVxuXG4uc2VsZWN0Mi1jb250YWluZXIuc2VsZWN0Mi1hbGxvd2NsZWFyIC5zZWxlY3QyLWNob2ljZSBhYmJyIHtcbiAgICBkaXNwbGF5OiBpbmxpbmUtYmxvY2s7XG59XG5cbi5zZWxlY3QyLWNvbnRhaW5lciAuc2VsZWN0Mi1jaG9pY2UgYWJicjpob3ZlciB7XG4gICAgYmFja2dyb3VuZC1wb3NpdGlvbjogcmlnaHQgLTExcHg7XG4gICAgY3Vyc29yOiBwb2ludGVyO1xufVxuXG4uc2VsZWN0Mi1kcm9wLW1hc2sge1xuICAgIGJvcmRlcjogMDtcbiAgICBtYXJnaW46IDA7XG4gICAgcGFkZGluZzogMDtcbiAgICBwb3NpdGlvbjogZml4ZWQ7XG4gICAgbGVmdDogMDtcbiAgICB0b3A6IDA7XG4gICAgbWluLWhlaWdodDogMTAwJTtcbiAgICBtaW4td2lkdGg6IDEwMCU7XG4gICAgaGVpZ2h0OiBhdXRvO1xuICAgIHdpZHRoOiBhdXRvO1xuICAgIG9wYWNpdHk6IDA7XG4gICAgei1pbmRleDogOTk5ODtcbiAgICAvKiBzdHlsZXMgcmVxdWlyZWQgZm9yIElFIHRvIHdvcmsgKi9cbiAgICBiYWNrZ3JvdW5kLWNvbG9yOiAjZmZmO1xuICAgIGZpbHRlcjogYWxwaGEob3BhY2l0eT0wKTtcbn1cblxuLnNlbGVjdDItZHJvcCB7XG4gICAgd2lkdGg6IDEwMCU7XG4gICAgbWFyZ2luLXRvcDogLTFweDtcbiAgICBwb3NpdGlvbjogYWJzb2x1dGU7XG4gICAgei1pbmRleDogOTk5OTtcbiAgICB0b3A6IDEwMCU7XG5cbiAgICBiYWNrZ3JvdW5kOiAjZmZmO1xuICAgIGNvbG9yOiAjMDAwO1xuICAgIGJvcmRlcjogMXB4IHNvbGlkICNhYWE7XG4gICAgYm9yZGVyLXRvcDogMDtcblxuICAgIGJvcmRlci1yYWRpdXM6IDAgMCA0cHggNHB4O1xuXG4gICAgLXdlYmtpdC1ib3gtc2hhZG93OiAwIDRweCA1cHggcmdiYSgwLCAwLCAwLCAuMTUpO1xuICAgICAgICAgICAgYm94LXNoYWRvdzogMCA0cHggNXB4IHJnYmEoMCwgMCwgMCwgLjE1KTtcbn1cblxuLnNlbGVjdDItZHJvcC5zZWxlY3QyLWRyb3AtYWJvdmUge1xuICAgIG1hcmdpbi10b3A6IDFweDtcbiAgICBib3JkZXItdG9wOiAxcHggc29saWQgI2FhYTtcbiAgICBib3JkZXItYm90dG9tOiAwO1xuXG4gICAgYm9yZGVyLXJhZGl1czogNHB4IDRweCAwIDA7XG5cbiAgICAtd2Via2l0LWJveC1zaGFkb3c6IDAgLTRweCA1cHggcmdiYSgwLCAwLCAwLCAuMTUpO1xuICAgICAgICAgICAgYm94LXNoYWRvdzogMCAtNHB4IDVweCByZ2JhKDAsIDAsIDAsIC4xNSk7XG59XG5cbi5zZWxlY3QyLWRyb3AtYWN0aXZlIHtcbiAgICBib3JkZXI6IDFweCBzb2xpZCAjNTg5N2ZiO1xuICAgIGJvcmRlci10b3A6IG5vbmU7XG59XG5cbi5zZWxlY3QyLWRyb3Auc2VsZWN0Mi1kcm9wLWFib3ZlLnNlbGVjdDItZHJvcC1hY3RpdmUge1xuICAgIGJvcmRlci10b3A6IDFweCBzb2xpZCAjNTg5N2ZiO1xufVxuXG4uc2VsZWN0Mi1kcm9wLWF1dG8td2lkdGgge1xuICAgIGJvcmRlci10b3A6IDFweCBzb2xpZCAjYWFhO1xuICAgIHdpZHRoOiBhdXRvO1xufVxuXG4uc2VsZWN0Mi1kcm9wLWF1dG8td2lkdGggLnNlbGVjdDItc2VhcmNoIHtcbiAgICBwYWRkaW5nLXRvcDogNHB4O1xufVxuXG4uc2VsZWN0Mi1jb250YWluZXIgLnNlbGVjdDItY2hvaWNlIC5zZWxlY3QyLWFycm93IHtcbiAgICBkaXNwbGF5OiBpbmxpbmUtYmxvY2s7XG4gICAgd2lkdGg6IDE4cHg7XG4gICAgaGVpZ2h0OiAxMDAlO1xuICAgIHBvc2l0aW9uOiBhYnNvbHV0ZTtcbiAgICByaWdodDogMDtcbiAgICB0b3A6IDA7XG5cbiAgICBib3JkZXItbGVmdDogMXB4IHNvbGlkICNhYWE7XG4gICAgYm9yZGVyLXJhZGl1czogMCA0cHggNHB4IDA7XG5cbiAgICBiYWNrZ3JvdW5kLWNsaXA6IHBhZGRpbmctYm94O1xuXG4gICAgYmFja2dyb3VuZDogI2NjYztcbiAgICBiYWNrZ3JvdW5kLWltYWdlOiAtd2Via2l0LWdyYWRpZW50KGxpbmVhciwgbGVmdCBib3R0b20sIGxlZnQgdG9wLCBjb2xvci1zdG9wKDAsICNjY2MpLCBjb2xvci1zdG9wKDAuNiwgI2VlZSkpO1xuICAgIGJhY2tncm91bmQtaW1hZ2U6IC13ZWJraXQtbGluZWFyLWdyYWRpZW50KGNlbnRlciBib3R0b20sICNjY2MgMCUsICNlZWUgNjAlKTtcbiAgICBiYWNrZ3JvdW5kLWltYWdlOiAtbW96LWxpbmVhci1ncmFkaWVudChjZW50ZXIgYm90dG9tLCAjY2NjIDAlLCAjZWVlIDYwJSk7XG4gICAgZmlsdGVyOiBwcm9naWQ6RFhJbWFnZVRyYW5zZm9ybS5NaWNyb3NvZnQuZ3JhZGllbnQoc3RhcnRDb2xvcnN0ciA9ICcjZWVlZWVlJywgZW5kQ29sb3JzdHIgPSAnI2NjY2NjYycsIEdyYWRpZW50VHlwZSA9IDApO1xuICAgIGJhY2tncm91bmQtaW1hZ2U6IGxpbmVhci1ncmFkaWVudCh0byB0b3AsICNjY2MgMCUsICNlZWUgNjAlKTtcbn1cblxuaHRtbFtkaXI9XCJydGxcIl0gLnNlbGVjdDItY29udGFpbmVyIC5zZWxlY3QyLWNob2ljZSAuc2VsZWN0Mi1hcnJvdyB7XG4gICAgbGVmdDogMDtcbiAgICByaWdodDogYXV0bztcblxuICAgIGJvcmRlci1sZWZ0OiBub25lO1xuICAgIGJvcmRlci1yaWdodDogMXB4IHNvbGlkICNhYWE7XG4gICAgYm9yZGVyLXJhZGl1czogNHB4IDAgMCA0cHg7XG59XG5cbi5zZWxlY3QyLWNvbnRhaW5lciAuc2VsZWN0Mi1jaG9pY2UgLnNlbGVjdDItYXJyb3cgYiB7XG4gICAgZGlzcGxheTogYmxvY2s7XG4gICAgd2lkdGg6IDEwMCU7XG4gICAgaGVpZ2h0OiAxMDAlO1xuICAgIGJhY2tncm91bmQ6IHVybCgnc2VsZWN0Mi5wbmcnKSBuby1yZXBlYXQgMCAxcHg7XG59XG5cbmh0bWxbZGlyPVwicnRsXCJdIC5zZWxlY3QyLWNvbnRhaW5lciAuc2VsZWN0Mi1jaG9pY2UgLnNlbGVjdDItYXJyb3cgYiB7XG4gICAgYmFja2dyb3VuZC1wb3NpdGlvbjogMnB4IDFweDtcbn1cblxuLnNlbGVjdDItc2VhcmNoIHtcbiAgICBkaXNwbGF5OiBpbmxpbmUtYmxvY2s7XG4gICAgd2lkdGg6IDEwMCU7XG4gICAgbWluLWhlaWdodDogMjZweDtcbiAgICBtYXJnaW46IDA7XG4gICAgcGFkZGluZy1sZWZ0OiA0cHg7XG4gICAgcGFkZGluZy1yaWdodDogNHB4O1xuXG4gICAgcG9zaXRpb246IHJlbGF0aXZlO1xuICAgIHotaW5kZXg6IDEwMDAwO1xuXG4gICAgd2hpdGUtc3BhY2U6IG5vd3JhcDtcbn1cblxuLnNlbGVjdDItc2VhcmNoIGlucHV0IHtcbiAgICB3aWR0aDogMTAwJTtcbiAgICBoZWlnaHQ6IGF1dG8gIWltcG9ydGFudDtcbiAgICBtaW4taGVpZ2h0OiAyNnB4O1xuICAgIHBhZGRpbmc6IDRweCAyMHB4IDRweCA1cHg7XG4gICAgbWFyZ2luOiAwO1xuXG4gICAgb3V0bGluZTogMDtcbiAgICBmb250LWZhbWlseTogc2Fucy1zZXJpZjtcbiAgICBmb250LXNpemU6IDFlbTtcblxuICAgIGJvcmRlcjogMXB4IHNvbGlkICNhYWE7XG4gICAgYm9yZGVyLXJhZGl1czogMDtcblxuICAgIC13ZWJraXQtYm94LXNoYWRvdzogbm9uZTtcbiAgICAgICAgICAgIGJveC1zaGFkb3c6IG5vbmU7XG5cbiAgICBiYWNrZ3JvdW5kOiAjZmZmIHVybCgnc2VsZWN0Mi5wbmcnKSBuby1yZXBlYXQgMTAwJSAtMjJweDtcbiAgICBiYWNrZ3JvdW5kOiB1cmwoJ3NlbGVjdDIucG5nJykgbm8tcmVwZWF0IDEwMCUgLTIycHgsIC13ZWJraXQtZ3JhZGllbnQobGluZWFyLCBsZWZ0IGJvdHRvbSwgbGVmdCB0b3AsIGNvbG9yLXN0b3AoMC44NSwgI2ZmZiksIGNvbG9yLXN0b3AoMC45OSwgI2VlZSkpO1xuICAgIGJhY2tncm91bmQ6IHVybCgnc2VsZWN0Mi5wbmcnKSBuby1yZXBlYXQgMTAwJSAtMjJweCwgLXdlYmtpdC1saW5lYXItZ3JhZGllbnQoY2VudGVyIGJvdHRvbSwgI2ZmZiA4NSUsICNlZWUgOTklKTtcbiAgICBiYWNrZ3JvdW5kOiB1cmwoJ3NlbGVjdDIucG5nJykgbm8tcmVwZWF0IDEwMCUgLTIycHgsIC1tb3otbGluZWFyLWdyYWRpZW50KGNlbnRlciBib3R0b20sICNmZmYgODUlLCAjZWVlIDk5JSk7XG4gICAgYmFja2dyb3VuZDogdXJsKCdzZWxlY3QyLnBuZycpIG5vLXJlcGVhdCAxMDAlIC0yMnB4LCBsaW5lYXItZ3JhZGllbnQodG8gYm90dG9tLCAjZmZmIDg1JSwgI2VlZSA5OSUpIDAgMDtcbn1cblxuaHRtbFtkaXI9XCJydGxcIl0gLnNlbGVjdDItc2VhcmNoIGlucHV0IHtcbiAgICBwYWRkaW5nOiA0cHggNXB4IDRweCAyMHB4O1xuXG4gICAgYmFja2dyb3VuZDogI2ZmZiB1cmwoJ3NlbGVjdDIucG5nJykgbm8tcmVwZWF0IC0zN3B4IC0yMnB4O1xuICAgIGJhY2tncm91bmQ6IHVybCgnc2VsZWN0Mi5wbmcnKSBuby1yZXBlYXQgLTM3cHggLTIycHgsIC13ZWJraXQtZ3JhZGllbnQobGluZWFyLCBsZWZ0IGJvdHRvbSwgbGVmdCB0b3AsIGNvbG9yLXN0b3AoMC44NSwgI2ZmZiksIGNvbG9yLXN0b3AoMC45OSwgI2VlZSkpO1xuICAgIGJhY2tncm91bmQ6IHVybCgnc2VsZWN0Mi5wbmcnKSBuby1yZXBlYXQgLTM3cHggLTIycHgsIC13ZWJraXQtbGluZWFyLWdyYWRpZW50KGNlbnRlciBib3R0b20sICNmZmYgODUlLCAjZWVlIDk5JSk7XG4gICAgYmFja2dyb3VuZDogdXJsKCdzZWxlY3QyLnBuZycpIG5vLXJlcGVhdCAtMzdweCAtMjJweCwgLW1vei1saW5lYXItZ3JhZGllbnQoY2VudGVyIGJvdHRvbSwgI2ZmZiA4NSUsICNlZWUgOTklKTtcbiAgICBiYWNrZ3JvdW5kOiB1cmwoJ3NlbGVjdDIucG5nJykgbm8tcmVwZWF0IC0zN3B4IC0yMnB4LCBsaW5lYXItZ3JhZGllbnQodG8gYm90dG9tLCAjZmZmIDg1JSwgI2VlZSA5OSUpIDAgMDtcbn1cblxuLnNlbGVjdDItZHJvcC5zZWxlY3QyLWRyb3AtYWJvdmUgLnNlbGVjdDItc2VhcmNoIGlucHV0IHtcbiAgICBtYXJnaW4tdG9wOiA0cHg7XG59XG5cbi5zZWxlY3QyLXNlYXJjaCBpbnB1dC5zZWxlY3QyLWFjdGl2ZSB7XG4gICAgYmFja2dyb3VuZDogI2ZmZiB1cmwoJ3NlbGVjdDItc3Bpbm5lci5naWYnKSBuby1yZXBlYXQgMTAwJTtcbiAgICBiYWNrZ3JvdW5kOiB1cmwoJ3NlbGVjdDItc3Bpbm5lci5naWYnKSBuby1yZXBlYXQgMTAwJSwgLXdlYmtpdC1ncmFkaWVudChsaW5lYXIsIGxlZnQgYm90dG9tLCBsZWZ0IHRvcCwgY29sb3Itc3RvcCgwLjg1LCAjZmZmKSwgY29sb3Itc3RvcCgwLjk5LCAjZWVlKSk7XG4gICAgYmFja2dyb3VuZDogdXJsKCdzZWxlY3QyLXNwaW5uZXIuZ2lmJykgbm8tcmVwZWF0IDEwMCUsIC13ZWJraXQtbGluZWFyLWdyYWRpZW50KGNlbnRlciBib3R0b20sICNmZmYgODUlLCAjZWVlIDk5JSk7XG4gICAgYmFja2dyb3VuZDogdXJsKCdzZWxlY3QyLXNwaW5uZXIuZ2lmJykgbm8tcmVwZWF0IDEwMCUsIC1tb3otbGluZWFyLWdyYWRpZW50KGNlbnRlciBib3R0b20sICNmZmYgODUlLCAjZWVlIDk5JSk7XG4gICAgYmFja2dyb3VuZDogdXJsKCdzZWxlY3QyLXNwaW5uZXIuZ2lmJykgbm8tcmVwZWF0IDEwMCUsIGxpbmVhci1ncmFkaWVudCh0byBib3R0b20sICNmZmYgODUlLCAjZWVlIDk5JSkgMCAwO1xufVxuXG4uc2VsZWN0Mi1jb250YWluZXItYWN0aXZlIC5zZWxlY3QyLWNob2ljZSxcbi5zZWxlY3QyLWNvbnRhaW5lci1hY3RpdmUgLnNlbGVjdDItY2hvaWNlcyB7XG4gICAgYm9yZGVyOiAxcHggc29saWQgIzU4OTdmYjtcbiAgICBvdXRsaW5lOiBub25lO1xuXG4gICAgLXdlYmtpdC1ib3gtc2hhZG93OiAwIDAgNXB4IHJnYmEoMCwgMCwgMCwgLjMpO1xuICAgICAgICAgICAgYm94LXNoYWRvdzogMCAwIDVweCByZ2JhKDAsIDAsIDAsIC4zKTtcbn1cblxuLnNlbGVjdDItZHJvcGRvd24tb3BlbiAuc2VsZWN0Mi1jaG9pY2Uge1xuICAgIGJvcmRlci1ib3R0b20tY29sb3I6IHRyYW5zcGFyZW50O1xuICAgIC13ZWJraXQtYm94LXNoYWRvdzogMCAxcHggMCAjZmZmIGluc2V0O1xuICAgICAgICAgICAgYm94LXNoYWRvdzogMCAxcHggMCAjZmZmIGluc2V0O1xuXG4gICAgYm9yZGVyLWJvdHRvbS1sZWZ0LXJhZGl1czogMDtcbiAgICBib3JkZXItYm90dG9tLXJpZ2h0LXJhZGl1czogMDtcblxuICAgIGJhY2tncm91bmQtY29sb3I6ICNlZWU7XG4gICAgYmFja2dyb3VuZC1pbWFnZTogLXdlYmtpdC1ncmFkaWVudChsaW5lYXIsIGxlZnQgYm90dG9tLCBsZWZ0IHRvcCwgY29sb3Itc3RvcCgwLCAjZmZmKSwgY29sb3Itc3RvcCgwLjUsICNlZWUpKTtcbiAgICBiYWNrZ3JvdW5kLWltYWdlOiAtd2Via2l0LWxpbmVhci1ncmFkaWVudChjZW50ZXIgYm90dG9tLCAjZmZmIDAlLCAjZWVlIDUwJSk7XG4gICAgYmFja2dyb3VuZC1pbWFnZTogLW1vei1saW5lYXItZ3JhZGllbnQoY2VudGVyIGJvdHRvbSwgI2ZmZiAwJSwgI2VlZSA1MCUpO1xuICAgIGZpbHRlcjogcHJvZ2lkOkRYSW1hZ2VUcmFuc2Zvcm0uTWljcm9zb2Z0LmdyYWRpZW50KHN0YXJ0Q29sb3JzdHI9JyNlZWVlZWUnLCBlbmRDb2xvcnN0cj0nI2ZmZmZmZicsIEdyYWRpZW50VHlwZT0wKTtcbiAgICBiYWNrZ3JvdW5kLWltYWdlOiBsaW5lYXItZ3JhZGllbnQodG8gdG9wLCAjZmZmIDAlLCAjZWVlIDUwJSk7XG59XG5cbi5zZWxlY3QyLWRyb3Bkb3duLW9wZW4uc2VsZWN0Mi1kcm9wLWFib3ZlIC5zZWxlY3QyLWNob2ljZSxcbi5zZWxlY3QyLWRyb3Bkb3duLW9wZW4uc2VsZWN0Mi1kcm9wLWFib3ZlIC5zZWxlY3QyLWNob2ljZXMge1xuICAgIGJvcmRlcjogMXB4IHNvbGlkICM1ODk3ZmI7XG4gICAgYm9yZGVyLXRvcC1jb2xvcjogdHJhbnNwYXJlbnQ7XG5cbiAgICBiYWNrZ3JvdW5kLWltYWdlOiAtd2Via2l0LWdyYWRpZW50KGxpbmVhciwgbGVmdCB0b3AsIGxlZnQgYm90dG9tLCBjb2xvci1zdG9wKDAsICNmZmYpLCBjb2xvci1zdG9wKDAuNSwgI2VlZSkpO1xuICAgIGJhY2tncm91bmQtaW1hZ2U6IC13ZWJraXQtbGluZWFyLWdyYWRpZW50KGNlbnRlciB0b3AsICNmZmYgMCUsICNlZWUgNTAlKTtcbiAgICBiYWNrZ3JvdW5kLWltYWdlOiAtbW96LWxpbmVhci1ncmFkaWVudChjZW50ZXIgdG9wLCAjZmZmIDAlLCAjZWVlIDUwJSk7XG4gICAgZmlsdGVyOiBwcm9naWQ6RFhJbWFnZVRyYW5zZm9ybS5NaWNyb3NvZnQuZ3JhZGllbnQoc3RhcnRDb2xvcnN0cj0nI2VlZWVlZScsIGVuZENvbG9yc3RyPScjZmZmZmZmJywgR3JhZGllbnRUeXBlPTApO1xuICAgIGJhY2tncm91bmQtaW1hZ2U6IGxpbmVhci1ncmFkaWVudCh0byBib3R0b20sICNmZmYgMCUsICNlZWUgNTAlKTtcbn1cblxuLnNlbGVjdDItZHJvcGRvd24tb3BlbiAuc2VsZWN0Mi1jaG9pY2UgLnNlbGVjdDItYXJyb3cge1xuICAgIGJhY2tncm91bmQ6IHRyYW5zcGFyZW50O1xuICAgIGJvcmRlci1sZWZ0OiBub25lO1xuICAgIGZpbHRlcjogbm9uZTtcbn1cbmh0bWxbZGlyPVwicnRsXCJdIC5zZWxlY3QyLWRyb3Bkb3duLW9wZW4gLnNlbGVjdDItY2hvaWNlIC5zZWxlY3QyLWFycm93IHtcbiAgICBib3JkZXItcmlnaHQ6IG5vbmU7XG59XG5cbi5zZWxlY3QyLWRyb3Bkb3duLW9wZW4gLnNlbGVjdDItY2hvaWNlIC5zZWxlY3QyLWFycm93IGIge1xuICAgIGJhY2tncm91bmQtcG9zaXRpb246IC0xOHB4IDFweDtcbn1cblxuaHRtbFtkaXI9XCJydGxcIl0gLnNlbGVjdDItZHJvcGRvd24tb3BlbiAuc2VsZWN0Mi1jaG9pY2UgLnNlbGVjdDItYXJyb3cgYiB7XG4gICAgYmFja2dyb3VuZC1wb3NpdGlvbjogLTE2cHggMXB4O1xufVxuXG4uc2VsZWN0Mi1oaWRkZW4tYWNjZXNzaWJsZSB7XG4gICAgYm9yZGVyOiAwO1xuICAgIGNsaXA6IHJlY3QoMCAwIDAgMCk7XG4gICAgaGVpZ2h0OiAxcHg7XG4gICAgbWFyZ2luOiAtMXB4O1xuICAgIG92ZXJmbG93OiBoaWRkZW47XG4gICAgcGFkZGluZzogMDtcbiAgICBwb3NpdGlvbjogYWJzb2x1dGU7XG4gICAgd2lkdGg6IDFweDtcbn1cblxuLyogcmVzdWx0cyAqL1xuLnNlbGVjdDItcmVzdWx0cyB7XG4gICAgbWF4LWhlaWdodDogMjAwcHg7XG4gICAgcGFkZGluZzogMCAwIDAgNHB4O1xuICAgIG1hcmdpbjogNHB4IDRweCA0cHggMDtcbiAgICBwb3NpdGlvbjogcmVsYXRpdmU7XG4gICAgb3ZlcmZsb3cteDogaGlkZGVuO1xuICAgIG92ZXJmbG93LXk6IGF1dG87XG4gICAgLXdlYmtpdC10YXAtaGlnaGxpZ2h0LWNvbG9yOiByZ2JhKDAsIDAsIDAsIDApO1xufVxuXG5odG1sW2Rpcj1cInJ0bFwiXSAuc2VsZWN0Mi1yZXN1bHRzIHtcbiAgICBwYWRkaW5nOiAwIDRweCAwIDA7XG4gICAgbWFyZ2luOiA0cHggMCA0cHggNHB4O1xufVxuXG4uc2VsZWN0Mi1yZXN1bHRzIHVsLnNlbGVjdDItcmVzdWx0LXN1YiB7XG4gICAgbWFyZ2luOiAwO1xuICAgIHBhZGRpbmctbGVmdDogMDtcbn1cblxuLnNlbGVjdDItcmVzdWx0cyBsaSB7XG4gICAgbGlzdC1zdHlsZTogbm9uZTtcbiAgICBkaXNwbGF5OiBsaXN0LWl0ZW07XG4gICAgYmFja2dyb3VuZC1pbWFnZTogbm9uZTtcbn1cblxuLnNlbGVjdDItcmVzdWx0cyBsaS5zZWxlY3QyLXJlc3VsdC13aXRoLWNoaWxkcmVuID4gLnNlbGVjdDItcmVzdWx0LWxhYmVsIHtcbiAgICBmb250LXdlaWdodDogYm9sZDtcbn1cblxuLnNlbGVjdDItcmVzdWx0cyAuc2VsZWN0Mi1yZXN1bHQtbGFiZWwge1xuICAgIHBhZGRpbmc6IDNweCA3cHggNHB4O1xuICAgIG1hcmdpbjogMDtcbiAgICBjdXJzb3I6IHBvaW50ZXI7XG5cbiAgICBtaW4taGVpZ2h0OiAxZW07XG5cbiAgICAtd2Via2l0LXRvdWNoLWNhbGxvdXQ6IG5vbmU7XG4gICAgICAtd2Via2l0LXVzZXItc2VsZWN0OiBub25lO1xuICAgICAgICAgLW1vei11c2VyLXNlbGVjdDogbm9uZTtcbiAgICAgICAgICAtbXMtdXNlci1zZWxlY3Q6IG5vbmU7XG4gICAgICAgICAgICAgIHVzZXItc2VsZWN0OiBub25lO1xufVxuXG4uc2VsZWN0Mi1yZXN1bHRzLWRlcHQtMSAuc2VsZWN0Mi1yZXN1bHQtbGFiZWwgeyBwYWRkaW5nLWxlZnQ6IDIwcHggfVxuLnNlbGVjdDItcmVzdWx0cy1kZXB0LTIgLnNlbGVjdDItcmVzdWx0LWxhYmVsIHsgcGFkZGluZy1sZWZ0OiA0MHB4IH1cbi5zZWxlY3QyLXJlc3VsdHMtZGVwdC0zIC5zZWxlY3QyLXJlc3VsdC1sYWJlbCB7IHBhZGRpbmctbGVmdDogNjBweCB9XG4uc2VsZWN0Mi1yZXN1bHRzLWRlcHQtNCAuc2VsZWN0Mi1yZXN1bHQtbGFiZWwgeyBwYWRkaW5nLWxlZnQ6IDgwcHggfVxuLnNlbGVjdDItcmVzdWx0cy1kZXB0LTUgLnNlbGVjdDItcmVzdWx0LWxhYmVsIHsgcGFkZGluZy1sZWZ0OiAxMDBweCB9XG4uc2VsZWN0Mi1yZXN1bHRzLWRlcHQtNiAuc2VsZWN0Mi1yZXN1bHQtbGFiZWwgeyBwYWRkaW5nLWxlZnQ6IDExMHB4IH1cbi5zZWxlY3QyLXJlc3VsdHMtZGVwdC03IC5zZWxlY3QyLXJlc3VsdC1sYWJlbCB7IHBhZGRpbmctbGVmdDogMTIwcHggfVxuXG4uc2VsZWN0Mi1yZXN1bHRzIC5zZWxlY3QyLWhpZ2hsaWdodGVkIHtcbiAgICBiYWNrZ3JvdW5kOiAjMzg3NWQ3O1xuICAgIGNvbG9yOiAjZmZmO1xufVxuXG4uc2VsZWN0Mi1yZXN1bHRzIGxpIGVtIHtcbiAgICBiYWNrZ3JvdW5kOiAjZmVmZmRlO1xuICAgIGZvbnQtc3R5bGU6IG5vcm1hbDtcbn1cblxuLnNlbGVjdDItcmVzdWx0cyAuc2VsZWN0Mi1oaWdobGlnaHRlZCBlbSB7XG4gICAgYmFja2dyb3VuZDogdHJhbnNwYXJlbnQ7XG59XG5cbi5zZWxlY3QyLXJlc3VsdHMgLnNlbGVjdDItaGlnaGxpZ2h0ZWQgdWwge1xuICAgIGJhY2tncm91bmQ6ICNmZmY7XG4gICAgY29sb3I6ICMwMDA7XG59XG5cbi5zZWxlY3QyLXJlc3VsdHMgLnNlbGVjdDItbm8tcmVzdWx0cyxcbi5zZWxlY3QyLXJlc3VsdHMgLnNlbGVjdDItc2VhcmNoaW5nLFxuLnNlbGVjdDItcmVzdWx0cyAuc2VsZWN0Mi1hamF4LWVycm9yLFxuLnNlbGVjdDItcmVzdWx0cyAuc2VsZWN0Mi1zZWxlY3Rpb24tbGltaXQge1xuICAgIGJhY2tncm91bmQ6ICNmNGY0ZjQ7XG4gICAgZGlzcGxheTogbGlzdC1pdGVtO1xuICAgIHBhZGRpbmctbGVmdDogNXB4O1xufVxuXG4vKlxuZGlzYWJsZWQgbG9vayBmb3IgZGlzYWJsZWQgY2hvaWNlcyBpbiB0aGUgcmVzdWx0cyBkcm9wZG93blxuKi9cbi5zZWxlY3QyLXJlc3VsdHMgLnNlbGVjdDItZGlzYWJsZWQuc2VsZWN0Mi1oaWdobGlnaHRlZCB7XG4gICAgY29sb3I6ICM2NjY7XG4gICAgYmFja2dyb3VuZDogI2Y0ZjRmNDtcbiAgICBkaXNwbGF5OiBsaXN0LWl0ZW07XG4gICAgY3Vyc29yOiBkZWZhdWx0O1xufVxuLnNlbGVjdDItcmVzdWx0cyAuc2VsZWN0Mi1kaXNhYmxlZCB7XG4gIGJhY2tncm91bmQ6ICNmNGY0ZjQ7XG4gIGRpc3BsYXk6IGxpc3QtaXRlbTtcbiAgY3Vyc29yOiBkZWZhdWx0O1xufVxuXG4uc2VsZWN0Mi1yZXN1bHRzIC5zZWxlY3QyLXNlbGVjdGVkIHtcbiAgICBkaXNwbGF5OiBub25lO1xufVxuXG4uc2VsZWN0Mi1tb3JlLXJlc3VsdHMuc2VsZWN0Mi1hY3RpdmUge1xuICAgIGJhY2tncm91bmQ6ICNmNGY0ZjQgdXJsKCdzZWxlY3QyLXNwaW5uZXIuZ2lmJykgbm8tcmVwZWF0IDEwMCU7XG59XG5cbi5zZWxlY3QyLXJlc3VsdHMgLnNlbGVjdDItYWpheC1lcnJvciB7XG4gICAgYmFja2dyb3VuZDogcmdiYSgyNTUsIDUwLCA1MCwgLjIpO1xufVxuXG4uc2VsZWN0Mi1tb3JlLXJlc3VsdHMge1xuICAgIGJhY2tncm91bmQ6ICNmNGY0ZjQ7XG4gICAgZGlzcGxheTogbGlzdC1pdGVtO1xufVxuXG4vKiBkaXNhYmxlZCBzdHlsZXMgKi9cblxuLnNlbGVjdDItY29udGFpbmVyLnNlbGVjdDItY29udGFpbmVyLWRpc2FibGVkIC5zZWxlY3QyLWNob2ljZSB7XG4gICAgYmFja2dyb3VuZC1jb2xvcjogI2Y0ZjRmNDtcbiAgICBiYWNrZ3JvdW5kLWltYWdlOiBub25lO1xuICAgIGJvcmRlcjogMXB4IHNvbGlkICNkZGQ7XG4gICAgY3Vyc29yOiBkZWZhdWx0O1xufVxuXG4uc2VsZWN0Mi1jb250YWluZXIuc2VsZWN0Mi1jb250YWluZXItZGlzYWJsZWQgLnNlbGVjdDItY2hvaWNlIC5zZWxlY3QyLWFycm93IHtcbiAgICBiYWNrZ3JvdW5kLWNvbG9yOiAjZjRmNGY0O1xuICAgIGJhY2tncm91bmQtaW1hZ2U6IG5vbmU7XG4gICAgYm9yZGVyLWxlZnQ6IDA7XG59XG5cbi5zZWxlY3QyLWNvbnRhaW5lci5zZWxlY3QyLWNvbnRhaW5lci1kaXNhYmxlZCAuc2VsZWN0Mi1jaG9pY2UgYWJiciB7XG4gICAgZGlzcGxheTogbm9uZTtcbn1cblxuXG4vKiBtdWx0aXNlbGVjdCAqL1xuXG4uc2VsZWN0Mi1jb250YWluZXItbXVsdGkgLnNlbGVjdDItY2hvaWNlcyB7XG4gICAgaGVpZ2h0OiBhdXRvICFpbXBvcnRhbnQ7XG4gICAgaGVpZ2h0OiAxJTtcbiAgICBtYXJnaW46IDA7XG4gICAgcGFkZGluZzogMCA1cHggMCAwO1xuICAgIHBvc2l0aW9uOiByZWxhdGl2ZTtcblxuICAgIGJvcmRlcjogMXB4IHNvbGlkICNhYWE7XG4gICAgY3Vyc29yOiB0ZXh0O1xuICAgIG92ZXJmbG93OiBoaWRkZW47XG5cbiAgICBiYWNrZ3JvdW5kLWNvbG9yOiAjZmZmO1xuICAgIGJhY2tncm91bmQtaW1hZ2U6IC13ZWJraXQtZ3JhZGllbnQobGluZWFyLCAwJSAwJSwgMCUgMTAwJSwgY29sb3Itc3RvcCgxJSwgI2VlZSksIGNvbG9yLXN0b3AoMTUlLCAjZmZmKSk7XG4gICAgYmFja2dyb3VuZC1pbWFnZTogLXdlYmtpdC1saW5lYXItZ3JhZGllbnQodG9wLCAjZWVlIDElLCAjZmZmIDE1JSk7XG4gICAgYmFja2dyb3VuZC1pbWFnZTogLW1vei1saW5lYXItZ3JhZGllbnQodG9wLCAjZWVlIDElLCAjZmZmIDE1JSk7XG4gICAgYmFja2dyb3VuZC1pbWFnZTogbGluZWFyLWdyYWRpZW50KHRvIGJvdHRvbSwgI2VlZSAxJSwgI2ZmZiAxNSUpO1xufVxuXG5odG1sW2Rpcj1cInJ0bFwiXSAuc2VsZWN0Mi1jb250YWluZXItbXVsdGkgLnNlbGVjdDItY2hvaWNlcyB7XG4gICAgcGFkZGluZzogMCAwIDAgNXB4O1xufVxuXG4uc2VsZWN0Mi1sb2NrZWQge1xuICBwYWRkaW5nOiAzcHggNXB4IDNweCA1cHggIWltcG9ydGFudDtcbn1cblxuLnNlbGVjdDItY29udGFpbmVyLW11bHRpIC5zZWxlY3QyLWNob2ljZXMge1xuICAgIG1pbi1oZWlnaHQ6IDI2cHg7XG59XG5cbi5zZWxlY3QyLWNvbnRhaW5lci1tdWx0aS5zZWxlY3QyLWNvbnRhaW5lci1hY3RpdmUgLnNlbGVjdDItY2hvaWNlcyB7XG4gICAgYm9yZGVyOiAxcHggc29saWQgIzU4OTdmYjtcbiAgICBvdXRsaW5lOiBub25lO1xuXG4gICAgLXdlYmtpdC1ib3gtc2hhZG93OiAwIDAgNXB4IHJnYmEoMCwgMCwgMCwgLjMpO1xuICAgICAgICAgICAgYm94LXNoYWRvdzogMCAwIDVweCByZ2JhKDAsIDAsIDAsIC4zKTtcbn1cbi5zZWxlY3QyLWNvbnRhaW5lci1tdWx0aSAuc2VsZWN0Mi1jaG9pY2VzIGxpIHtcbiAgICBmbG9hdDogbGVmdDtcbiAgICBsaXN0LXN0eWxlOiBub25lO1xufVxuaHRtbFtkaXI9XCJydGxcIl0gLnNlbGVjdDItY29udGFpbmVyLW11bHRpIC5zZWxlY3QyLWNob2ljZXMgbGlcbntcbiAgICBmbG9hdDogcmlnaHQ7XG59XG4uc2VsZWN0Mi1jb250YWluZXItbXVsdGkgLnNlbGVjdDItY2hvaWNlcyAuc2VsZWN0Mi1zZWFyY2gtZmllbGQge1xuICAgIG1hcmdpbjogMDtcbiAgICBwYWRkaW5nOiAwO1xuICAgIHdoaXRlLXNwYWNlOiBub3dyYXA7XG59XG5cbi5zZWxlY3QyLWNvbnRhaW5lci1tdWx0aSAuc2VsZWN0Mi1jaG9pY2VzIC5zZWxlY3QyLXNlYXJjaC1maWVsZCBpbnB1dCB7XG4gICAgcGFkZGluZzogNXB4O1xuICAgIG1hcmdpbjogMXB4IDA7XG5cbiAgICBmb250LWZhbWlseTogc2Fucy1zZXJpZjtcbiAgICBmb250LXNpemU6IDEwMCU7XG4gICAgY29sb3I6ICM2NjY7XG4gICAgb3V0bGluZTogMDtcbiAgICBib3JkZXI6IDA7XG4gICAgLXdlYmtpdC1ib3gtc2hhZG93OiBub25lO1xuICAgICAgICAgICAgYm94LXNoYWRvdzogbm9uZTtcbiAgICBiYWNrZ3JvdW5kOiB0cmFuc3BhcmVudCAhaW1wb3J0YW50O1xufVxuXG4uc2VsZWN0Mi1jb250YWluZXItbXVsdGkgLnNlbGVjdDItY2hvaWNlcyAuc2VsZWN0Mi1zZWFyY2gtZmllbGQgaW5wdXQuc2VsZWN0Mi1hY3RpdmUge1xuICAgIGJhY2tncm91bmQ6ICNmZmYgdXJsKCdzZWxlY3QyLXNwaW5uZXIuZ2lmJykgbm8tcmVwZWF0IDEwMCUgIWltcG9ydGFudDtcbn1cblxuLnNlbGVjdDItZGVmYXVsdCB7XG4gICAgY29sb3I6ICM5OTkgIWltcG9ydGFudDtcbn1cblxuLnNlbGVjdDItY29udGFpbmVyLW11bHRpIC5zZWxlY3QyLWNob2ljZXMgLnNlbGVjdDItc2VhcmNoLWNob2ljZSB7XG4gICAgcGFkZGluZzogM3B4IDVweCAzcHggMThweDtcbiAgICBtYXJnaW46IDNweCAwIDNweCA1cHg7XG4gICAgcG9zaXRpb246IHJlbGF0aXZlO1xuXG4gICAgbGluZS1oZWlnaHQ6IDEzcHg7XG4gICAgY29sb3I6ICMzMzM7XG4gICAgY3Vyc29yOiBkZWZhdWx0O1xuICAgIGJvcmRlcjogMXB4IHNvbGlkICNhYWFhYWE7XG5cbiAgICBib3JkZXItcmFkaXVzOiAzcHg7XG5cbiAgICAtd2Via2l0LWJveC1zaGFkb3c6IDAgMCAycHggI2ZmZiBpbnNldCwgMCAxcHggMCByZ2JhKDAsIDAsIDAsIDAuMDUpO1xuICAgICAgICAgICAgYm94LXNoYWRvdzogMCAwIDJweCAjZmZmIGluc2V0LCAwIDFweCAwIHJnYmEoMCwgMCwgMCwgMC4wNSk7XG5cbiAgICBiYWNrZ3JvdW5kLWNsaXA6IHBhZGRpbmctYm94O1xuXG4gICAgLXdlYmtpdC10b3VjaC1jYWxsb3V0OiBub25lO1xuICAgICAgLXdlYmtpdC11c2VyLXNlbGVjdDogbm9uZTtcbiAgICAgICAgIC1tb3otdXNlci1zZWxlY3Q6IG5vbmU7XG4gICAgICAgICAgLW1zLXVzZXItc2VsZWN0OiBub25lO1xuICAgICAgICAgICAgICB1c2VyLXNlbGVjdDogbm9uZTtcblxuICAgIGJhY2tncm91bmQtY29sb3I6ICNlNGU0ZTQ7XG4gICAgZmlsdGVyOiBwcm9naWQ6RFhJbWFnZVRyYW5zZm9ybS5NaWNyb3NvZnQuZ3JhZGllbnQoc3RhcnRDb2xvcnN0cj0nI2VlZWVlZScsIGVuZENvbG9yc3RyPScjZjRmNGY0JywgR3JhZGllbnRUeXBlPTApO1xuICAgIGJhY2tncm91bmQtaW1hZ2U6IC13ZWJraXQtZ3JhZGllbnQobGluZWFyLCAwJSAwJSwgMCUgMTAwJSwgY29sb3Itc3RvcCgyMCUsICNmNGY0ZjQpLCBjb2xvci1zdG9wKDUwJSwgI2YwZjBmMCksIGNvbG9yLXN0b3AoNTIlLCAjZThlOGU4KSwgY29sb3Itc3RvcCgxMDAlLCAjZWVlKSk7XG4gICAgYmFja2dyb3VuZC1pbWFnZTogLXdlYmtpdC1saW5lYXItZ3JhZGllbnQodG9wLCAjZjRmNGY0IDIwJSwgI2YwZjBmMCA1MCUsICNlOGU4ZTggNTIlLCAjZWVlIDEwMCUpO1xuICAgIGJhY2tncm91bmQtaW1hZ2U6IC1tb3otbGluZWFyLWdyYWRpZW50KHRvcCwgI2Y0ZjRmNCAyMCUsICNmMGYwZjAgNTAlLCAjZThlOGU4IDUyJSwgI2VlZSAxMDAlKTtcbiAgICBiYWNrZ3JvdW5kLWltYWdlOiBsaW5lYXItZ3JhZGllbnQodG8gYm90dG9tLCAjZjRmNGY0IDIwJSwgI2YwZjBmMCA1MCUsICNlOGU4ZTggNTIlLCAjZWVlIDEwMCUpO1xufVxuaHRtbFtkaXI9XCJydGxcIl0gLnNlbGVjdDItY29udGFpbmVyLW11bHRpIC5zZWxlY3QyLWNob2ljZXMgLnNlbGVjdDItc2VhcmNoLWNob2ljZVxue1xuICAgIG1hcmdpbjogM3B4IDVweCAzcHggMDtcbiAgICBwYWRkaW5nOiAzcHggMThweCAzcHggNXB4O1xufVxuLnNlbGVjdDItY29udGFpbmVyLW11bHRpIC5zZWxlY3QyLWNob2ljZXMgLnNlbGVjdDItc2VhcmNoLWNob2ljZSAuc2VsZWN0Mi1jaG9zZW4ge1xuICAgIGN1cnNvcjogZGVmYXVsdDtcbn1cbi5zZWxlY3QyLWNvbnRhaW5lci1tdWx0aSAuc2VsZWN0Mi1jaG9pY2VzIC5zZWxlY3QyLXNlYXJjaC1jaG9pY2UtZm9jdXMge1xuICAgIGJhY2tncm91bmQ6ICNkNGQ0ZDQ7XG59XG5cbi5zZWxlY3QyLXNlYXJjaC1jaG9pY2UtY2xvc2Uge1xuICAgIGRpc3BsYXk6IGJsb2NrO1xuICAgIHdpZHRoOiAxMnB4O1xuICAgIGhlaWdodDogMTNweDtcbiAgICBwb3NpdGlvbjogYWJzb2x1dGU7XG4gICAgcmlnaHQ6IDNweDtcbiAgICB0b3A6IDRweDtcblxuICAgIGZvbnQtc2l6ZTogMXB4O1xuICAgIG91dGxpbmU6IG5vbmU7XG4gICAgYmFja2dyb3VuZDogdXJsKCdzZWxlY3QyLnBuZycpIHJpZ2h0IHRvcCBuby1yZXBlYXQ7XG59XG5odG1sW2Rpcj1cInJ0bFwiXSAuc2VsZWN0Mi1zZWFyY2gtY2hvaWNlLWNsb3NlIHtcbiAgICByaWdodDogYXV0bztcbiAgICBsZWZ0OiAzcHg7XG59XG5cbi5zZWxlY3QyLWNvbnRhaW5lci1tdWx0aSAuc2VsZWN0Mi1zZWFyY2gtY2hvaWNlLWNsb3NlIHtcbiAgICBsZWZ0OiAzcHg7XG59XG5cbmh0bWxbZGlyPVwicnRsXCJdIC5zZWxlY3QyLWNvbnRhaW5lci1tdWx0aSAuc2VsZWN0Mi1zZWFyY2gtY2hvaWNlLWNsb3NlIHtcbiAgICBsZWZ0OiBhdXRvO1xuICAgIHJpZ2h0OiAycHg7XG59XG5cbi5zZWxlY3QyLWNvbnRhaW5lci1tdWx0aSAuc2VsZWN0Mi1jaG9pY2VzIC5zZWxlY3QyLXNlYXJjaC1jaG9pY2UgLnNlbGVjdDItc2VhcmNoLWNob2ljZS1jbG9zZTpob3ZlciB7XG4gIGJhY2tncm91bmQtcG9zaXRpb246IHJpZ2h0IC0xMXB4O1xufVxuLnNlbGVjdDItY29udGFpbmVyLW11bHRpIC5zZWxlY3QyLWNob2ljZXMgLnNlbGVjdDItc2VhcmNoLWNob2ljZS1mb2N1cyAuc2VsZWN0Mi1zZWFyY2gtY2hvaWNlLWNsb3NlIHtcbiAgICBiYWNrZ3JvdW5kLXBvc2l0aW9uOiByaWdodCAtMTFweDtcbn1cblxuLyogZGlzYWJsZWQgc3R5bGVzICovXG4uc2VsZWN0Mi1jb250YWluZXItbXVsdGkuc2VsZWN0Mi1jb250YWluZXItZGlzYWJsZWQgLnNlbGVjdDItY2hvaWNlcyB7XG4gICAgYmFja2dyb3VuZC1jb2xvcjogI2Y0ZjRmNDtcbiAgICBiYWNrZ3JvdW5kLWltYWdlOiBub25lO1xuICAgIGJvcmRlcjogMXB4IHNvbGlkICNkZGQ7XG4gICAgY3Vyc29yOiBkZWZhdWx0O1xufVxuXG4uc2VsZWN0Mi1jb250YWluZXItbXVsdGkuc2VsZWN0Mi1jb250YWluZXItZGlzYWJsZWQgLnNlbGVjdDItY2hvaWNlcyAuc2VsZWN0Mi1zZWFyY2gtY2hvaWNlIHtcbiAgICBwYWRkaW5nOiAzcHggNXB4IDNweCA1cHg7XG4gICAgYm9yZGVyOiAxcHggc29saWQgI2RkZDtcbiAgICBiYWNrZ3JvdW5kLWltYWdlOiBub25lO1xuICAgIGJhY2tncm91bmQtY29sb3I6ICNmNGY0ZjQ7XG59XG5cbi5zZWxlY3QyLWNvbnRhaW5lci1tdWx0aS5zZWxlY3QyLWNvbnRhaW5lci1kaXNhYmxlZCAuc2VsZWN0Mi1jaG9pY2VzIC5zZWxlY3QyLXNlYXJjaC1jaG9pY2UgLnNlbGVjdDItc2VhcmNoLWNob2ljZS1jbG9zZSB7ICAgIGRpc3BsYXk6IG5vbmU7XG4gICAgYmFja2dyb3VuZDogbm9uZTtcbn1cbi8qIGVuZCBtdWx0aXNlbGVjdCAqL1xuXG5cbi5zZWxlY3QyLXJlc3VsdC1zZWxlY3RhYmxlIC5zZWxlY3QyLW1hdGNoLFxuLnNlbGVjdDItcmVzdWx0LXVuc2VsZWN0YWJsZSAuc2VsZWN0Mi1tYXRjaCB7XG4gICAgdGV4dC1kZWNvcmF0aW9uOiB1bmRlcmxpbmU7XG59XG5cbi5zZWxlY3QyLW9mZnNjcmVlbiwgLnNlbGVjdDItb2Zmc2NyZWVuOmZvY3VzIHtcbiAgICBjbGlwOiByZWN0KDAgMCAwIDApICFpbXBvcnRhbnQ7XG4gICAgd2lkdGg6IDFweCAhaW1wb3J0YW50O1xuICAgIGhlaWdodDogMXB4ICFpbXBvcnRhbnQ7XG4gICAgYm9yZGVyOiAwICFpbXBvcnRhbnQ7XG4gICAgbWFyZ2luOiAwICFpbXBvcnRhbnQ7XG4gICAgcGFkZGluZzogMCAhaW1wb3J0YW50O1xuICAgIG92ZXJmbG93OiBoaWRkZW4gIWltcG9ydGFudDtcbiAgICBwb3NpdGlvbjogYWJzb2x1dGUgIWltcG9ydGFudDtcbiAgICBvdXRsaW5lOiAwICFpbXBvcnRhbnQ7XG4gICAgbGVmdDogMHB4ICFpbXBvcnRhbnQ7XG4gICAgdG9wOiAwcHggIWltcG9ydGFudDtcbn1cblxuLnNlbGVjdDItZGlzcGxheS1ub25lIHtcbiAgICBkaXNwbGF5OiBub25lO1xufVxuXG4uc2VsZWN0Mi1tZWFzdXJlLXNjcm9sbGJhciB7XG4gICAgcG9zaXRpb246IGFic29sdXRlO1xuICAgIHRvcDogLTEwMDAwcHg7XG4gICAgbGVmdDogLTEwMDAwcHg7XG4gICAgd2lkdGg6IDEwMHB4O1xuICAgIGhlaWdodDogMTAwcHg7XG4gICAgb3ZlcmZsb3c6IHNjcm9sbDtcbn1cblxuLyogUmV0aW5hLWl6ZSBpY29ucyAqL1xuXG5AbWVkaWEgb25seSBzY3JlZW4gYW5kICgtd2Via2l0LW1pbi1kZXZpY2UtcGl4ZWwtcmF0aW86IDEuNSksIG9ubHkgc2NyZWVuIGFuZCAobWluLXJlc29sdXRpb246IDJkcHB4KSAge1xuICAgIC5zZWxlY3QyLXNlYXJjaCBpbnB1dCxcbiAgICAuc2VsZWN0Mi1zZWFyY2gtY2hvaWNlLWNsb3NlLFxuICAgIC5zZWxlY3QyLWNvbnRhaW5lciAuc2VsZWN0Mi1jaG9pY2UgYWJicixcbiAgICAuc2VsZWN0Mi1jb250YWluZXIgLnNlbGVjdDItY2hvaWNlIC5zZWxlY3QyLWFycm93IGIge1xuICAgICAgICBiYWNrZ3JvdW5kLWltYWdlOiB1cmwoJ3NlbGVjdDJ4Mi5wbmcnKSAhaW1wb3J0YW50O1xuICAgICAgICBiYWNrZ3JvdW5kLXJlcGVhdDogbm8tcmVwZWF0ICFpbXBvcnRhbnQ7XG4gICAgICAgIGJhY2tncm91bmQtc2l6ZTogNjBweCA0MHB4ICFpbXBvcnRhbnQ7XG4gICAgfVxuXG4gICAgLnNlbGVjdDItc2VhcmNoIGlucHV0IHtcbiAgICAgICAgYmFja2dyb3VuZC1wb3NpdGlvbjogMTAwJSAtMjFweCAhaW1wb3J0YW50O1xuICAgIH1cbn1cbiJdLCJzb3VyY2VSb290IjoiIn0= */</style><style>/**
* Strengthify - show the weakness of a password (uses zxcvbn for this)
* https://github.com/MorrisJobke/strengthify
* Version: 0.5.9
* License: The MIT License (MIT)
* Copyright (c) 2013-2020 Morris Jobke <morris.jobke@gmail.com>
*/

.strengthify-wrapper {
position: relative;
}

.strengthify-wrapper > * {
-ms-filter:"progid:DXImageTransform.Microsoft.Alpha(Opacity=0)";
filter: alpha(opacity=0);
opacity: 0;
-webkit-transition:all .5s ease-in-out;
-moz-transition:all .5s ease-in-out;
transition:all .5s ease-in-out;
}

.strengthify-bg, .strengthify-container, .strengthify-separator {
height: 3px;
}

.strengthify-bg, .strengthify-container {
display: block;
position: absolute;
width: 100%;
}

.strengthify-bg {
background-color: #BBB;
}

.strengthify-separator {
display: inline-block;
position: absolute;
background-color: #FFF;
width: 1px;
z-index: 10;
}

.password-bad {
background-color: #C33;
}
.password-medium {
background-color: #F80;
}
.password-good {
background-color: #3C3;
}

div[data-strengthifyMessage] {
padding: 3px 8px;
}

.strengthify-tiles{
float: right;
}

/*# sourceMappingURL=data:application/json;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIndlYnBhY2s6Ly8uL25vZGVfbW9kdWxlcy9zdHJlbmd0aGlmeS9zdHJlbmd0aGlmeS5jc3MiXSwibmFtZXMiOltdLCJtYXBwaW5ncyI6IkFBQUE7Ozs7OztFQU1FOztBQUVGO0lBQ0ksa0JBQWtCO0FBQ3RCOztBQUVBO0NBQ0MsK0RBQStEO0NBQy9ELHdCQUF3QjtDQUN4QixVQUFVO0NBQ1Ysc0NBQXNDO0NBQ3RDLG1DQUFtQztDQUNuQyw4QkFBOEI7QUFDL0I7O0FBRUE7Q0FDQyxXQUFXO0FBQ1o7O0FBRUE7Q0FDQyxjQUFjO0NBQ2Qsa0JBQWtCO0NBQ2xCLFdBQVc7QUFDWjs7QUFFQTtDQUNDLHNCQUFzQjtBQUN2Qjs7QUFFQTtDQUNDLHFCQUFxQjtDQUNyQixrQkFBa0I7Q0FDbEIsc0JBQXNCO0NBQ3RCLFVBQVU7Q0FDVixXQUFXO0FBQ1o7O0FBRUE7Q0FDQyxzQkFBc0I7QUFDdkI7QUFDQTtDQUNDLHNCQUFzQjtBQUN2QjtBQUNBO0NBQ0Msc0JBQXNCO0FBQ3ZCOztBQUVBO0lBQ0ksZ0JBQWdCO0FBQ3BCOztBQUVBO0NBQ0MsWUFBWTtBQUNiIiwic291cmNlc0NvbnRlbnQiOlsiLyoqXG4gKiBTdHJlbmd0aGlmeSAtIHNob3cgdGhlIHdlYWtuZXNzIG9mIGEgcGFzc3dvcmQgKHVzZXMgenhjdmJuIGZvciB0aGlzKVxuICogaHR0cHM6Ly9naXRodWIuY29tL01vcnJpc0pvYmtlL3N0cmVuZ3RoaWZ5XG4gKiBWZXJzaW9uOiAwLjUuOVxuICogTGljZW5zZTogVGhlIE1JVCBMaWNlbnNlIChNSVQpXG4gKiBDb3B5cmlnaHQgKGMpIDIwMTMtMjAyMCBNb3JyaXMgSm9ia2UgPG1vcnJpcy5qb2JrZUBnbWFpbC5jb20+XG4gKi9cblxuLnN0cmVuZ3RoaWZ5LXdyYXBwZXIge1xuICAgIHBvc2l0aW9uOiByZWxhdGl2ZTtcbn1cblxuLnN0cmVuZ3RoaWZ5LXdyYXBwZXIgPiAqIHtcblx0LW1zLWZpbHRlcjpcInByb2dpZDpEWEltYWdlVHJhbnNmb3JtLk1pY3Jvc29mdC5BbHBoYShPcGFjaXR5PTApXCI7XG5cdGZpbHRlcjogYWxwaGEob3BhY2l0eT0wKTtcblx0b3BhY2l0eTogMDtcblx0LXdlYmtpdC10cmFuc2l0aW9uOmFsbCAuNXMgZWFzZS1pbi1vdXQ7XG5cdC1tb3otdHJhbnNpdGlvbjphbGwgLjVzIGVhc2UtaW4tb3V0O1xuXHR0cmFuc2l0aW9uOmFsbCAuNXMgZWFzZS1pbi1vdXQ7XG59XG5cbi5zdHJlbmd0aGlmeS1iZywgLnN0cmVuZ3RoaWZ5LWNvbnRhaW5lciwgLnN0cmVuZ3RoaWZ5LXNlcGFyYXRvciB7XG5cdGhlaWdodDogM3B4O1xufVxuXG4uc3RyZW5ndGhpZnktYmcsIC5zdHJlbmd0aGlmeS1jb250YWluZXIge1xuXHRkaXNwbGF5OiBibG9jaztcblx0cG9zaXRpb246IGFic29sdXRlO1xuXHR3aWR0aDogMTAwJTtcbn1cblxuLnN0cmVuZ3RoaWZ5LWJnIHtcblx0YmFja2dyb3VuZC1jb2xvcjogI0JCQjtcbn1cblxuLnN0cmVuZ3RoaWZ5LXNlcGFyYXRvciB7XG5cdGRpc3BsYXk6IGlubGluZS1ibG9jaztcblx0cG9zaXRpb246IGFic29sdXRlO1xuXHRiYWNrZ3JvdW5kLWNvbG9yOiAjRkZGO1xuXHR3aWR0aDogMXB4O1xuXHR6LWluZGV4OiAxMDtcbn1cblxuLnBhc3N3b3JkLWJhZCB7XG5cdGJhY2tncm91bmQtY29sb3I6ICNDMzM7XG59XG4ucGFzc3dvcmQtbWVkaXVtIHtcblx0YmFja2dyb3VuZC1jb2xvcjogI0Y4MDtcbn1cbi5wYXNzd29yZC1nb29kIHtcblx0YmFja2dyb3VuZC1jb2xvcjogIzNDMztcbn1cblxuZGl2W2RhdGEtc3RyZW5ndGhpZnlNZXNzYWdlXSB7XG4gICAgcGFkZGluZzogM3B4IDhweDtcbn1cblxuLnN0cmVuZ3RoaWZ5LXRpbGVze1xuXHRmbG9hdDogcmlnaHQ7XG59XG4iXSwic291cmNlUm9vdCI6IiJ9 */</style><style>.ui-widget-content{border:1px solid var(--color-border);background:var(--color-main-background) none;color:var(--color-main-text)}.ui-widget-content a{color:var(--color-main-text)}.ui-widget-header{border:none;color:var(--color-main-text);background-image:none}.ui-widget-header a{color:var(--color-main-text)}.ui-state-default,.ui-widget-content .ui-state-default,.ui-widget-header .ui-state-default{border:1px solid var(--color-border);background:var(--color-main-background) none;font-weight:bold;color:#555}.ui-state-default a,.ui-state-default a:link,.ui-state-default a:visited{color:#555}.ui-state-hover,.ui-widget-content .ui-state-hover,.ui-widget-header .ui-state-hover,.ui-state-focus,.ui-widget-content .ui-state-focus,.ui-widget-header .ui-state-focus{border:1px solid #ddd;background:var(--color-main-background) none;font-weight:bold;color:var(--color-main-text)}.ui-state-hover a,.ui-state-hover a:hover,.ui-state-hover a:link,.ui-state-hover a:visited{color:var(--color-main-text)}.ui-state-active,.ui-widget-content .ui-state-active,.ui-widget-header .ui-state-active{border:1px solid var(--color-primary-element);background:var(--color-main-background) none;font-weight:bold;color:var(--color-main-text)}.ui-state-active a,.ui-state-active a:link,.ui-state-active a:visited{color:var(--color-main-text)}.ui-state-highlight,.ui-widget-content .ui-state-highlight,.ui-widget-header .ui-state-highlight{border:1px solid var(--color-main-background);background:var(--color-main-background) none;color:var(--color-main-text);font-weight:600}.ui-state-highlight a,.ui-widget-content .ui-state-highlight a,.ui-widget-header .ui-state-highlight a{color:var(--color-text-maxcontrast)}.ui-state-error,.ui-widget-content .ui-state-error,.ui-widget-header .ui-state-error{border:var(--color-error);background:var(--color-error) none;color:#fff}.ui-state-error a,.ui-widget-content .ui-state-error a,.ui-widget-header .ui-state-error a{color:#fff}.ui-state-error-text,.ui-widget-content .ui-state-error-text,.ui-widget-header .ui-state-error-text{color:#fff}.ui-state-default .ui-icon{background-image:url(data:image/png;base64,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)}.ui-state-hover .ui-icon,.ui-state-focus .ui-icon{background-image:url(data:image/png;base64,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)}.ui-state-active .ui-icon{background-image:url(data:image/png;base64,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)}.ui-state-highlight .ui-icon{background-image:url(data:image/png;base64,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)}.ui-state-error .ui-icon,.ui-state-error-text .ui-icon{background-image:url(data:image/png;base64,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)}.ui-icon.ui-icon-none{display:none}.ui-widget-overlay{background:#666 url(data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAACgAAAAoAQMAAAC2MCouAAAABlBMVEVmZmZ1dXVT6N0BAAAAUklEQVQIW8XNsQ3AIAwF0bMoKBmBURgNj8YojEBJEcXwu2yQ+p507BTeWDnozPISjPpY4O0W6CqEisUtiG/EF+IT8YG4fznihnhCPCNeEK/89D1Gd22TNOyXVAAAAABJRU5ErkJggg==) 50% 50% repeat;opacity:.5}.ui-widget-shadow{margin:-5px 0 0 -5px;padding:5px;background:#000 url(data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAACgAAABkAQMAAADOquA5AAAAA1BMVEUAAACnej3aAAAADklEQVQYGWMYBaOABgAAAlgAARbiVEcAAAAASUVORK5CYII=) 50% 50% repeat-x;opacity:.2;border-radius:5px}.ui-tabs{border:none}.ui-tabs .ui-tabs-nav.ui-corner-all{border-end-start-radius:0;border-end-end-radius:0}.ui-tabs .ui-tabs-nav{background:none;margin-bottom:15px}.ui-tabs .ui-tabs-nav .ui-state-default{border:none;border-bottom:1px solid rgba(0,0,0,0);font-weight:normal;margin:0 !important;padding:0 !important}.ui-tabs .ui-tabs-nav .ui-state-hover,.ui-tabs .ui-tabs-nav .ui-state-active{border:none;border-bottom:1px solid var(--color-main-text);color:var(--color-main-text)}.ui-tabs .ui-tabs-nav .ui-state-hover a,.ui-tabs .ui-tabs-nav .ui-state-hover a:link,.ui-tabs .ui-tabs-nav .ui-state-hover a:hover,.ui-tabs .ui-tabs-nav .ui-state-hover a:visited,.ui-tabs .ui-tabs-nav .ui-state-active a,.ui-tabs .ui-tabs-nav .ui-state-active a:link,.ui-tabs .ui-tabs-nav .ui-state-active a:hover,.ui-tabs .ui-tabs-nav .ui-state-active a:visited{color:var(--color-main-text)}.ui-tabs .ui-tabs-nav .ui-state-active{font-weight:bold}.ui-autocomplete.ui-menu{padding:0}.ui-autocomplete.ui-menu.item-count-1,.ui-autocomplete.ui-menu.item-count-2{overflow-y:hidden}.ui-autocomplete.ui-menu .ui-menu-item a{color:var(--color-text-maxcontrast);display:block;padding:4px;padding-inline-start:14px}.ui-autocomplete.ui-menu .ui-menu-item a.ui-state-focus,.ui-autocomplete.ui-menu .ui-menu-item a.ui-state-active{box-shadow:inset 4px 0 var(--color-primary-element);color:var(--color-main-text)}.ui-autocomplete.ui-widget-content{background:var(--color-main-background);border-top:none}.ui-autocomplete.ui-corner-all{border-radius:0;border-end-start-radius:var(--border-radius);border-end-end-radius:var(--border-radius)}.ui-autocomplete .ui-state-hover,.ui-autocomplete .ui-widget-content .ui-state-hover,.ui-autocomplete .ui-widget-header .ui-state-hover,.ui-autocomplete .ui-state-focus,.ui-autocomplete .ui-widget-content .ui-state-focus,.ui-autocomplete .ui-widget-header .ui-state-focus{border:1px solid rgba(0,0,0,0);background:inherit;color:var(--color-primary-element)}.ui-autocomplete .ui-menu-item a{border-radius:0 !important}.ui-button.primary{background-color:var(--color-primary-element);color:var(--color-primary-element-text);border:1px solid var(--color-primary-element-text)}.ui-button:hover{font-weight:bold !important}.ui-draggable-handle,.ui-selectable{touch-action:pan-y}
/*# sourceMappingURL=data:application/json;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIndlYnBhY2s6Ly8uL2NvcmUvc3JjL2pxdWVyeS9jc3MvanF1ZXJ5LXVpLWZpeGVzLnNjc3MiXSwibmFtZXMiOltdLCJtYXBwaW5ncyI6IkFBTUEsbUJBQ0Msb0NBQUEsQ0FDQSw0Q0FBQSxDQUNBLDRCQUFBLENBR0QscUJBQ0MsNEJBQUEsQ0FHRCxrQkFDQyxXQUFBLENBQ0EsNEJBQUEsQ0FDQSxxQkFBQSxDQUdELG9CQUNDLDRCQUFBLENBS0QsMkZBR0Msb0NBQUEsQ0FDQSw0Q0FBQSxDQUNBLGdCQUFBLENBQ0EsVUFBQSxDQUdELHlFQUdDLFVBQUEsQ0FHRCwwS0FNQyxxQkFBQSxDQUNBLDRDQUFBLENBQ0EsZ0JBQUEsQ0FDQSw0QkFBQSxDQUdELDJGQUlDLDRCQUFBLENBR0Qsd0ZBR0MsNkNBQUEsQ0FDQSw0Q0FBQSxDQUNBLGdCQUFBLENBQ0EsNEJBQUEsQ0FHRCxzRUFHQyw0QkFBQSxDQUtELGlHQUdDLDZDQUFBLENBQ0EsNENBQUEsQ0FDQSw0QkFBQSxDQUNBLGVBQUEsQ0FHRCx1R0FHQyxtQ0FBQSxDQUdELHFGQUdDLHlCQUFBLENBQ0Esa0NBQUEsQ0FDQSxVQUFBLENBR0QsMkZBR0MsVUFBQSxDQUdELG9HQUdDLFVBQUEsQ0FLRCwyQkFDQyx3REFBQSxDQUdELGtEQUVDLHdEQUFBLENBR0QsMEJBQ0Msd0RBQUEsQ0FHRCw2QkFDQyx3REFBQSxDQUdELHVEQUVDLHdEQUFBLENBR0Qsc0JBQ0MsWUFBQSxDQU1ELG1CQUNDLHNFQUFBLENBQ0EsVUFBQSxDQUdELGtCQUNDLG9CQUFBLENBQ0EsV0FBQSxDQUNBLHdFQUFBLENBQ0EsVUFBQSxDQUNBLGlCQUFBLENBSUQsU0FDQyxXQUFBLENBRUEsb0NBQ0MseUJBQUEsQ0FDQSx1QkFBQSxDQUdELHNCQUNDLGVBQUEsQ0FDQSxrQkFBQSxDQUVBLHdDQUNDLFdBQUEsQ0FDQSxxQ0FBQSxDQUNBLGtCQUFBLENBQ0EsbUJBQUEsQ0FDQSxvQkFBQSxDQUdELDZFQUVDLFdBQUEsQ0FDQSw4Q0FBQSxDQUNBLDRCQUFBLENBQ0EsMFdBQ0MsNEJBQUEsQ0FHRix1Q0FDQyxnQkFBQSxDQU9GLHlCQUNDLFNBQUEsQ0FJQSw0RUFFQyxpQkFBQSxDQUdELHlDQUNDLG1DQUFBLENBQ0EsYUFBQSxDQUNBLFdBQUEsQ0FDQSx5QkFBQSxDQUVBLGlIQUNDLG1EQUFBLENBQ0EsNEJBQUEsQ0FLSCxtQ0FDQyx1Q0FBQSxDQUNBLGVBQUEsQ0FHRCwrQkFDQyxlQUFBLENBQ0EsNENBQUEsQ0FDQSwwQ0FBQSxDQUdELGdSQUtDLDhCQUFBLENBQ0Esa0JBQUEsQ0FDQSxrQ0FBQSxDQUlBLGlDQUNDLDBCQUFBLENBS0gsbUJBQ0MsNkNBQUEsQ0FDQSx1Q0FBQSxDQUNBLGtEQUFBLENBSUQsaUJBQ0ksMkJBQUEsQ0FLSixvQ0FFQyxrQkFBQSIsInNvdXJjZXNDb250ZW50IjpbIi8qKlxuICogU1BEWC1GaWxlQ29weXJpZ2h0VGV4dDogMjAxOSBOZXh0Y2xvdWQgR21iSCBhbmQgTmV4dGNsb3VkIGNvbnRyaWJ1dG9yc1xuICogU1BEWC1MaWNlbnNlLUlkZW50aWZpZXI6IEFHUEwtMy4wLW9yLWxhdGVyXG4gKi9cbi8qIENvbXBvbmVudCBjb250YWluZXJzXG4tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tKi9cbi51aS13aWRnZXQtY29udGVudCB7XG5cdGJvcmRlcjogMXB4IHNvbGlkIHZhcigtLWNvbG9yLWJvcmRlcik7XG5cdGJhY2tncm91bmQ6IHZhcigtLWNvbG9yLW1haW4tYmFja2dyb3VuZCkgbm9uZTtcblx0Y29sb3I6IHZhcigtLWNvbG9yLW1haW4tdGV4dCk7XG59XG5cbi51aS13aWRnZXQtY29udGVudCBhIHtcblx0Y29sb3I6IHZhcigtLWNvbG9yLW1haW4tdGV4dCk7XG59XG5cbi51aS13aWRnZXQtaGVhZGVyIHtcblx0Ym9yZGVyOiBub25lO1xuXHRjb2xvcjogdmFyKC0tY29sb3ItbWFpbi10ZXh0KTtcblx0YmFja2dyb3VuZC1pbWFnZTogbm9uZTtcbn1cblxuLnVpLXdpZGdldC1oZWFkZXIgYSB7XG5cdGNvbG9yOiB2YXIoLS1jb2xvci1tYWluLXRleHQpO1xufVxuXG4vKiBJbnRlcmFjdGlvbiBzdGF0ZXNcbi0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0qL1xuLnVpLXN0YXRlLWRlZmF1bHQsXG4udWktd2lkZ2V0LWNvbnRlbnQgLnVpLXN0YXRlLWRlZmF1bHQsXG4udWktd2lkZ2V0LWhlYWRlciAudWktc3RhdGUtZGVmYXVsdCB7XG5cdGJvcmRlcjogMXB4IHNvbGlkIHZhcigtLWNvbG9yLWJvcmRlcik7XG5cdGJhY2tncm91bmQ6IHZhcigtLWNvbG9yLW1haW4tYmFja2dyb3VuZCkgbm9uZTtcblx0Zm9udC13ZWlnaHQ6IGJvbGQ7XG5cdGNvbG9yOiAjNTU1O1xufVxuXG4udWktc3RhdGUtZGVmYXVsdCBhLFxuLnVpLXN0YXRlLWRlZmF1bHQgYTpsaW5rLFxuLnVpLXN0YXRlLWRlZmF1bHQgYTp2aXNpdGVkIHtcblx0Y29sb3I6ICM1NTU7XG59XG5cbi51aS1zdGF0ZS1ob3Zlcixcbi51aS13aWRnZXQtY29udGVudCAudWktc3RhdGUtaG92ZXIsXG4udWktd2lkZ2V0LWhlYWRlciAudWktc3RhdGUtaG92ZXIsXG4udWktc3RhdGUtZm9jdXMsXG4udWktd2lkZ2V0LWNvbnRlbnQgLnVpLXN0YXRlLWZvY3VzLFxuLnVpLXdpZGdldC1oZWFkZXIgLnVpLXN0YXRlLWZvY3VzIHtcblx0Ym9yZGVyOiAxcHggc29saWQgI2RkZDtcblx0YmFja2dyb3VuZDogdmFyKC0tY29sb3ItbWFpbi1iYWNrZ3JvdW5kKSBub25lO1xuXHRmb250LXdlaWdodDogYm9sZDtcblx0Y29sb3I6IHZhcigtLWNvbG9yLW1haW4tdGV4dCk7XG59XG5cbi51aS1zdGF0ZS1ob3ZlciBhLFxuLnVpLXN0YXRlLWhvdmVyIGE6aG92ZXIsXG4udWktc3RhdGUtaG92ZXIgYTpsaW5rLFxuLnVpLXN0YXRlLWhvdmVyIGE6dmlzaXRlZCB7XG5cdGNvbG9yOiB2YXIoLS1jb2xvci1tYWluLXRleHQpO1xufVxuXG4udWktc3RhdGUtYWN0aXZlLFxuLnVpLXdpZGdldC1jb250ZW50IC51aS1zdGF0ZS1hY3RpdmUsXG4udWktd2lkZ2V0LWhlYWRlciAudWktc3RhdGUtYWN0aXZlIHtcblx0Ym9yZGVyOiAxcHggc29saWQgdmFyKC0tY29sb3ItcHJpbWFyeS1lbGVtZW50KTtcblx0YmFja2dyb3VuZDogdmFyKC0tY29sb3ItbWFpbi1iYWNrZ3JvdW5kKSBub25lO1xuXHRmb250LXdlaWdodDogYm9sZDtcblx0Y29sb3I6IHZhcigtLWNvbG9yLW1haW4tdGV4dCk7XG59XG5cbi51aS1zdGF0ZS1hY3RpdmUgYSxcbi51aS1zdGF0ZS1hY3RpdmUgYTpsaW5rLFxuLnVpLXN0YXRlLWFjdGl2ZSBhOnZpc2l0ZWQge1xuXHRjb2xvcjogdmFyKC0tY29sb3ItbWFpbi10ZXh0KTtcbn1cblxuLyogSW50ZXJhY3Rpb24gQ3Vlc1xuLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLSovXG4udWktc3RhdGUtaGlnaGxpZ2h0LFxuLnVpLXdpZGdldC1jb250ZW50IC51aS1zdGF0ZS1oaWdobGlnaHQsXG4udWktd2lkZ2V0LWhlYWRlciAudWktc3RhdGUtaGlnaGxpZ2h0IHtcblx0Ym9yZGVyOiAxcHggc29saWQgdmFyKC0tY29sb3ItbWFpbi1iYWNrZ3JvdW5kKTtcblx0YmFja2dyb3VuZDogdmFyKC0tY29sb3ItbWFpbi1iYWNrZ3JvdW5kKSBub25lO1xuXHRjb2xvcjogdmFyKC0tY29sb3ItbWFpbi10ZXh0KTtcblx0Zm9udC13ZWlnaHQ6IDYwMDtcbn1cblxuLnVpLXN0YXRlLWhpZ2hsaWdodCBhLFxuLnVpLXdpZGdldC1jb250ZW50IC51aS1zdGF0ZS1oaWdobGlnaHQgYSxcbi51aS13aWRnZXQtaGVhZGVyIC51aS1zdGF0ZS1oaWdobGlnaHQgYSB7XG5cdGNvbG9yOiB2YXIoLS1jb2xvci10ZXh0LW1heGNvbnRyYXN0KTtcbn1cblxuLnVpLXN0YXRlLWVycm9yLFxuLnVpLXdpZGdldC1jb250ZW50IC51aS1zdGF0ZS1lcnJvcixcbi51aS13aWRnZXQtaGVhZGVyIC51aS1zdGF0ZS1lcnJvciB7XG5cdGJvcmRlcjogdmFyKC0tY29sb3ItZXJyb3IpO1xuXHRiYWNrZ3JvdW5kOiB2YXIoLS1jb2xvci1lcnJvcikgbm9uZTtcblx0Y29sb3I6ICNmZmZmZmY7XG59XG5cbi51aS1zdGF0ZS1lcnJvciBhLFxuLnVpLXdpZGdldC1jb250ZW50IC51aS1zdGF0ZS1lcnJvciBhLFxuLnVpLXdpZGdldC1oZWFkZXIgLnVpLXN0YXRlLWVycm9yIGEge1xuXHRjb2xvcjogI2ZmZmZmZjtcbn1cblxuLnVpLXN0YXRlLWVycm9yLXRleHQsXG4udWktd2lkZ2V0LWNvbnRlbnQgLnVpLXN0YXRlLWVycm9yLXRleHQsXG4udWktd2lkZ2V0LWhlYWRlciAudWktc3RhdGUtZXJyb3ItdGV4dCB7XG5cdGNvbG9yOiAjZmZmZmZmO1xufVxuXG4vKiBJY29uc1xuLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLSovXG4udWktc3RhdGUtZGVmYXVsdCAudWktaWNvbiB7XG5cdGJhY2tncm91bmQtaW1hZ2U6IHVybCgnaW1hZ2VzL3VpLWljb25zXzFkMmQ0NF8yNTZ4MjQwLnBuZycpO1xufVxuXG4udWktc3RhdGUtaG92ZXIgLnVpLWljb24sXG4udWktc3RhdGUtZm9jdXMgLnVpLWljb24ge1xuXHRiYWNrZ3JvdW5kLWltYWdlOiB1cmwoJ2ltYWdlcy91aS1pY29uc18xZDJkNDRfMjU2eDI0MC5wbmcnKTtcbn1cblxuLnVpLXN0YXRlLWFjdGl2ZSAudWktaWNvbiB7XG5cdGJhY2tncm91bmQtaW1hZ2U6IHVybCgnaW1hZ2VzL3VpLWljb25zXzFkMmQ0NF8yNTZ4MjQwLnBuZycpO1xufVxuXG4udWktc3RhdGUtaGlnaGxpZ2h0IC51aS1pY29uIHtcblx0YmFja2dyb3VuZC1pbWFnZTogdXJsKCdpbWFnZXMvdWktaWNvbnNfZmZmZmZmXzI1NngyNDAucG5nJyk7XG59XG5cbi51aS1zdGF0ZS1lcnJvciAudWktaWNvbixcbi51aS1zdGF0ZS1lcnJvci10ZXh0IC51aS1pY29uIHtcblx0YmFja2dyb3VuZC1pbWFnZTogdXJsKCdpbWFnZXMvdWktaWNvbnNfZmZkMjdhXzI1NngyNDAucG5nJyk7XG59XG5cbi51aS1pY29uLnVpLWljb24tbm9uZSB7XG5cdGRpc3BsYXk6IG5vbmU7XG59XG5cbi8qIE1pc2MgdmlzdWFsc1xuLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLSovXG4vKiBPdmVybGF5cyAqL1xuLnVpLXdpZGdldC1vdmVybGF5IHtcblx0YmFja2dyb3VuZDogIzY2NjY2NiB1cmwoJ2ltYWdlcy91aS1iZ19kaWFnb25hbHMtdGhpY2tfMjBfNjY2NjY2XzQweDQwLnBuZycpIDUwJSA1MCUgcmVwZWF0O1xuXHRvcGFjaXR5OiAuNTtcbn1cblxuLnVpLXdpZGdldC1zaGFkb3cge1xuXHRtYXJnaW46IC01cHggMCAwIC01cHg7XG5cdHBhZGRpbmc6IDVweDtcblx0YmFja2dyb3VuZDogIzAwMDAwMCB1cmwoJ2ltYWdlcy91aS1iZ19mbGF0XzEwXzAwMDAwMF80MHgxMDAucG5nJykgNTAlIDUwJSByZXBlYXQteDtcblx0b3BhY2l0eTogLjI7XG5cdGJvcmRlci1yYWRpdXM6IDVweDtcbn1cblxuLyogVGFicyBjdXN0b21pemF0aW9ucyAqL1xuLnVpLXRhYnMge1xuXHRib3JkZXI6IG5vbmU7XG5cblx0LnVpLXRhYnMtbmF2LnVpLWNvcm5lci1hbGwge1xuXHRcdGJvcmRlci1lbmQtc3RhcnQtcmFkaXVzOiAwO1xuXHRcdGJvcmRlci1lbmQtZW5kLXJhZGl1czogMDtcblx0fVxuXG5cdC51aS10YWJzLW5hdiB7XG5cdFx0YmFja2dyb3VuZDogbm9uZTtcblx0XHRtYXJnaW4tYm90dG9tOiAxNXB4O1xuXG5cdFx0LnVpLXN0YXRlLWRlZmF1bHQge1xuXHRcdFx0Ym9yZGVyOiBub25lO1xuXHRcdFx0Ym9yZGVyLWJvdHRvbTogMXB4IHNvbGlkIHRyYW5zcGFyZW50O1xuXHRcdFx0Zm9udC13ZWlnaHQ6IG5vcm1hbDtcblx0XHRcdG1hcmdpbjogMCAhaW1wb3J0YW50O1xuXHRcdFx0cGFkZGluZzogMCAhaW1wb3J0YW50O1xuXHRcdH1cblxuXHRcdC51aS1zdGF0ZS1ob3Zlcixcblx0XHQudWktc3RhdGUtYWN0aXZlIHtcblx0XHRcdGJvcmRlcjogbm9uZTtcblx0XHRcdGJvcmRlci1ib3R0b206IDFweCBzb2xpZCB2YXIoLS1jb2xvci1tYWluLXRleHQpO1xuXHRcdFx0Y29sb3I6IHZhcigtLWNvbG9yLW1haW4tdGV4dCk7XG5cdFx0XHRhLCBhOmxpbmssIGE6aG92ZXIsIGE6dmlzaXRlZCB7XG5cdFx0XHRcdGNvbG9yOiB2YXIoLS1jb2xvci1tYWluLXRleHQpO1xuXHRcdFx0fVxuXHRcdH1cblx0XHQudWktc3RhdGUtYWN0aXZlIHtcblx0XHRcdGZvbnQtd2VpZ2h0OiBib2xkO1xuXHRcdH1cblx0fVxufVxuXG4vKiBTZWxlY3QgbWVudXMgKi9cbi51aS1hdXRvY29tcGxldGUge1xuXHQmLnVpLW1lbnUge1xuXHRcdHBhZGRpbmc6IDA7XG5cblx0XHQvKiBzY3JvbGxpbmcgc3RhcnRzIGZyb20gdGhyZWUgaXRlbXMsXG5cdFx0ICogc28gaGlkZSBvdmVyZmxvdyBhbmQgc2Nyb2xsYmFycyBmb3IgYSBjbGVhbiBsYXlvdXQgKi9cblx0XHQmLml0ZW0tY291bnQtMSxcblx0XHQmLml0ZW0tY291bnQtMiB7XG5cdFx0XHRvdmVyZmxvdy15OiBoaWRkZW47XG5cdFx0fVxuXG5cdFx0LnVpLW1lbnUtaXRlbSBhIHtcblx0XHRcdGNvbG9yOiB2YXIoLS1jb2xvci10ZXh0LW1heGNvbnRyYXN0KTtcblx0XHRcdGRpc3BsYXk6IGJsb2NrO1xuXHRcdFx0cGFkZGluZzogNHB4O1xuXHRcdFx0cGFkZGluZy1pbmxpbmUtc3RhcnQ6IDE0cHg7XG5cblx0XHRcdCYudWktc3RhdGUtZm9jdXMsICYudWktc3RhdGUtYWN0aXZlIHtcblx0XHRcdFx0Ym94LXNoYWRvdzogaW5zZXQgNHB4IDAgdmFyKC0tY29sb3ItcHJpbWFyeS1lbGVtZW50KTtcblx0XHRcdFx0Y29sb3I6IHZhcigtLWNvbG9yLW1haW4tdGV4dCk7XG5cdFx0XHR9XG5cdFx0fVxuXHR9XG5cblx0Ji51aS13aWRnZXQtY29udGVudCB7XG5cdFx0YmFja2dyb3VuZDogdmFyKC0tY29sb3ItbWFpbi1iYWNrZ3JvdW5kKTtcblx0XHRib3JkZXItdG9wOiBub25lO1xuXHR9XG5cblx0Ji51aS1jb3JuZXItYWxsIHtcblx0XHRib3JkZXItcmFkaXVzOiAwO1xuXHRcdGJvcmRlci1lbmQtc3RhcnQtcmFkaXVzOiB2YXIoLS1ib3JkZXItcmFkaXVzKTtcblx0XHRib3JkZXItZW5kLWVuZC1yYWRpdXM6IHZhcigtLWJvcmRlci1yYWRpdXMpO1xuXHR9XG5cblx0LnVpLXN0YXRlLWhvdmVyLCAudWktd2lkZ2V0LWNvbnRlbnQgLnVpLXN0YXRlLWhvdmVyLFxuXHQudWktd2lkZ2V0LWhlYWRlciAudWktc3RhdGUtaG92ZXIsXG5cdC51aS1zdGF0ZS1mb2N1cyxcblx0LnVpLXdpZGdldC1jb250ZW50IC51aS1zdGF0ZS1mb2N1cyxcblx0LnVpLXdpZGdldC1oZWFkZXIgLnVpLXN0YXRlLWZvY3VzIHtcblx0XHRib3JkZXI6IDFweCBzb2xpZCB0cmFuc3BhcmVudDtcblx0XHRiYWNrZ3JvdW5kOiBpbmhlcml0O1xuXHRcdGNvbG9yOiB2YXIoLS1jb2xvci1wcmltYXJ5LWVsZW1lbnQpO1xuXHR9XG5cblx0LnVpLW1lbnUtaXRlbSB7XG5cdFx0YSB7XG5cdFx0XHRib3JkZXItcmFkaXVzOiAwICFpbXBvcnRhbnQ7XG5cdFx0fVxuXHR9XG59XG5cbi51aS1idXR0b24ucHJpbWFyeSB7XG5cdGJhY2tncm91bmQtY29sb3I6IHZhcigtLWNvbG9yLXByaW1hcnktZWxlbWVudCk7XG5cdGNvbG9yOiB2YXIoLS1jb2xvci1wcmltYXJ5LWVsZW1lbnQtdGV4dCk7XG5cdGJvcmRlcjogMXB4IHNvbGlkIHZhcigtLWNvbG9yLXByaW1hcnktZWxlbWVudC10ZXh0KTtcbn1cblxuLy8gZml4IHVpLWJ1dHRvbnMgb24gaG92ZXJcbi51aS1idXR0b246aG92ZXIge1xuICAgIGZvbnQtd2VpZ2h0OmJvbGQgIWltcG9ydGFudDtcbn1cblxuXG4vKiBEUkFHR0FCTEUgKi9cbi51aS1kcmFnZ2FibGUtaGFuZGxlLFxuLnVpLXNlbGVjdGFibGUge1xuXHR0b3VjaC1hY3Rpb246IHBhbi15O1xufVxuIl0sInNvdXJjZVJvb3QiOiIifQ== */</style><style>.oc-dialog{background:var(--color-main-background);border-radius:var(--border-radius-large);box-shadow:0 0 30px var(--color-box-shadow);color:var(--color-main-text);padding:24px;z-index:100001;font-size:100%;box-sizing:border-box;min-width:200px;top:50%;inset-inline-start:50%;transform:translate(-50%, -50%);max-height:calc(100% - 20px);max-width:calc(100% - 20px);overflow:auto}.oc-dialog-title{background:var(--color-main-background)}.oc-dialog-buttonrow{position:relative;display:flex;background:rgba(0,0,0,0);inset-inline-end:0;bottom:0;padding:0;padding-top:10px;box-sizing:border-box;width:100%;background-image:linear-gradient(rgba(255, 255, 255, 0), var(--color-main-background))}.oc-dialog-buttonrow.twobuttons{justify-content:space-between}.oc-dialog-buttonrow.onebutton,.oc-dialog-buttonrow.twobuttons.aside{justify-content:flex-end}.oc-dialog-buttonrow button{white-space:nowrap;overflow:hidden;text-overflow:ellipsis;height:44px;min-width:44px}.oc-dialog-close{position:absolute;width:44px !important;height:44px !important;top:4px;inset-inline-end:4px;padding:25px;background:var(--icon-close-dark) no-repeat center;opacity:.5;border-radius:var(--border-radius-pill)}.oc-dialog-close:hover,.oc-dialog-close:focus,.oc-dialog-close:active{opacity:1}.oc-dialog-dim{background-color:#000;opacity:.2;z-index:100001;position:fixed;top:0;inset-inline-start:0;width:100%;height:100%}body.theme--dark .oc-dialog-dim{opacity:.8}.oc-dialog-content{width:100%;max-width:550px}.oc-dialog.password-confirmation .oc-dialog-content{width:auto}.oc-dialog.password-confirmation .oc-dialog-content input[type=password]{width:100%}.oc-dialog.password-confirmation .oc-dialog-content label{display:none}
/*# sourceMappingURL=data:application/json;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIndlYnBhY2s6Ly8uL2NvcmUvc3JjL2pxdWVyeS9jc3MvanF1ZXJ5Lm9jZGlhbG9nLnNjc3MiXSwibmFtZXMiOltdLCJtYXBwaW5ncyI6IkFBSUEsV0FDQyx1Q0FBQSxDQUNBLHdDQUFBLENBQ0EsMkNBQUEsQ0FDQSw0QkFBQSxDQUNBLFlBQUEsQ0FDQSxjQUFBLENBQ0EsY0FBQSxDQUNBLHFCQUFBLENBQ0EsZUFBQSxDQUNBLE9BQUEsQ0FDQSxzQkFBQSxDQUNBLCtCQUFBLENBQ0EsNEJBQUEsQ0FDQSwyQkFBQSxDQUNBLGFBQUEsQ0FHRCxpQkFDQyx1Q0FBQSxDQUdELHFCQUNDLGlCQUFBLENBQ0EsWUFBQSxDQUNBLHdCQUFBLENBQ0Esa0JBQUEsQ0FDQSxRQUFBLENBQ0EsU0FBQSxDQUNBLGdCQUFBLENBQ0EscUJBQUEsQ0FDQSxVQUFBLENBQ0Esc0ZBQUEsQ0FFQSxnQ0FDTyw2QkFBQSxDQUdQLHFFQUVDLHdCQUFBLENBR0QsNEJBQ0ksa0JBQUEsQ0FDQSxlQUFBLENBQ0gsc0JBQUEsQ0FDQSxXQUFBLENBQ0EsY0FBQSxDQUlGLGlCQUNDLGlCQUFBLENBQ0EscUJBQUEsQ0FDQSxzQkFBQSxDQUNBLE9BQUEsQ0FDQSxvQkFBQSxDQUNBLFlBQUEsQ0FDQSxrREFBQSxDQUNBLFVBQUEsQ0FDQSx1Q0FBQSxDQUVBLHNFQUdDLFNBQUEsQ0FJRixlQUNDLHFCQUFBLENBQ0EsVUFBQSxDQUNBLGNBQUEsQ0FDQSxjQUFBLENBQ0EsS0FBQSxDQUNBLG9CQUFBLENBQ0EsVUFBQSxDQUNBLFdBQUEsQ0FHRCxnQ0FDQyxVQUFBLENBR0QsbUJBQ0MsVUFBQSxDQUNBLGVBQUEsQ0FJQSxvREFDQyxVQUFBLENBRUEseUVBQ0MsVUFBQSxDQUVELDBEQUNDLFlBQUEiLCJzb3VyY2VzQ29udGVudCI6WyIvKipcbiAqIFNQRFgtRmlsZUNvcHlyaWdodFRleHQ6IDIwMTcgTmV4dGNsb3VkIEdtYkggYW5kIE5leHRjbG91ZCBjb250cmlidXRvcnNcbiAqIFNQRFgtTGljZW5zZS1JZGVudGlmaWVyOiBBR1BMLTMuMC1vci1sYXRlclxuICovXG4ub2MtZGlhbG9nIHtcblx0YmFja2dyb3VuZDogdmFyKC0tY29sb3ItbWFpbi1iYWNrZ3JvdW5kKTtcblx0Ym9yZGVyLXJhZGl1czogdmFyKC0tYm9yZGVyLXJhZGl1cy1sYXJnZSk7XG5cdGJveC1zaGFkb3c6IDAgMCAzMHB4IHZhcigtLWNvbG9yLWJveC1zaGFkb3cpO1xuXHRjb2xvcjogdmFyKC0tY29sb3ItbWFpbi10ZXh0KTtcblx0cGFkZGluZzogMjRweDtcblx0ei1pbmRleDogMTAwMDAxO1xuXHRmb250LXNpemU6IDEwMCU7XG5cdGJveC1zaXppbmc6IGJvcmRlci1ib3g7XG5cdG1pbi13aWR0aDogMjAwcHg7XG5cdHRvcDogNTAlO1xuXHRpbnNldC1pbmxpbmUtc3RhcnQ6IDUwJTtcblx0dHJhbnNmb3JtOiB0cmFuc2xhdGUoLTUwJSwgLTUwJSk7XG5cdG1heC1oZWlnaHQ6IGNhbGMoMTAwJSAtIDIwcHgpO1xuXHRtYXgtd2lkdGg6IGNhbGMoMTAwJSAtIDIwcHgpO1xuXHRvdmVyZmxvdzogYXV0bztcbn1cblxuLm9jLWRpYWxvZy10aXRsZSB7XG5cdGJhY2tncm91bmQ6IHZhcigtLWNvbG9yLW1haW4tYmFja2dyb3VuZCk7XG59XG5cbi5vYy1kaWFsb2ctYnV0dG9ucm93IHtcblx0cG9zaXRpb246IHJlbGF0aXZlO1xuXHRkaXNwbGF5OiBmbGV4O1xuXHRiYWNrZ3JvdW5kOiB0cmFuc3BhcmVudDtcblx0aW5zZXQtaW5saW5lLWVuZDogMDtcblx0Ym90dG9tOiAwO1xuXHRwYWRkaW5nOiAwO1xuXHRwYWRkaW5nLXRvcDogMTBweDtcblx0Ym94LXNpemluZzogYm9yZGVyLWJveDtcblx0d2lkdGg6IDEwMCU7XG5cdGJhY2tncm91bmQtaW1hZ2U6IGxpbmVhci1ncmFkaWVudChyZ2JhKDI1NSwgMjU1LCAyNTUsIDAuMCksIHZhcigtLWNvbG9yLW1haW4tYmFja2dyb3VuZCkpO1xuXG5cdCYudHdvYnV0dG9ucyB7XG4gICAgICAgIGp1c3RpZnktY29udGVudDogc3BhY2UtYmV0d2VlbjtcbiAgICB9XG5cblx0Ji5vbmVidXR0b24sXG5cdCYudHdvYnV0dG9ucy5hc2lkZSB7XG5cdFx0anVzdGlmeS1jb250ZW50OiBmbGV4LWVuZDtcblx0fVxuXG5cdGJ1dHRvbiB7XG5cdCAgICB3aGl0ZS1zcGFjZTogbm93cmFwO1xuXHQgICAgb3ZlcmZsb3c6IGhpZGRlbjtcblx0XHR0ZXh0LW92ZXJmbG93OiBlbGxpcHNpcztcblx0XHRoZWlnaHQ6IDQ0cHg7XG5cdFx0bWluLXdpZHRoOiA0NHB4O1xuXHR9XG59XG5cbi5vYy1kaWFsb2ctY2xvc2Uge1xuXHRwb3NpdGlvbjogYWJzb2x1dGU7XG5cdHdpZHRoOiA0NHB4ICFpbXBvcnRhbnQ7XG5cdGhlaWdodDogNDRweCAhaW1wb3J0YW50O1xuXHR0b3A6IDRweDtcblx0aW5zZXQtaW5saW5lLWVuZDogNHB4O1xuXHRwYWRkaW5nOiAyNXB4O1xuXHRiYWNrZ3JvdW5kOiB2YXIoLS1pY29uLWNsb3NlLWRhcmspIG5vLXJlcGVhdCBjZW50ZXI7XG5cdG9wYWNpdHk6IC41O1xuXHRib3JkZXItcmFkaXVzOiB2YXIoLS1ib3JkZXItcmFkaXVzLXBpbGwpO1xuXG5cdCY6aG92ZXIsXG5cdCY6Zm9jdXMsXG5cdCY6YWN0aXZlIHtcblx0XHRvcGFjaXR5OiAxO1xuXHR9XG59XG5cbi5vYy1kaWFsb2ctZGltIHtcblx0YmFja2dyb3VuZC1jb2xvcjogIzAwMDtcblx0b3BhY2l0eTogLjI7XG5cdHotaW5kZXg6IDEwMDAwMTtcblx0cG9zaXRpb246IGZpeGVkO1xuXHR0b3A6IDA7XG5cdGluc2V0LWlubGluZS1zdGFydDogMDtcblx0d2lkdGg6IDEwMCU7XG5cdGhlaWdodDogMTAwJTtcbn1cblxuYm9keS50aGVtZS0tZGFyayAub2MtZGlhbG9nLWRpbSB7XG5cdG9wYWNpdHk6IC44O1xufVxuXG4ub2MtZGlhbG9nLWNvbnRlbnQge1xuXHR3aWR0aDogMTAwJTtcblx0bWF4LXdpZHRoOiA1NTBweDtcbn1cblxuLm9jLWRpYWxvZy5wYXNzd29yZC1jb25maXJtYXRpb24ge1xuXHQub2MtZGlhbG9nLWNvbnRlbnQge1xuXHRcdHdpZHRoOiBhdXRvO1xuXG5cdFx0aW5wdXRbdHlwZT1wYXNzd29yZF0ge1xuXHRcdFx0d2lkdGg6IDEwMCU7XG5cdFx0fVxuXHRcdGxhYmVsIHtcblx0XHRcdGRpc3BsYXk6IG5vbmU7XG5cdFx0fVxuXHR9XG59XG4iXSwic291cmNlUm9vdCI6IiJ9 */</style><style>/**
* SPDX-FileCopyrightText: 2019 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/**
* SPDX-FileCopyrightText: 2021 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/*
* Ensure proper alignment of the vue material icons
*/
.material-design-icon {
display: flex;
align-self: center;
justify-self: center;
align-items: center;
justify-content: center;
}

/** When having the small dialog style we override the modal styling so dialogs look more dialog like */
@media only screen and (max-width: 512px) {
.dialog__modal .modal-wrapper--small .modal-container {
width: fit-content;
height: unset;
max-height: 90%;
position: relative;
top: unset;
border-radius: var(--border-radius-element);
}
}/**
* SPDX-FileCopyrightText: 2019 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/**
* SPDX-FileCopyrightText: 2021 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/*
* Ensure proper alignment of the vue material icons
*/
.material-design-icon[data-v-ca0b8eba] {
display: flex;
align-self: center;
justify-self: center;
align-items: center;
justify-content: center;
}
.dialog[data-v-ca0b8eba] {
height: 100%;
width: 100%;
display: flex;
flex-direction: column;
justify-content: space-between;
overflow: hidden;
}
.dialog__modal[data-v-ca0b8eba] .modal-wrapper .modal-container {
display: flex !important;
padding-block: 4px 0;
padding-inline: 12px 0;
}
.dialog__modal[data-v-ca0b8eba] .modal-wrapper .modal-container__content {
display: flex;
flex-direction: column;
overflow: hidden;
}
.dialog__wrapper[data-v-ca0b8eba] {
display: flex;
flex-direction: row;
flex: 1;
min-height: 0;
overflow: hidden;
}
.dialog__wrapper--collapsed[data-v-ca0b8eba] {
flex-direction: column;
}
.dialog__navigation[data-v-ca0b8eba] {
display: flex;
flex-shrink: 0;
}
.dialog__wrapper:not(.dialog__wrapper--collapsed) .dialog__navigation[data-v-ca0b8eba] {
flex-direction: column;
overflow: hidden auto;
height: 100%;
min-width: 200px;
margin-inline-end: 20px;
}
.dialog__wrapper.dialog__wrapper--collapsed .dialog__navigation[data-v-ca0b8eba] {
flex-direction: row;
justify-content: space-between;
overflow: auto hidden;
width: 100%;
min-width: 100%;
}
.dialog__name[data-v-ca0b8eba] {
font-size: 21px;
text-align: center;
height: fit-content;
min-height: var(--default-clickable-area);
line-height: var(--default-clickable-area);
overflow-wrap: break-word;
margin-block: 0 12px;
}
.dialog__content[data-v-ca0b8eba] {
flex: 1;
min-height: 0;
overflow: auto;
padding-inline-end: 12px;
}
.dialog__text[data-v-ca0b8eba] {
padding-block-end: 6px;
}
.dialog__actions[data-v-ca0b8eba] {
display: flex;
gap: 6px;
align-content: center;
justify-content: end;
width: 100%;
max-width: 100%;
padding-inline: 0 12px;
margin-inline: 0;
margin-block: 0;
}
.dialog__actions[data-v-ca0b8eba]:not(:empty) {
margin-block: 6px 12px;
}
@media only screen and (max-width: 512px) {
.dialog__name[data-v-ca0b8eba] {
text-align: start;
margin-inline-end: var(--default-clickable-area);
}
}
/*# sourceMappingURL=data:application/json;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIndlYnBhY2s6Ly8uL25vZGVfbW9kdWxlcy9AbmV4dGNsb3VkL2RpYWxvZ3Mvbm9kZV9tb2R1bGVzL0BuZXh0Y2xvdWQvdnVlL2Rpc3QvYXNzZXRzL05jRGlhbG9nLUQzZkFYMUZzLmNzcyJdLCJuYW1lcyI6W10sIm1hcHBpbmdzIjoiQUFBQTs7O0VBR0U7QUFDRjs7O0VBR0U7QUFDRjs7Q0FFQztBQUNEO0VBQ0UsYUFBYTtFQUNiLGtCQUFrQjtFQUNsQixvQkFBb0I7RUFDcEIsbUJBQW1CO0VBQ25CLHVCQUF1QjtBQUN6Qjs7QUFFQSx1R0FBdUc7QUFDdkc7QUFDQTtJQUNJLGtCQUFrQjtJQUNsQixhQUFhO0lBQ2IsZUFBZTtJQUNmLGtCQUFrQjtJQUNsQixVQUFVO0lBQ1YsMkNBQTJDO0FBQy9DO0FBQ0EsQ0FBQzs7O0VBR0M7QUFDRjs7O0VBR0U7QUFDRjs7Q0FFQztBQUNEO0VBQ0UsYUFBYTtFQUNiLGtCQUFrQjtFQUNsQixvQkFBb0I7RUFDcEIsbUJBQW1CO0VBQ25CLHVCQUF1QjtBQUN6QjtBQUNBO0VBQ0UsWUFBWTtFQUNaLFdBQVc7RUFDWCxhQUFhO0VBQ2Isc0JBQXNCO0VBQ3RCLDhCQUE4QjtFQUM5QixnQkFBZ0I7QUFDbEI7QUFDQTtFQUNFLHdCQUF3QjtFQUN4QixvQkFBb0I7RUFDcEIsc0JBQXNCO0FBQ3hCO0FBQ0E7RUFDRSxhQUFhO0VBQ2Isc0JBQXNCO0VBQ3RCLGdCQUFnQjtBQUNsQjtBQUNBO0VBQ0UsYUFBYTtFQUNiLG1CQUFtQjtFQUNuQixPQUFPO0VBQ1AsYUFBYTtFQUNiLGdCQUFnQjtBQUNsQjtBQUNBO0VBQ0Usc0JBQXNCO0FBQ3hCO0FBQ0E7RUFDRSxhQUFhO0VBQ2IsY0FBYztBQUNoQjtBQUNBO0VBQ0Usc0JBQXNCO0VBQ3RCLHFCQUFxQjtFQUNyQixZQUFZO0VBQ1osZ0JBQWdCO0VBQ2hCLHVCQUF1QjtBQUN6QjtBQUNBO0VBQ0UsbUJBQW1CO0VBQ25CLDhCQUE4QjtFQUM5QixxQkFBcUI7RUFDckIsV0FBVztFQUNYLGVBQWU7QUFDakI7QUFDQTtFQUNFLGVBQWU7RUFDZixrQkFBa0I7RUFDbEIsbUJBQW1CO0VBQ25CLHlDQUF5QztFQUN6QywwQ0FBMEM7RUFDMUMseUJBQXlCO0VBQ3pCLG9CQUFvQjtBQUN0QjtBQUNBO0VBQ0UsT0FBTztFQUNQLGFBQWE7RUFDYixjQUFjO0VBQ2Qsd0JBQXdCO0FBQzFCO0FBQ0E7RUFDRSxzQkFBc0I7QUFDeEI7QUFDQTtFQUNFLGFBQWE7RUFDYixRQUFRO0VBQ1IscUJBQXFCO0VBQ3JCLG9CQUFvQjtFQUNwQixXQUFXO0VBQ1gsZUFBZTtFQUNmLHNCQUFzQjtFQUN0QixnQkFBZ0I7RUFDaEIsZUFBZTtBQUNqQjtBQUNBO0VBQ0Usc0JBQXNCO0FBQ3hCO0FBQ0E7QUFDQTtJQUNJLGlCQUFpQjtJQUNqQixnREFBZ0Q7QUFDcEQ7QUFDQSIsInNvdXJjZXNDb250ZW50IjpbIi8qKlxuICogU1BEWC1GaWxlQ29weXJpZ2h0VGV4dDogMjAxOSBOZXh0Y2xvdWQgR21iSCBhbmQgTmV4dGNsb3VkIGNvbnRyaWJ1dG9yc1xuICogU1BEWC1MaWNlbnNlLUlkZW50aWZpZXI6IEFHUEwtMy4wLW9yLWxhdGVyXG4gKi9cbi8qKlxuICogU1BEWC1GaWxlQ29weXJpZ2h0VGV4dDogMjAyMSBOZXh0Y2xvdWQgR21iSCBhbmQgTmV4dGNsb3VkIGNvbnRyaWJ1dG9yc1xuICogU1BEWC1MaWNlbnNlLUlkZW50aWZpZXI6IEFHUEwtMy4wLW9yLWxhdGVyXG4gKi9cbi8qXG4qIEVuc3VyZSBwcm9wZXIgYWxpZ25tZW50IG9mIHRoZSB2dWUgbWF0ZXJpYWwgaWNvbnNcbiovXG4ubWF0ZXJpYWwtZGVzaWduLWljb24ge1xuICBkaXNwbGF5OiBmbGV4O1xuICBhbGlnbi1zZWxmOiBjZW50ZXI7XG4gIGp1c3RpZnktc2VsZjogY2VudGVyO1xuICBhbGlnbi1pdGVtczogY2VudGVyO1xuICBqdXN0aWZ5LWNvbnRlbnQ6IGNlbnRlcjtcbn1cblxuLyoqIFdoZW4gaGF2aW5nIHRoZSBzbWFsbCBkaWFsb2cgc3R5bGUgd2Ugb3ZlcnJpZGUgdGhlIG1vZGFsIHN0eWxpbmcgc28gZGlhbG9ncyBsb29rIG1vcmUgZGlhbG9nIGxpa2UgKi9cbkBtZWRpYSBvbmx5IHNjcmVlbiBhbmQgKG1heC13aWR0aDogNTEycHgpIHtcbi5kaWFsb2dfX21vZGFsIC5tb2RhbC13cmFwcGVyLS1zbWFsbCAubW9kYWwtY29udGFpbmVyIHtcbiAgICB3aWR0aDogZml0LWNvbnRlbnQ7XG4gICAgaGVpZ2h0OiB1bnNldDtcbiAgICBtYXgtaGVpZ2h0OiA5MCU7XG4gICAgcG9zaXRpb246IHJlbGF0aXZlO1xuICAgIHRvcDogdW5zZXQ7XG4gICAgYm9yZGVyLXJhZGl1czogdmFyKC0tYm9yZGVyLXJhZGl1cy1lbGVtZW50KTtcbn1cbn0vKipcbiAqIFNQRFgtRmlsZUNvcHlyaWdodFRleHQ6IDIwMTkgTmV4dGNsb3VkIEdtYkggYW5kIE5leHRjbG91ZCBjb250cmlidXRvcnNcbiAqIFNQRFgtTGljZW5zZS1JZGVudGlmaWVyOiBBR1BMLTMuMC1vci1sYXRlclxuICovXG4vKipcbiAqIFNQRFgtRmlsZUNvcHlyaWdodFRleHQ6IDIwMjEgTmV4dGNsb3VkIEdtYkggYW5kIE5leHRjbG91ZCBjb250cmlidXRvcnNcbiAqIFNQRFgtTGljZW5zZS1JZGVudGlmaWVyOiBBR1BMLTMuMC1vci1sYXRlclxuICovXG4vKlxuKiBFbnN1cmUgcHJvcGVyIGFsaWdubWVudCBvZiB0aGUgdnVlIG1hdGVyaWFsIGljb25zXG4qL1xuLm1hdGVyaWFsLWRlc2lnbi1pY29uW2RhdGEtdi1jYTBiOGViYV0ge1xuICBkaXNwbGF5OiBmbGV4O1xuICBhbGlnbi1zZWxmOiBjZW50ZXI7XG4gIGp1c3RpZnktc2VsZjogY2VudGVyO1xuICBhbGlnbi1pdGVtczogY2VudGVyO1xuICBqdXN0aWZ5LWNvbnRlbnQ6IGNlbnRlcjtcbn1cbi5kaWFsb2dbZGF0YS12LWNhMGI4ZWJhXSB7XG4gIGhlaWdodDogMTAwJTtcbiAgd2lkdGg6IDEwMCU7XG4gIGRpc3BsYXk6IGZsZXg7XG4gIGZsZXgtZGlyZWN0aW9uOiBjb2x1bW47XG4gIGp1c3RpZnktY29udGVudDogc3BhY2UtYmV0d2VlbjtcbiAgb3ZlcmZsb3c6IGhpZGRlbjtcbn1cbi5kaWFsb2dfX21vZGFsW2RhdGEtdi1jYTBiOGViYV0gLm1vZGFsLXdyYXBwZXIgLm1vZGFsLWNvbnRhaW5lciB7XG4gIGRpc3BsYXk6IGZsZXggIWltcG9ydGFudDtcbiAgcGFkZGluZy1ibG9jazogNHB4IDA7XG4gIHBhZGRpbmctaW5saW5lOiAxMnB4IDA7XG59XG4uZGlhbG9nX19tb2RhbFtkYXRhLXYtY2EwYjhlYmFdIC5tb2RhbC13cmFwcGVyIC5tb2RhbC1jb250YWluZXJfX2NvbnRlbnQge1xuICBkaXNwbGF5OiBmbGV4O1xuICBmbGV4LWRpcmVjdGlvbjogY29sdW1uO1xuICBvdmVyZmxvdzogaGlkZGVuO1xufVxuLmRpYWxvZ19fd3JhcHBlcltkYXRhLXYtY2EwYjhlYmFdIHtcbiAgZGlzcGxheTogZmxleDtcbiAgZmxleC1kaXJlY3Rpb246IHJvdztcbiAgZmxleDogMTtcbiAgbWluLWhlaWdodDogMDtcbiAgb3ZlcmZsb3c6IGhpZGRlbjtcbn1cbi5kaWFsb2dfX3dyYXBwZXItLWNvbGxhcHNlZFtkYXRhLXYtY2EwYjhlYmFdIHtcbiAgZmxleC1kaXJlY3Rpb246IGNvbHVtbjtcbn1cbi5kaWFsb2dfX25hdmlnYXRpb25bZGF0YS12LWNhMGI4ZWJhXSB7XG4gIGRpc3BsYXk6IGZsZXg7XG4gIGZsZXgtc2hyaW5rOiAwO1xufVxuLmRpYWxvZ19fd3JhcHBlcjpub3QoLmRpYWxvZ19fd3JhcHBlci0tY29sbGFwc2VkKSAuZGlhbG9nX19uYXZpZ2F0aW9uW2RhdGEtdi1jYTBiOGViYV0ge1xuICBmbGV4LWRpcmVjdGlvbjogY29sdW1uO1xuICBvdmVyZmxvdzogaGlkZGVuIGF1dG87XG4gIGhlaWdodDogMTAwJTtcbiAgbWluLXdpZHRoOiAyMDBweDtcbiAgbWFyZ2luLWlubGluZS1lbmQ6IDIwcHg7XG59XG4uZGlhbG9nX193cmFwcGVyLmRpYWxvZ19fd3JhcHBlci0tY29sbGFwc2VkIC5kaWFsb2dfX25hdmlnYXRpb25bZGF0YS12LWNhMGI4ZWJhXSB7XG4gIGZsZXgtZGlyZWN0aW9uOiByb3c7XG4gIGp1c3RpZnktY29udGVudDogc3BhY2UtYmV0d2VlbjtcbiAgb3ZlcmZsb3c6IGF1dG8gaGlkZGVuO1xuICB3aWR0aDogMTAwJTtcbiAgbWluLXdpZHRoOiAxMDAlO1xufVxuLmRpYWxvZ19fbmFtZVtkYXRhLXYtY2EwYjhlYmFdIHtcbiAgZm9udC1zaXplOiAyMXB4O1xuICB0ZXh0LWFsaWduOiBjZW50ZXI7XG4gIGhlaWdodDogZml0LWNvbnRlbnQ7XG4gIG1pbi1oZWlnaHQ6IHZhcigtLWRlZmF1bHQtY2xpY2thYmxlLWFyZWEpO1xuICBsaW5lLWhlaWdodDogdmFyKC0tZGVmYXVsdC1jbGlja2FibGUtYXJlYSk7XG4gIG92ZXJmbG93LXdyYXA6IGJyZWFrLXdvcmQ7XG4gIG1hcmdpbi1ibG9jazogMCAxMnB4O1xufVxuLmRpYWxvZ19fY29udGVudFtkYXRhLXYtY2EwYjhlYmFdIHtcbiAgZmxleDogMTtcbiAgbWluLWhlaWdodDogMDtcbiAgb3ZlcmZsb3c6IGF1dG87XG4gIHBhZGRpbmctaW5saW5lLWVuZDogMTJweDtcbn1cbi5kaWFsb2dfX3RleHRbZGF0YS12LWNhMGI4ZWJhXSB7XG4gIHBhZGRpbmctYmxvY2stZW5kOiA2cHg7XG59XG4uZGlhbG9nX19hY3Rpb25zW2RhdGEtdi1jYTBiOGViYV0ge1xuICBkaXNwbGF5OiBmbGV4O1xuICBnYXA6IDZweDtcbiAgYWxpZ24tY29udGVudDogY2VudGVyO1xuICBqdXN0aWZ5LWNvbnRlbnQ6IGVuZDtcbiAgd2lkdGg6IDEwMCU7XG4gIG1heC13aWR0aDogMTAwJTtcbiAgcGFkZGluZy1pbmxpbmU6IDAgMTJweDtcbiAgbWFyZ2luLWlubGluZTogMDtcbiAgbWFyZ2luLWJsb2NrOiAwO1xufVxuLmRpYWxvZ19fYWN0aW9uc1tkYXRhLXYtY2EwYjhlYmFdOm5vdCg6ZW1wdHkpIHtcbiAgbWFyZ2luLWJsb2NrOiA2cHggMTJweDtcbn1cbkBtZWRpYSBvbmx5IHNjcmVlbiBhbmQgKG1heC13aWR0aDogNTEycHgpIHtcbi5kaWFsb2dfX25hbWVbZGF0YS12LWNhMGI4ZWJhXSB7XG4gICAgdGV4dC1hbGlnbjogc3RhcnQ7XG4gICAgbWFyZ2luLWlubGluZS1lbmQ6IHZhcigtLWRlZmF1bHQtY2xpY2thYmxlLWFyZWEpO1xufVxufSJdLCJzb3VyY2VSb290IjoiIn0= */</style><style>/**
* SPDX-FileCopyrightText: 2019 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/**
* SPDX-FileCopyrightText: 2021 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/*
* Ensure proper alignment of the vue material icons
*/
.material-design-icon[data-v-e3b1a10b] {
display: flex;
align-self: center;
justify-self: center;
align-items: center;
justify-content: center;
}
.button-vue[data-v-e3b1a10b] {
--button-size: var(--default-clickable-area);
--button-inner-size: calc(var(--button-size) - 4px);
--button-radius: var(--border-radius-element);
--button-padding-default: calc(var(--default-grid-baseline) + var(--button-radius));
--button-padding: var(--default-grid-baseline) var(--button-padding-default);
color: var(--color-primary-element-light-text);
background-color: var(--color-primary-element-light);
border: 1px solid var(--color-primary-element-light-hover);
border-bottom-width: 2px;
border-radius: var(--button-radius);
box-sizing: border-box;
position: relative;
width: fit-content;
overflow: hidden;
padding-block: 1px 0;
padding-inline: var(--button-padding);
min-height: var(--button-size);
min-width: var(--button-size);
display: flex;
align-items: center;
justify-content: center;
transition-property: color, border-color, background-color;
transition-duration: 0.1s;
transition-timing-function: linear;
cursor: pointer;
font-size: var(--default-font-size);
font-weight: bold;
}
.button-vue--size-small[data-v-e3b1a10b] {
--button-size: var(--clickable-area-small);
--button-radius: var(--border-radius-small);
}
.button-vue--size-large[data-v-e3b1a10b] {
--button-size: var(--clickable-area-large);
}
.button-vue[data-v-e3b1a10b] * {
cursor: pointer;
}
.button-vue[data-v-e3b1a10b]:focus {
outline: none;
}
.button-vue[data-v-e3b1a10b]:disabled {
filter: saturate(0.7);
opacity: 0.5;
cursor: default;
}
.button-vue[data-v-e3b1a10b]:disabled * {
cursor: default;
}
.button-vue[data-v-e3b1a10b]:hover:not(:disabled) {
background-color: var(--color-primary-element-light-hover);
}
.button-vue[data-v-e3b1a10b]:active {
background-color: var(--color-primary-element-light);
}
.button-vue__wrapper[data-v-e3b1a10b] {
display: inline-flex;
align-items: center;
justify-content: center;
width: 100%;
}
.button-vue--end .button-vue__wrapper[data-v-e3b1a10b] {
justify-content: end;
}
.button-vue--start .button-vue__wrapper[data-v-e3b1a10b] {
justify-content: start;
}
.button-vue--reverse .button-vue__wrapper[data-v-e3b1a10b] {
flex-direction: row-reverse;
}
.button-vue--reverse[data-v-e3b1a10b] {
--button-padding: var(--button-padding-default) var(--default-grid-baseline);
}
.button-vue__icon[data-v-e3b1a10b] {
--default-clickable-area: var(--button-inner-size);
height: var(--button-inner-size);
width: var(--button-inner-size);
min-height: var(--button-inner-size);
min-width: var(--button-inner-size);
display: flex;
justify-content: center;
align-items: center;
}
.button-vue__icon[data-v-e3b1a10b]:empty {
display: none;
}
.button-vue--size-small .button-vue__icon[data-v-e3b1a10b] > * {
max-height: 16px;
max-width: 16px;
}
.button-vue--size-small .button-vue__icon[data-v-e3b1a10b] svg {
height: 16px;
width: 16px;
}
.button-vue__text[data-v-e3b1a10b] {
font-weight: bold;
margin-bottom: 1px;
padding: 2px 0;
white-space: nowrap;
text-overflow: ellipsis;
overflow: hidden;
}
.button-vue__text[data-v-e3b1a10b]:empty {
display: none;
}
.button-vue[data-v-e3b1a10b]:has(.button-vue__text:empty) {
--button-padding: var(--button-radius);
line-height: 1;
width: var(--button-size) !important;
}
.button-vue[data-v-e3b1a10b]:has(.button-vue__icon:empty) {
--button-padding: var(--button-padding-default);
}
.button-vue:has(.button-vue__icon:empty) .button-vue__text[data-v-e3b1a10b] {
padding-inline: var(--default-grid-baseline);
}
.button-vue--wide[data-v-e3b1a10b] {
width: 100%;
}
.button-vue[data-v-e3b1a10b]:focus-visible {
outline: 2px solid var(--color-main-text) !important;
box-shadow: 0 0 0 4px var(--color-main-background) !important;
}
.button-vue:focus-visible.button-vue--vue-tertiary-on-primary[data-v-e3b1a10b] {
outline: 2px solid var(--color-primary-element-text);
border-radius: var(--border-radius-element);
background-color: transparent;
}
.button-vue--primary[data-v-e3b1a10b] {
background-color: var(--color-primary-element);
border-color: var(--color-primary-element-hover);
color: var(--color-primary-element-text);
}
.button-vue--primary[data-v-e3b1a10b]:hover:not(:disabled) {
background-color: var(--color-primary-element-hover);
}
.button-vue--primary[data-v-e3b1a10b]:active {
background-color: var(--color-primary-element);
}
.button-vue--secondary[data-v-e3b1a10b] {
background-color: var(--color-primary-element-light);
border-color: var(--color-primary-element-light-hover);
color: var(--color-primary-element-light-text);
}
.button-vue--secondary[data-v-e3b1a10b]:hover:not(:disabled) {
color: var(--color-primary-element-light-text);
background-color: var(--color-primary-element-light-hover);
}
.button-vue--tertiary[data-v-e3b1a10b] {
background-color: transparent;
border-color: transparent;
color: var(--color-main-text);
}
.button-vue--tertiary[data-v-e3b1a10b]:hover:not(:disabled) {
background-color: var(--color-background-hover);
}
.button-vue--tertiary-no-background[data-v-e3b1a10b]:hover:not(:disabled) {
background-color: transparent;
}
.button-vue--tertiary-on-primary[data-v-e3b1a10b] {
color: var(--color-primary-element-text);
}
.button-vue--tertiary-on-primary[data-v-e3b1a10b]:hover:not(:disabled) {
background-color: transparent;
}
.button-vue--success[data-v-e3b1a10b] {
border-color: var(--color-success-hover);
background-color: var(--color-success);
color: var(--color-success-text);
}
.button-vue--success[data-v-e3b1a10b]:hover:not(:disabled) {
background-color: var(--color-success-hover);
}
.button-vue--success[data-v-e3b1a10b]:active {
background-color: var(--color-success);
}
.button-vue--warning[data-v-e3b1a10b] {
border-color: var(--color-warning-hover);
background-color: var(--color-warning);
color: var(--color-warning-text);
}
.button-vue--warning[data-v-e3b1a10b]:hover:not(:disabled) {
background-color: var(--color-warning-hover);
}
.button-vue--warning[data-v-e3b1a10b]:active {
background-color: var(--color-warning);
}
.button-vue--error[data-v-e3b1a10b] {
border-color: var(--color-error-hover);
background-color: var(--color-error);
color: var(--color-error-text);
}
.button-vue--error[data-v-e3b1a10b]:hover:not(:disabled) {
background-color: var(--color-error-hover);
}
.button-vue--error[data-v-e3b1a10b]:active {
background-color: var(--color-error);
}
.button-vue--legacy[data-v-e3b1a10b] {
--button-inner-size: var(--button-size);
border: none;
padding-block: 0;
}
.button-vue--legacy.button-vue--error[data-v-e3b1a10b], .button-vue--legacy.button-vue--success[data-v-e3b1a10b], .button-vue--legacy.button-vue--warning[data-v-e3b1a10b] {
color: white;
}
/*# sourceMappingURL=data:application/json;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIndlYnBhY2s6Ly8uL25vZGVfbW9kdWxlcy9AbmV4dGNsb3VkL2RpYWxvZ3Mvbm9kZV9tb2R1bGVzL0BuZXh0Y2xvdWQvdnVlL2Rpc3QvYXNzZXRzL05jQnV0dG9uLS1GajRnZ2hGLmNzcyJdLCJuYW1lcyI6W10sIm1hcHBpbmdzIjoiQUFBQTs7O0VBR0U7QUFDRjs7O0VBR0U7QUFDRjs7Q0FFQztBQUNEO0VBQ0UsYUFBYTtFQUNiLGtCQUFrQjtFQUNsQixvQkFBb0I7RUFDcEIsbUJBQW1CO0VBQ25CLHVCQUF1QjtBQUN6QjtBQUNBO0VBQ0UsNENBQTRDO0VBQzVDLG1EQUFtRDtFQUNuRCw2Q0FBNkM7RUFDN0MsbUZBQW1GO0VBQ25GLDRFQUE0RTtFQUM1RSw4Q0FBOEM7RUFDOUMsb0RBQW9EO0VBQ3BELDBEQUEwRDtFQUMxRCx3QkFBd0I7RUFDeEIsbUNBQW1DO0VBQ25DLHNCQUFzQjtFQUN0QixrQkFBa0I7RUFDbEIsa0JBQWtCO0VBQ2xCLGdCQUFnQjtFQUNoQixvQkFBb0I7RUFDcEIscUNBQXFDO0VBQ3JDLDhCQUE4QjtFQUM5Qiw2QkFBNkI7RUFDN0IsYUFBYTtFQUNiLG1CQUFtQjtFQUNuQix1QkFBdUI7RUFDdkIsMERBQTBEO0VBQzFELHlCQUF5QjtFQUN6QixrQ0FBa0M7RUFDbEMsZUFBZTtFQUNmLG1DQUFtQztFQUNuQyxpQkFBaUI7QUFDbkI7QUFDQTtFQUNFLDBDQUEwQztFQUMxQywyQ0FBMkM7QUFDN0M7QUFDQTtFQUNFLDBDQUEwQztBQUM1QztBQUNBO0VBQ0UsZUFBZTtBQUNqQjtBQUNBO0VBQ0UsYUFBYTtBQUNmO0FBQ0E7RUFDRSxxQkFBcUI7RUFDckIsWUFBWTtFQUNaLGVBQWU7QUFDakI7QUFDQTtFQUNFLGVBQWU7QUFDakI7QUFDQTtFQUNFLDBEQUEwRDtBQUM1RDtBQUNBO0VBQ0Usb0RBQW9EO0FBQ3REO0FBQ0E7RUFDRSxvQkFBb0I7RUFDcEIsbUJBQW1CO0VBQ25CLHVCQUF1QjtFQUN2QixXQUFXO0FBQ2I7QUFDQTtFQUNFLG9CQUFvQjtBQUN0QjtBQUNBO0VBQ0Usc0JBQXNCO0FBQ3hCO0FBQ0E7RUFDRSwyQkFBMkI7QUFDN0I7QUFDQTtFQUNFLDRFQUE0RTtBQUM5RTtBQUNBO0VBQ0Usa0RBQWtEO0VBQ2xELGdDQUFnQztFQUNoQywrQkFBK0I7RUFDL0Isb0NBQW9DO0VBQ3BDLG1DQUFtQztFQUNuQyxhQUFhO0VBQ2IsdUJBQXVCO0VBQ3ZCLG1CQUFtQjtBQUNyQjtBQUNBO0VBQ0UsYUFBYTtBQUNmO0FBQ0E7RUFDRSxnQkFBZ0I7RUFDaEIsZUFBZTtBQUNqQjtBQUNBO0VBQ0UsWUFBWTtFQUNaLFdBQVc7QUFDYjtBQUNBO0VBQ0UsaUJBQWlCO0VBQ2pCLGtCQUFrQjtFQUNsQixjQUFjO0VBQ2QsbUJBQW1CO0VBQ25CLHVCQUF1QjtFQUN2QixnQkFBZ0I7QUFDbEI7QUFDQTtFQUNFLGFBQWE7QUFDZjtBQUNBO0VBQ0Usc0NBQXNDO0VBQ3RDLGNBQWM7RUFDZCxvQ0FBb0M7QUFDdEM7QUFDQTtFQUNFLCtDQUErQztBQUNqRDtBQUNBO0VBQ0UsNENBQTRDO0FBQzlDO0FBQ0E7RUFDRSxXQUFXO0FBQ2I7QUFDQTtFQUNFLG9EQUFvRDtFQUNwRCw2REFBNkQ7QUFDL0Q7QUFDQTtFQUNFLG9EQUFvRDtFQUNwRCwyQ0FBMkM7RUFDM0MsNkJBQTZCO0FBQy9CO0FBQ0E7RUFDRSw4Q0FBOEM7RUFDOUMsZ0RBQWdEO0VBQ2hELHdDQUF3QztBQUMxQztBQUNBO0VBQ0Usb0RBQW9EO0FBQ3REO0FBQ0E7RUFDRSw4Q0FBOEM7QUFDaEQ7QUFDQTtFQUNFLG9EQUFvRDtFQUNwRCxzREFBc0Q7RUFDdEQsOENBQThDO0FBQ2hEO0FBQ0E7RUFDRSw4Q0FBOEM7RUFDOUMsMERBQTBEO0FBQzVEO0FBQ0E7RUFDRSw2QkFBNkI7RUFDN0IseUJBQXlCO0VBQ3pCLDZCQUE2QjtBQUMvQjtBQUNBO0VBQ0UsK0NBQStDO0FBQ2pEO0FBQ0E7RUFDRSw2QkFBNkI7QUFDL0I7QUFDQTtFQUNFLHdDQUF3QztBQUMxQztBQUNBO0VBQ0UsNkJBQTZCO0FBQy9CO0FBQ0E7RUFDRSx3Q0FBd0M7RUFDeEMsc0NBQXNDO0VBQ3RDLGdDQUFnQztBQUNsQztBQUNBO0VBQ0UsNENBQTRDO0FBQzlDO0FBQ0E7RUFDRSxzQ0FBc0M7QUFDeEM7QUFDQTtFQUNFLHdDQUF3QztFQUN4QyxzQ0FBc0M7RUFDdEMsZ0NBQWdDO0FBQ2xDO0FBQ0E7RUFDRSw0Q0FBNEM7QUFDOUM7QUFDQTtFQUNFLHNDQUFzQztBQUN4QztBQUNBO0VBQ0Usc0NBQXNDO0VBQ3RDLG9DQUFvQztFQUNwQyw4QkFBOEI7QUFDaEM7QUFDQTtFQUNFLDBDQUEwQztBQUM1QztBQUNBO0VBQ0Usb0NBQW9DO0FBQ3RDO0FBQ0E7RUFDRSx1Q0FBdUM7RUFDdkMsWUFBWTtFQUNaLGdCQUFnQjtBQUNsQjtBQUNBO0VBQ0UsWUFBWTtBQUNkIiwic291cmNlc0NvbnRlbnQiOlsiLyoqXG4gKiBTUERYLUZpbGVDb3B5cmlnaHRUZXh0OiAyMDE5IE5leHRjbG91ZCBHbWJIIGFuZCBOZXh0Y2xvdWQgY29udHJpYnV0b3JzXG4gKiBTUERYLUxpY2Vuc2UtSWRlbnRpZmllcjogQUdQTC0zLjAtb3ItbGF0ZXJcbiAqL1xuLyoqXG4gKiBTUERYLUZpbGVDb3B5cmlnaHRUZXh0OiAyMDIxIE5leHRjbG91ZCBHbWJIIGFuZCBOZXh0Y2xvdWQgY29udHJpYnV0b3JzXG4gKiBTUERYLUxpY2Vuc2UtSWRlbnRpZmllcjogQUdQTC0zLjAtb3ItbGF0ZXJcbiAqL1xuLypcbiogRW5zdXJlIHByb3BlciBhbGlnbm1lbnQgb2YgdGhlIHZ1ZSBtYXRlcmlhbCBpY29uc1xuKi9cbi5tYXRlcmlhbC1kZXNpZ24taWNvbltkYXRhLXYtZTNiMWExMGJdIHtcbiAgZGlzcGxheTogZmxleDtcbiAgYWxpZ24tc2VsZjogY2VudGVyO1xuICBqdXN0aWZ5LXNlbGY6IGNlbnRlcjtcbiAgYWxpZ24taXRlbXM6IGNlbnRlcjtcbiAganVzdGlmeS1jb250ZW50OiBjZW50ZXI7XG59XG4uYnV0dG9uLXZ1ZVtkYXRhLXYtZTNiMWExMGJdIHtcbiAgLS1idXR0b24tc2l6ZTogdmFyKC0tZGVmYXVsdC1jbGlja2FibGUtYXJlYSk7XG4gIC0tYnV0dG9uLWlubmVyLXNpemU6IGNhbGModmFyKC0tYnV0dG9uLXNpemUpIC0gNHB4KTtcbiAgLS1idXR0b24tcmFkaXVzOiB2YXIoLS1ib3JkZXItcmFkaXVzLWVsZW1lbnQpO1xuICAtLWJ1dHRvbi1wYWRkaW5nLWRlZmF1bHQ6IGNhbGModmFyKC0tZGVmYXVsdC1ncmlkLWJhc2VsaW5lKSArIHZhcigtLWJ1dHRvbi1yYWRpdXMpKTtcbiAgLS1idXR0b24tcGFkZGluZzogdmFyKC0tZGVmYXVsdC1ncmlkLWJhc2VsaW5lKSB2YXIoLS1idXR0b24tcGFkZGluZy1kZWZhdWx0KTtcbiAgY29sb3I6IHZhcigtLWNvbG9yLXByaW1hcnktZWxlbWVudC1saWdodC10ZXh0KTtcbiAgYmFja2dyb3VuZC1jb2xvcjogdmFyKC0tY29sb3ItcHJpbWFyeS1lbGVtZW50LWxpZ2h0KTtcbiAgYm9yZGVyOiAxcHggc29saWQgdmFyKC0tY29sb3ItcHJpbWFyeS1lbGVtZW50LWxpZ2h0LWhvdmVyKTtcbiAgYm9yZGVyLWJvdHRvbS13aWR0aDogMnB4O1xuICBib3JkZXItcmFkaXVzOiB2YXIoLS1idXR0b24tcmFkaXVzKTtcbiAgYm94LXNpemluZzogYm9yZGVyLWJveDtcbiAgcG9zaXRpb246IHJlbGF0aXZlO1xuICB3aWR0aDogZml0LWNvbnRlbnQ7XG4gIG92ZXJmbG93OiBoaWRkZW47XG4gIHBhZGRpbmctYmxvY2s6IDFweCAwO1xuICBwYWRkaW5nLWlubGluZTogdmFyKC0tYnV0dG9uLXBhZGRpbmcpO1xuICBtaW4taGVpZ2h0OiB2YXIoLS1idXR0b24tc2l6ZSk7XG4gIG1pbi13aWR0aDogdmFyKC0tYnV0dG9uLXNpemUpO1xuICBkaXNwbGF5OiBmbGV4O1xuICBhbGlnbi1pdGVtczogY2VudGVyO1xuICBqdXN0aWZ5LWNvbnRlbnQ6IGNlbnRlcjtcbiAgdHJhbnNpdGlvbi1wcm9wZXJ0eTogY29sb3IsIGJvcmRlci1jb2xvciwgYmFja2dyb3VuZC1jb2xvcjtcbiAgdHJhbnNpdGlvbi1kdXJhdGlvbjogMC4xcztcbiAgdHJhbnNpdGlvbi10aW1pbmctZnVuY3Rpb246IGxpbmVhcjtcbiAgY3Vyc29yOiBwb2ludGVyO1xuICBmb250LXNpemU6IHZhcigtLWRlZmF1bHQtZm9udC1zaXplKTtcbiAgZm9udC13ZWlnaHQ6IGJvbGQ7XG59XG4uYnV0dG9uLXZ1ZS0tc2l6ZS1zbWFsbFtkYXRhLXYtZTNiMWExMGJdIHtcbiAgLS1idXR0b24tc2l6ZTogdmFyKC0tY2xpY2thYmxlLWFyZWEtc21hbGwpO1xuICAtLWJ1dHRvbi1yYWRpdXM6IHZhcigtLWJvcmRlci1yYWRpdXMtc21hbGwpO1xufVxuLmJ1dHRvbi12dWUtLXNpemUtbGFyZ2VbZGF0YS12LWUzYjFhMTBiXSB7XG4gIC0tYnV0dG9uLXNpemU6IHZhcigtLWNsaWNrYWJsZS1hcmVhLWxhcmdlKTtcbn1cbi5idXR0b24tdnVlW2RhdGEtdi1lM2IxYTEwYl0gKiB7XG4gIGN1cnNvcjogcG9pbnRlcjtcbn1cbi5idXR0b24tdnVlW2RhdGEtdi1lM2IxYTEwYl06Zm9jdXMge1xuICBvdXRsaW5lOiBub25lO1xufVxuLmJ1dHRvbi12dWVbZGF0YS12LWUzYjFhMTBiXTpkaXNhYmxlZCB7XG4gIGZpbHRlcjogc2F0dXJhdGUoMC43KTtcbiAgb3BhY2l0eTogMC41O1xuICBjdXJzb3I6IGRlZmF1bHQ7XG59XG4uYnV0dG9uLXZ1ZVtkYXRhLXYtZTNiMWExMGJdOmRpc2FibGVkICoge1xuICBjdXJzb3I6IGRlZmF1bHQ7XG59XG4uYnV0dG9uLXZ1ZVtkYXRhLXYtZTNiMWExMGJdOmhvdmVyOm5vdCg6ZGlzYWJsZWQpIHtcbiAgYmFja2dyb3VuZC1jb2xvcjogdmFyKC0tY29sb3ItcHJpbWFyeS1lbGVtZW50LWxpZ2h0LWhvdmVyKTtcbn1cbi5idXR0b24tdnVlW2RhdGEtdi1lM2IxYTEwYl06YWN0aXZlIHtcbiAgYmFja2dyb3VuZC1jb2xvcjogdmFyKC0tY29sb3ItcHJpbWFyeS1lbGVtZW50LWxpZ2h0KTtcbn1cbi5idXR0b24tdnVlX193cmFwcGVyW2RhdGEtdi1lM2IxYTEwYl0ge1xuICBkaXNwbGF5OiBpbmxpbmUtZmxleDtcbiAgYWxpZ24taXRlbXM6IGNlbnRlcjtcbiAganVzdGlmeS1jb250ZW50OiBjZW50ZXI7XG4gIHdpZHRoOiAxMDAlO1xufVxuLmJ1dHRvbi12dWUtLWVuZCAuYnV0dG9uLXZ1ZV9fd3JhcHBlcltkYXRhLXYtZTNiMWExMGJdIHtcbiAganVzdGlmeS1jb250ZW50OiBlbmQ7XG59XG4uYnV0dG9uLXZ1ZS0tc3RhcnQgLmJ1dHRvbi12dWVfX3dyYXBwZXJbZGF0YS12LWUzYjFhMTBiXSB7XG4gIGp1c3RpZnktY29udGVudDogc3RhcnQ7XG59XG4uYnV0dG9uLXZ1ZS0tcmV2ZXJzZSAuYnV0dG9uLXZ1ZV9fd3JhcHBlcltkYXRhLXYtZTNiMWExMGJdIHtcbiAgZmxleC1kaXJlY3Rpb246IHJvdy1yZXZlcnNlO1xufVxuLmJ1dHRvbi12dWUtLXJldmVyc2VbZGF0YS12LWUzYjFhMTBiXSB7XG4gIC0tYnV0dG9uLXBhZGRpbmc6IHZhcigtLWJ1dHRvbi1wYWRkaW5nLWRlZmF1bHQpIHZhcigtLWRlZmF1bHQtZ3JpZC1iYXNlbGluZSk7XG59XG4uYnV0dG9uLXZ1ZV9faWNvbltkYXRhLXYtZTNiMWExMGJdIHtcbiAgLS1kZWZhdWx0LWNsaWNrYWJsZS1hcmVhOiB2YXIoLS1idXR0b24taW5uZXItc2l6ZSk7XG4gIGhlaWdodDogdmFyKC0tYnV0dG9uLWlubmVyLXNpemUpO1xuICB3aWR0aDogdmFyKC0tYnV0dG9uLWlubmVyLXNpemUpO1xuICBtaW4taGVpZ2h0OiB2YXIoLS1idXR0b24taW5uZXItc2l6ZSk7XG4gIG1pbi13aWR0aDogdmFyKC0tYnV0dG9uLWlubmVyLXNpemUpO1xuICBkaXNwbGF5OiBmbGV4O1xuICBqdXN0aWZ5LWNvbnRlbnQ6IGNlbnRlcjtcbiAgYWxpZ24taXRlbXM6IGNlbnRlcjtcbn1cbi5idXR0b24tdnVlX19pY29uW2RhdGEtdi1lM2IxYTEwYl06ZW1wdHkge1xuICBkaXNwbGF5OiBub25lO1xufVxuLmJ1dHRvbi12dWUtLXNpemUtc21hbGwgLmJ1dHRvbi12dWVfX2ljb25bZGF0YS12LWUzYjFhMTBiXSA+ICoge1xuICBtYXgtaGVpZ2h0OiAxNnB4O1xuICBtYXgtd2lkdGg6IDE2cHg7XG59XG4uYnV0dG9uLXZ1ZS0tc2l6ZS1zbWFsbCAuYnV0dG9uLXZ1ZV9faWNvbltkYXRhLXYtZTNiMWExMGJdIHN2ZyB7XG4gIGhlaWdodDogMTZweDtcbiAgd2lkdGg6IDE2cHg7XG59XG4uYnV0dG9uLXZ1ZV9fdGV4dFtkYXRhLXYtZTNiMWExMGJdIHtcbiAgZm9udC13ZWlnaHQ6IGJvbGQ7XG4gIG1hcmdpbi1ib3R0b206IDFweDtcbiAgcGFkZGluZzogMnB4IDA7XG4gIHdoaXRlLXNwYWNlOiBub3dyYXA7XG4gIHRleHQtb3ZlcmZsb3c6IGVsbGlwc2lzO1xuICBvdmVyZmxvdzogaGlkZGVuO1xufVxuLmJ1dHRvbi12dWVfX3RleHRbZGF0YS12LWUzYjFhMTBiXTplbXB0eSB7XG4gIGRpc3BsYXk6IG5vbmU7XG59XG4uYnV0dG9uLXZ1ZVtkYXRhLXYtZTNiMWExMGJdOmhhcyguYnV0dG9uLXZ1ZV9fdGV4dDplbXB0eSkge1xuICAtLWJ1dHRvbi1wYWRkaW5nOiB2YXIoLS1idXR0b24tcmFkaXVzKTtcbiAgbGluZS1oZWlnaHQ6IDE7XG4gIHdpZHRoOiB2YXIoLS1idXR0b24tc2l6ZSkgIWltcG9ydGFudDtcbn1cbi5idXR0b24tdnVlW2RhdGEtdi1lM2IxYTEwYl06aGFzKC5idXR0b24tdnVlX19pY29uOmVtcHR5KSB7XG4gIC0tYnV0dG9uLXBhZGRpbmc6IHZhcigtLWJ1dHRvbi1wYWRkaW5nLWRlZmF1bHQpO1xufVxuLmJ1dHRvbi12dWU6aGFzKC5idXR0b24tdnVlX19pY29uOmVtcHR5KSAuYnV0dG9uLXZ1ZV9fdGV4dFtkYXRhLXYtZTNiMWExMGJdIHtcbiAgcGFkZGluZy1pbmxpbmU6IHZhcigtLWRlZmF1bHQtZ3JpZC1iYXNlbGluZSk7XG59XG4uYnV0dG9uLXZ1ZS0td2lkZVtkYXRhLXYtZTNiMWExMGJdIHtcbiAgd2lkdGg6IDEwMCU7XG59XG4uYnV0dG9uLXZ1ZVtkYXRhLXYtZTNiMWExMGJdOmZvY3VzLXZpc2libGUge1xuICBvdXRsaW5lOiAycHggc29saWQgdmFyKC0tY29sb3ItbWFpbi10ZXh0KSAhaW1wb3J0YW50O1xuICBib3gtc2hhZG93OiAwIDAgMCA0cHggdmFyKC0tY29sb3ItbWFpbi1iYWNrZ3JvdW5kKSAhaW1wb3J0YW50O1xufVxuLmJ1dHRvbi12dWU6Zm9jdXMtdmlzaWJsZS5idXR0b24tdnVlLS12dWUtdGVydGlhcnktb24tcHJpbWFyeVtkYXRhLXYtZTNiMWExMGJdIHtcbiAgb3V0bGluZTogMnB4IHNvbGlkIHZhcigtLWNvbG9yLXByaW1hcnktZWxlbWVudC10ZXh0KTtcbiAgYm9yZGVyLXJhZGl1czogdmFyKC0tYm9yZGVyLXJhZGl1cy1lbGVtZW50KTtcbiAgYmFja2dyb3VuZC1jb2xvcjogdHJhbnNwYXJlbnQ7XG59XG4uYnV0dG9uLXZ1ZS0tcHJpbWFyeVtkYXRhLXYtZTNiMWExMGJdIHtcbiAgYmFja2dyb3VuZC1jb2xvcjogdmFyKC0tY29sb3ItcHJpbWFyeS1lbGVtZW50KTtcbiAgYm9yZGVyLWNvbG9yOiB2YXIoLS1jb2xvci1wcmltYXJ5LWVsZW1lbnQtaG92ZXIpO1xuICBjb2xvcjogdmFyKC0tY29sb3ItcHJpbWFyeS1lbGVtZW50LXRleHQpO1xufVxuLmJ1dHRvbi12dWUtLXByaW1hcnlbZGF0YS12LWUzYjFhMTBiXTpob3Zlcjpub3QoOmRpc2FibGVkKSB7XG4gIGJhY2tncm91bmQtY29sb3I6IHZhcigtLWNvbG9yLXByaW1hcnktZWxlbWVudC1ob3Zlcik7XG59XG4uYnV0dG9uLXZ1ZS0tcHJpbWFyeVtkYXRhLXYtZTNiMWExMGJdOmFjdGl2ZSB7XG4gIGJhY2tncm91bmQtY29sb3I6IHZhcigtLWNvbG9yLXByaW1hcnktZWxlbWVudCk7XG59XG4uYnV0dG9uLXZ1ZS0tc2Vjb25kYXJ5W2RhdGEtdi1lM2IxYTEwYl0ge1xuICBiYWNrZ3JvdW5kLWNvbG9yOiB2YXIoLS1jb2xvci1wcmltYXJ5LWVsZW1lbnQtbGlnaHQpO1xuICBib3JkZXItY29sb3I6IHZhcigtLWNvbG9yLXByaW1hcnktZWxlbWVudC1saWdodC1ob3Zlcik7XG4gIGNvbG9yOiB2YXIoLS1jb2xvci1wcmltYXJ5LWVsZW1lbnQtbGlnaHQtdGV4dCk7XG59XG4uYnV0dG9uLXZ1ZS0tc2Vjb25kYXJ5W2RhdGEtdi1lM2IxYTEwYl06aG92ZXI6bm90KDpkaXNhYmxlZCkge1xuICBjb2xvcjogdmFyKC0tY29sb3ItcHJpbWFyeS1lbGVtZW50LWxpZ2h0LXRleHQpO1xuICBiYWNrZ3JvdW5kLWNvbG9yOiB2YXIoLS1jb2xvci1wcmltYXJ5LWVsZW1lbnQtbGlnaHQtaG92ZXIpO1xufVxuLmJ1dHRvbi12dWUtLXRlcnRpYXJ5W2RhdGEtdi1lM2IxYTEwYl0ge1xuICBiYWNrZ3JvdW5kLWNvbG9yOiB0cmFuc3BhcmVudDtcbiAgYm9yZGVyLWNvbG9yOiB0cmFuc3BhcmVudDtcbiAgY29sb3I6IHZhcigtLWNvbG9yLW1haW4tdGV4dCk7XG59XG4uYnV0dG9uLXZ1ZS0tdGVydGlhcnlbZGF0YS12LWUzYjFhMTBiXTpob3Zlcjpub3QoOmRpc2FibGVkKSB7XG4gIGJhY2tncm91bmQtY29sb3I6IHZhcigtLWNvbG9yLWJhY2tncm91bmQtaG92ZXIpO1xufVxuLmJ1dHRvbi12dWUtLXRlcnRpYXJ5LW5vLWJhY2tncm91bmRbZGF0YS12LWUzYjFhMTBiXTpob3Zlcjpub3QoOmRpc2FibGVkKSB7XG4gIGJhY2tncm91bmQtY29sb3I6IHRyYW5zcGFyZW50O1xufVxuLmJ1dHRvbi12dWUtLXRlcnRpYXJ5LW9uLXByaW1hcnlbZGF0YS12LWUzYjFhMTBiXSB7XG4gIGNvbG9yOiB2YXIoLS1jb2xvci1wcmltYXJ5LWVsZW1lbnQtdGV4dCk7XG59XG4uYnV0dG9uLXZ1ZS0tdGVydGlhcnktb24tcHJpbWFyeVtkYXRhLXYtZTNiMWExMGJdOmhvdmVyOm5vdCg6ZGlzYWJsZWQpIHtcbiAgYmFja2dyb3VuZC1jb2xvcjogdHJhbnNwYXJlbnQ7XG59XG4uYnV0dG9uLXZ1ZS0tc3VjY2Vzc1tkYXRhLXYtZTNiMWExMGJdIHtcbiAgYm9yZGVyLWNvbG9yOiB2YXIoLS1jb2xvci1zdWNjZXNzLWhvdmVyKTtcbiAgYmFja2dyb3VuZC1jb2xvcjogdmFyKC0tY29sb3Itc3VjY2Vzcyk7XG4gIGNvbG9yOiB2YXIoLS1jb2xvci1zdWNjZXNzLXRleHQpO1xufVxuLmJ1dHRvbi12dWUtLXN1Y2Nlc3NbZGF0YS12LWUzYjFhMTBiXTpob3Zlcjpub3QoOmRpc2FibGVkKSB7XG4gIGJhY2tncm91bmQtY29sb3I6IHZhcigtLWNvbG9yLXN1Y2Nlc3MtaG92ZXIpO1xufVxuLmJ1dHRvbi12dWUtLXN1Y2Nlc3NbZGF0YS12LWUzYjFhMTBiXTphY3RpdmUge1xuICBiYWNrZ3JvdW5kLWNvbG9yOiB2YXIoLS1jb2xvci1zdWNjZXNzKTtcbn1cbi5idXR0b24tdnVlLS13YXJuaW5nW2RhdGEtdi1lM2IxYTEwYl0ge1xuICBib3JkZXItY29sb3I6IHZhcigtLWNvbG9yLXdhcm5pbmctaG92ZXIpO1xuICBiYWNrZ3JvdW5kLWNvbG9yOiB2YXIoLS1jb2xvci13YXJuaW5nKTtcbiAgY29sb3I6IHZhcigtLWNvbG9yLXdhcm5pbmctdGV4dCk7XG59XG4uYnV0dG9uLXZ1ZS0td2FybmluZ1tkYXRhLXYtZTNiMWExMGJdOmhvdmVyOm5vdCg6ZGlzYWJsZWQpIHtcbiAgYmFja2dyb3VuZC1jb2xvcjogdmFyKC0tY29sb3Itd2FybmluZy1ob3Zlcik7XG59XG4uYnV0dG9uLXZ1ZS0td2FybmluZ1tkYXRhLXYtZTNiMWExMGJdOmFjdGl2ZSB7XG4gIGJhY2tncm91bmQtY29sb3I6IHZhcigtLWNvbG9yLXdhcm5pbmcpO1xufVxuLmJ1dHRvbi12dWUtLWVycm9yW2RhdGEtdi1lM2IxYTEwYl0ge1xuICBib3JkZXItY29sb3I6IHZhcigtLWNvbG9yLWVycm9yLWhvdmVyKTtcbiAgYmFja2dyb3VuZC1jb2xvcjogdmFyKC0tY29sb3ItZXJyb3IpO1xuICBjb2xvcjogdmFyKC0tY29sb3ItZXJyb3ItdGV4dCk7XG59XG4uYnV0dG9uLXZ1ZS0tZXJyb3JbZGF0YS12LWUzYjFhMTBiXTpob3Zlcjpub3QoOmRpc2FibGVkKSB7XG4gIGJhY2tncm91bmQtY29sb3I6IHZhcigtLWNvbG9yLWVycm9yLWhvdmVyKTtcbn1cbi5idXR0b24tdnVlLS1lcnJvcltkYXRhLXYtZTNiMWExMGJdOmFjdGl2ZSB7XG4gIGJhY2tncm91bmQtY29sb3I6IHZhcigtLWNvbG9yLWVycm9yKTtcbn1cbi5idXR0b24tdnVlLS1sZWdhY3lbZGF0YS12LWUzYjFhMTBiXSB7XG4gIC0tYnV0dG9uLWlubmVyLXNpemU6IHZhcigtLWJ1dHRvbi1zaXplKTtcbiAgYm9yZGVyOiBub25lO1xuICBwYWRkaW5nLWJsb2NrOiAwO1xufVxuLmJ1dHRvbi12dWUtLWxlZ2FjeS5idXR0b24tdnVlLS1lcnJvcltkYXRhLXYtZTNiMWExMGJdLCAuYnV0dG9uLXZ1ZS0tbGVnYWN5LmJ1dHRvbi12dWUtLXN1Y2Nlc3NbZGF0YS12LWUzYjFhMTBiXSwgLmJ1dHRvbi12dWUtLWxlZ2FjeS5idXR0b24tdnVlLS13YXJuaW5nW2RhdGEtdi1lM2IxYTEwYl0ge1xuICBjb2xvcjogd2hpdGU7XG59Il0sInNvdXJjZVJvb3QiOiIifQ== */</style><style>/**
* SPDX-FileCopyrightText: 2019 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/**
* SPDX-FileCopyrightText: 2021 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/*
* Ensure proper alignment of the vue material icons
*/
.material-design-icon[data-v-aaedb1c3] {
display: flex;
align-self: center;
justify-self: center;
align-items: center;
justify-content: center;
}
.icon-vue[data-v-aaedb1c3] {
display: flex;
justify-content: center;
align-items: center;
min-width: var(--default-clickable-area);
min-height: var(--default-clickable-area);
opacity: 1;
}
.icon-vue.icon-vue--inline[data-v-aaedb1c3] {
display: inline-flex !important;
min-width: fit-content;
min-height: fit-content;
vertical-align: text-bottom;
}
.icon-vue span[data-v-aaedb1c3] {
line-height: 0;
}
.icon-vue[data-v-aaedb1c3] svg {
fill: currentColor;
width: var(--fb515064);
height: var(--fb515064);
max-width: var(--fb515064);
max-height: var(--fb515064);
}
.icon-vue--directional[data-v-aaedb1c3] svg:dir(rtl) {
transform: scaleX(-1);
}
/*# sourceMappingURL=data:application/json;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIndlYnBhY2s6Ly8uL25vZGVfbW9kdWxlcy9AbmV4dGNsb3VkL2RpYWxvZ3Mvbm9kZV9tb2R1bGVzL0BuZXh0Y2xvdWQvdnVlL2Rpc3QvYXNzZXRzL05jSWNvblN2Z1dyYXBwZXItTjNPd1NOOU8uY3NzIl0sIm5hbWVzIjpbXSwibWFwcGluZ3MiOiJBQUFBOzs7RUFHRTtBQUNGOzs7RUFHRTtBQUNGOztDQUVDO0FBQ0Q7RUFDRSxhQUFhO0VBQ2Isa0JBQWtCO0VBQ2xCLG9CQUFvQjtFQUNwQixtQkFBbUI7RUFDbkIsdUJBQXVCO0FBQ3pCO0FBQ0E7RUFDRSxhQUFhO0VBQ2IsdUJBQXVCO0VBQ3ZCLG1CQUFtQjtFQUNuQix3Q0FBd0M7RUFDeEMseUNBQXlDO0VBQ3pDLFVBQVU7QUFDWjtBQUNBO0VBQ0UsK0JBQStCO0VBQy9CLHNCQUFzQjtFQUN0Qix1QkFBdUI7RUFDdkIsMkJBQTJCO0FBQzdCO0FBQ0E7RUFDRSxjQUFjO0FBQ2hCO0FBQ0E7RUFDRSxrQkFBa0I7RUFDbEIsc0JBQXNCO0VBQ3RCLHVCQUF1QjtFQUN2QiwwQkFBMEI7RUFDMUIsMkJBQTJCO0FBQzdCO0FBQ0E7RUFDRSxxQkFBcUI7QUFDdkIiLCJzb3VyY2VzQ29udGVudCI6WyIvKipcbiAqIFNQRFgtRmlsZUNvcHlyaWdodFRleHQ6IDIwMTkgTmV4dGNsb3VkIEdtYkggYW5kIE5leHRjbG91ZCBjb250cmlidXRvcnNcbiAqIFNQRFgtTGljZW5zZS1JZGVudGlmaWVyOiBBR1BMLTMuMC1vci1sYXRlclxuICovXG4vKipcbiAqIFNQRFgtRmlsZUNvcHlyaWdodFRleHQ6IDIwMjEgTmV4dGNsb3VkIEdtYkggYW5kIE5leHRjbG91ZCBjb250cmlidXRvcnNcbiAqIFNQRFgtTGljZW5zZS1JZGVudGlmaWVyOiBBR1BMLTMuMC1vci1sYXRlclxuICovXG4vKlxuKiBFbnN1cmUgcHJvcGVyIGFsaWdubWVudCBvZiB0aGUgdnVlIG1hdGVyaWFsIGljb25zXG4qL1xuLm1hdGVyaWFsLWRlc2lnbi1pY29uW2RhdGEtdi1hYWVkYjFjM10ge1xuICBkaXNwbGF5OiBmbGV4O1xuICBhbGlnbi1zZWxmOiBjZW50ZXI7XG4gIGp1c3RpZnktc2VsZjogY2VudGVyO1xuICBhbGlnbi1pdGVtczogY2VudGVyO1xuICBqdXN0aWZ5LWNvbnRlbnQ6IGNlbnRlcjtcbn1cbi5pY29uLXZ1ZVtkYXRhLXYtYWFlZGIxYzNdIHtcbiAgZGlzcGxheTogZmxleDtcbiAganVzdGlmeS1jb250ZW50OiBjZW50ZXI7XG4gIGFsaWduLWl0ZW1zOiBjZW50ZXI7XG4gIG1pbi13aWR0aDogdmFyKC0tZGVmYXVsdC1jbGlja2FibGUtYXJlYSk7XG4gIG1pbi1oZWlnaHQ6IHZhcigtLWRlZmF1bHQtY2xpY2thYmxlLWFyZWEpO1xuICBvcGFjaXR5OiAxO1xufVxuLmljb24tdnVlLmljb24tdnVlLS1pbmxpbmVbZGF0YS12LWFhZWRiMWMzXSB7XG4gIGRpc3BsYXk6IGlubGluZS1mbGV4ICFpbXBvcnRhbnQ7XG4gIG1pbi13aWR0aDogZml0LWNvbnRlbnQ7XG4gIG1pbi1oZWlnaHQ6IGZpdC1jb250ZW50O1xuICB2ZXJ0aWNhbC1hbGlnbjogdGV4dC1ib3R0b207XG59XG4uaWNvbi12dWUgc3BhbltkYXRhLXYtYWFlZGIxYzNdIHtcbiAgbGluZS1oZWlnaHQ6IDA7XG59XG4uaWNvbi12dWVbZGF0YS12LWFhZWRiMWMzXSBzdmcge1xuICBmaWxsOiBjdXJyZW50Q29sb3I7XG4gIHdpZHRoOiB2YXIoLS1mYjUxNTA2NCk7XG4gIGhlaWdodDogdmFyKC0tZmI1MTUwNjQpO1xuICBtYXgtd2lkdGg6IHZhcigtLWZiNTE1MDY0KTtcbiAgbWF4LWhlaWdodDogdmFyKC0tZmI1MTUwNjQpO1xufVxuLmljb24tdnVlLS1kaXJlY3Rpb25hbFtkYXRhLXYtYWFlZGIxYzNdIHN2ZzpkaXIocnRsKSB7XG4gIHRyYW5zZm9ybTogc2NhbGVYKC0xKTtcbn0iXSwic291cmNlUm9vdCI6IiJ9 */</style><style>/**
* SPDX-FileCopyrightText: 2019 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/**
* SPDX-FileCopyrightText: 2021 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/*
* Ensure proper alignment of the vue material icons
*/
.material-design-icon[data-v-cf399190] {
display: flex;
align-self: center;
justify-self: center;
align-items: center;
justify-content: center;
}
.loading-icon[data-v-cf399190] {
overflow: hidden;
}
.loading-icon svg[data-v-cf399190] {
animation: rotate var(--animation-duration, 0.8s) linear infinite;
}
/*# sourceMappingURL=data:application/json;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIndlYnBhY2s6Ly8uL25vZGVfbW9kdWxlcy9AbmV4dGNsb3VkL2RpYWxvZ3Mvbm9kZV9tb2R1bGVzL0BuZXh0Y2xvdWQvdnVlL2Rpc3QvYXNzZXRzL05jTG9hZGluZ0ljb24tQ1dVbG80WFkuY3NzIl0sIm5hbWVzIjpbXSwibWFwcGluZ3MiOiJBQUFBOzs7RUFHRTtBQUNGOzs7RUFHRTtBQUNGOztDQUVDO0FBQ0Q7RUFDRSxhQUFhO0VBQ2Isa0JBQWtCO0VBQ2xCLG9CQUFvQjtFQUNwQixtQkFBbUI7RUFDbkIsdUJBQXVCO0FBQ3pCO0FBQ0E7RUFDRSxnQkFBZ0I7QUFDbEI7QUFDQTtFQUNFLGlFQUFpRTtBQUNuRSIsInNvdXJjZXNDb250ZW50IjpbIi8qKlxuICogU1BEWC1GaWxlQ29weXJpZ2h0VGV4dDogMjAxOSBOZXh0Y2xvdWQgR21iSCBhbmQgTmV4dGNsb3VkIGNvbnRyaWJ1dG9yc1xuICogU1BEWC1MaWNlbnNlLUlkZW50aWZpZXI6IEFHUEwtMy4wLW9yLWxhdGVyXG4gKi9cbi8qKlxuICogU1BEWC1GaWxlQ29weXJpZ2h0VGV4dDogMjAyMSBOZXh0Y2xvdWQgR21iSCBhbmQgTmV4dGNsb3VkIGNvbnRyaWJ1dG9yc1xuICogU1BEWC1MaWNlbnNlLUlkZW50aWZpZXI6IEFHUEwtMy4wLW9yLWxhdGVyXG4gKi9cbi8qXG4qIEVuc3VyZSBwcm9wZXIgYWxpZ25tZW50IG9mIHRoZSB2dWUgbWF0ZXJpYWwgaWNvbnNcbiovXG4ubWF0ZXJpYWwtZGVzaWduLWljb25bZGF0YS12LWNmMzk5MTkwXSB7XG4gIGRpc3BsYXk6IGZsZXg7XG4gIGFsaWduLXNlbGY6IGNlbnRlcjtcbiAganVzdGlmeS1zZWxmOiBjZW50ZXI7XG4gIGFsaWduLWl0ZW1zOiBjZW50ZXI7XG4gIGp1c3RpZnktY29udGVudDogY2VudGVyO1xufVxuLmxvYWRpbmctaWNvbltkYXRhLXYtY2YzOTkxOTBdIHtcbiAgb3ZlcmZsb3c6IGhpZGRlbjtcbn1cbi5sb2FkaW5nLWljb24gc3ZnW2RhdGEtdi1jZjM5OTE5MF0ge1xuICBhbmltYXRpb246IHJvdGF0ZSB2YXIoLS1hbmltYXRpb24tZHVyYXRpb24sIDAuOHMpIGxpbmVhciBpbmZpbml0ZTtcbn0iXSwic291cmNlUm9vdCI6IiJ9 */</style><style>/**
* SPDX-FileCopyrightText: 2019 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/**
* SPDX-FileCopyrightText: 2021 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/*
* Ensure proper alignment of the vue material icons
*/
.material-design-icon[data-v-1639aad0] {
display: flex;
align-self: center;
justify-self: center;
align-items: center;
justify-content: center;
}
.modal-mask[data-v-1639aad0] {
position: fixed;
z-index: 9998;
top: 0;
inset-inline-start: 0;
display: block;
width: 100%;
height: 100%;
--backdrop-color: 0, 0, 0;
background-color: rgba(var(--backdrop-color), 0.5);
}
.modal-mask[data-v-1639aad0], .modal-mask[data-v-1639aad0] * {
box-sizing: border-box;
}
.modal-mask--opaque[data-v-1639aad0] {
background-color: rgba(var(--backdrop-color), 0.92);
}
.modal-mask--light[data-v-1639aad0] {
--backdrop-color: 255, 255, 255;
}
.modal-header[data-v-1639aad0] {
position: absolute;
z-index: 10001;
top: 0;
inset-inline: 0 0;
display: flex !important;
align-items: center;
justify-content: center;
width: 100%;
height: var(--header-height);
overflow: hidden;
transition: opacity 250ms, visibility 250ms;
}
.modal-header__name[data-v-1639aad0] {
overflow-x: hidden;
width: 100%;
padding: 0 calc(var(--default-clickable-area) * 3) 0 12px;
transition: padding ease 100ms;
white-space: nowrap;
text-overflow: ellipsis;
font-size: 16px;
margin-block: 0;
}
@media only screen and (min-width: 1024px) {
.modal-header__name[data-v-1639aad0] {
padding-inline-start: calc(var(--default-clickable-area) * 3);
text-align: center;
}
}
.modal-header .icons-menu[data-v-1639aad0] {
position: absolute;
inset-inline-end: 0;
display: flex;
align-items: center;
justify-content: flex-end;
}
.modal-header .icons-menu .header-close[data-v-1639aad0] {
display: flex;
align-items: center;
justify-content: center;
margin: calc((var(--header-height) - var(--default-clickable-area)) / 2);
padding: 0;
}
.modal-header .icons-menu .play-pause-icons[data-v-1639aad0] {
position: relative;
width: var(--header-height);
height: var(--header-height);
margin: 0;
padding: 0;
cursor: pointer;
border: none;
background-color: transparent;
}
.modal-header .icons-menu .play-pause-icons:hover .play-pause-icons__icon[data-v-1639aad0], .modal-header .icons-menu .play-pause-icons:focus .play-pause-icons__icon[data-v-1639aad0] {
opacity: 1;
border-radius: calc(var(--default-clickable-area) / 2);
background-color: rgba(127, 127, 127, 0.25);
}
.modal-header .icons-menu .play-pause-icons__icon[data-v-1639aad0] {
width: var(--default-clickable-area);
height: var(--default-clickable-area);
margin: calc((var(--header-height) - var(--default-clickable-area)) / 2);
cursor: pointer;
opacity: 0.7;
}
.modal-header .icons-menu[data-v-1639aad0]  .action-item {
margin: calc((var(--header-height) - var(--default-clickable-area)) / 2);
}
.modal-header .icons-menu[data-v-1639aad0]  .action-item--single {
width: var(--default-clickable-area);
height: var(--default-clickable-area);
cursor: pointer;
background-position: center;
background-size: 22px;
}
.modal-header .icons-menu .header-actions[data-v-1639aad0] button:focus-visible {
box-shadow: none !important;
outline: 2px solid #fff !important;
}
.modal-wrapper[data-v-1639aad0] {
display: flex;
align-items: center;
justify-content: center;
width: 100%;
height: 100%;
/* Navigation buttons */
}
.modal-wrapper .prev[data-v-1639aad0],
.modal-wrapper .next[data-v-1639aad0] {
z-index: 10000;
height: 35vh;
min-height: 300px;
position: absolute;
transition: opacity 250ms;
color: white;
}
.modal-wrapper .prev[data-v-1639aad0]:focus-visible,
.modal-wrapper .next[data-v-1639aad0]:focus-visible {
box-shadow: 0 0 0 2px var(--color-primary-element-text);
background-color: var(--color-box-shadow);
}
.modal-wrapper .prev[data-v-1639aad0] {
inset-inline-start: 2px;
}
.modal-wrapper .next[data-v-1639aad0] {
inset-inline-end: 2px;
}
.modal-wrapper[data-v-1639aad0] {
/* Content */
}
.modal-wrapper .modal-container[data-v-1639aad0] {
position: relative;
display: flex;
padding: 0;
transition: transform 300ms ease;
border-radius: var(--border-radius-container);
background-color: var(--color-main-background);
color: var(--color-main-text);
box-shadow: 0 0 40px rgba(0, 0, 0, 0.2);
overflow: auto;
}
.modal-wrapper .modal-container__close[data-v-1639aad0] {
z-index: 1;
position: absolute;
top: 4px;
inset-inline-end: var(--default-grid-baseline);
}
.modal-wrapper .modal-container__content[data-v-1639aad0] {
width: 100%;
min-height: 52px;
overflow: auto;
}
.modal-wrapper--small > .modal-container[data-v-1639aad0] {
width: 400px;
max-width: 90%;
max-height: min(90%, 100% - 2 * var(--header-height));
}
.modal-wrapper--normal > .modal-container[data-v-1639aad0] {
max-width: 90%;
width: 600px;
max-height: min(90%, 100% - 2 * var(--header-height));
}
.modal-wrapper--large > .modal-container[data-v-1639aad0] {
max-width: 90%;
width: 900px;
max-height: min(90%, 100% - 2 * var(--header-height));
}
.modal-wrapper--full > .modal-container[data-v-1639aad0] {
width: 100%;
height: calc(100% - var(--header-height));
position: absolute;
top: var(--header-height);
border-radius: 0;
}
@media only screen and ((max-width: 512px) or (max-height: 400px)) {
.modal-wrapper .modal-container[data-v-1639aad0] {
max-width: initial;
width: 100%;
max-height: initial;
height: calc(100% - var(--header-height));
position: absolute;
top: var(--header-height);
border-radius: 0;
}
}

/* TRANSITIONS */
.fade-enter-active[data-v-1639aad0],
.fade-leave-active[data-v-1639aad0] {
transition: opacity 250ms;
}
.fade-enter-from[data-v-1639aad0],
.fade-leave-to[data-v-1639aad0] {
opacity: 0;
}
.fade-visibility-enter-from[data-v-1639aad0],
.fade-visibility-leave-to[data-v-1639aad0] {
visibility: hidden;
opacity: 0;
}
.modal-in-enter-active[data-v-1639aad0],
.modal-in-leave-active[data-v-1639aad0],
.modal-out-enter-active[data-v-1639aad0],
.modal-out-leave-active[data-v-1639aad0] {
transition: opacity 250ms;
}
.modal-in-enter-from[data-v-1639aad0],
.modal-in-leave-to[data-v-1639aad0],
.modal-out-enter-from[data-v-1639aad0],
.modal-out-leave-to[data-v-1639aad0] {
opacity: 0;
}
.modal-in-enter .modal-container[data-v-1639aad0],
.modal-in-leave-to .modal-container[data-v-1639aad0] {
transform: scale(0.9);
}
.modal-out-enter .modal-container[data-v-1639aad0],
.modal-out-leave-to .modal-container[data-v-1639aad0] {
transform: scale(1.1);
}
.modal-mask .play-pause-icons .progress-ring[data-v-1639aad0] {
position: absolute;
top: 0;
inset-inline-start: 0;
transform: rotate(-90deg);
}
.modal-mask .play-pause-icons .progress-ring .progress-ring__circle[data-v-1639aad0] {
transition: 100ms stroke-dashoffset;
transform-origin: 50% 50%;
animation: progressring-1639aad0 linear var(--3caa6a4b) infinite;
stroke-linecap: round;
stroke-dashoffset: 94.2477796077;
stroke-dasharray: 94.2477796077;
}
.modal-mask .play-pause-icons--paused .play-pause-icons__icon[data-v-1639aad0] {
animation: breath-1639aad0 2s cubic-bezier(0.4, 0, 0.2, 1) infinite;
}
.modal-mask .play-pause-icons--paused .progress-ring__circle[data-v-1639aad0] {
animation-play-state: paused !important;
}
@keyframes progressring-1639aad0 {
from {
stroke-dashoffset: 94.2477796077;
}
to {
stroke-dashoffset: 0;
}
}
@keyframes breath-1639aad0 {
0% {
opacity: 1;
}
50% {
opacity: 0;
}
100% {
opacity: 1;
}
}
/*# sourceMappingURL=data:application/json;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIndlYnBhY2s6Ly8uL25vZGVfbW9kdWxlcy9AbmV4dGNsb3VkL2RpYWxvZ3Mvbm9kZV9tb2R1bGVzL0BuZXh0Y2xvdWQvdnVlL2Rpc3QvYXNzZXRzL05jTW9kYWwtRExXdlE4RUEuY3NzIl0sIm5hbWVzIjpbXSwibWFwcGluZ3MiOiJBQUFBOzs7RUFHRTtBQUNGOzs7RUFHRTtBQUNGOztDQUVDO0FBQ0Q7RUFDRSxhQUFhO0VBQ2Isa0JBQWtCO0VBQ2xCLG9CQUFvQjtFQUNwQixtQkFBbUI7RUFDbkIsdUJBQXVCO0FBQ3pCO0FBQ0E7RUFDRSxlQUFlO0VBQ2YsYUFBYTtFQUNiLE1BQU07RUFDTixxQkFBcUI7RUFDckIsY0FBYztFQUNkLFdBQVc7RUFDWCxZQUFZO0VBQ1oseUJBQXlCO0VBQ3pCLGtEQUFrRDtBQUNwRDtBQUNBO0VBQ0Usc0JBQXNCO0FBQ3hCO0FBQ0E7RUFDRSxtREFBbUQ7QUFDckQ7QUFDQTtFQUNFLCtCQUErQjtBQUNqQztBQUNBO0VBQ0Usa0JBQWtCO0VBQ2xCLGNBQWM7RUFDZCxNQUFNO0VBQ04saUJBQWlCO0VBQ2pCLHdCQUF3QjtFQUN4QixtQkFBbUI7RUFDbkIsdUJBQXVCO0VBQ3ZCLFdBQVc7RUFDWCw0QkFBNEI7RUFDNUIsZ0JBQWdCO0VBQ2hCLDJDQUEyQztBQUM3QztBQUNBO0VBQ0Usa0JBQWtCO0VBQ2xCLFdBQVc7RUFDWCx5REFBeUQ7RUFDekQsOEJBQThCO0VBQzlCLG1CQUFtQjtFQUNuQix1QkFBdUI7RUFDdkIsZUFBZTtFQUNmLGVBQWU7QUFDakI7QUFDQTtBQUNBO0lBQ0ksNkRBQTZEO0lBQzdELGtCQUFrQjtBQUN0QjtBQUNBO0FBQ0E7RUFDRSxrQkFBa0I7RUFDbEIsbUJBQW1CO0VBQ25CLGFBQWE7RUFDYixtQkFBbUI7RUFDbkIseUJBQXlCO0FBQzNCO0FBQ0E7RUFDRSxhQUFhO0VBQ2IsbUJBQW1CO0VBQ25CLHVCQUF1QjtFQUN2Qix3RUFBd0U7RUFDeEUsVUFBVTtBQUNaO0FBQ0E7RUFDRSxrQkFBa0I7RUFDbEIsMkJBQTJCO0VBQzNCLDRCQUE0QjtFQUM1QixTQUFTO0VBQ1QsVUFBVTtFQUNWLGVBQWU7RUFDZixZQUFZO0VBQ1osNkJBQTZCO0FBQy9CO0FBQ0E7RUFDRSxVQUFVO0VBQ1Ysc0RBQXNEO0VBQ3RELDJDQUEyQztBQUM3QztBQUNBO0VBQ0Usb0NBQW9DO0VBQ3BDLHFDQUFxQztFQUNyQyx3RUFBd0U7RUFDeEUsZUFBZTtFQUNmLFlBQVk7QUFDZDtBQUNBO0VBQ0Usd0VBQXdFO0FBQzFFO0FBQ0E7RUFDRSxvQ0FBb0M7RUFDcEMscUNBQXFDO0VBQ3JDLGVBQWU7RUFDZiwyQkFBMkI7RUFDM0IscUJBQXFCO0FBQ3ZCO0FBQ0E7RUFDRSwyQkFBMkI7RUFDM0Isa0NBQWtDO0FBQ3BDO0FBQ0E7RUFDRSxhQUFhO0VBQ2IsbUJBQW1CO0VBQ25CLHVCQUF1QjtFQUN2QixXQUFXO0VBQ1gsWUFBWTtFQUNaLHVCQUF1QjtBQUN6QjtBQUNBOztFQUVFLGNBQWM7RUFDZCxZQUFZO0VBQ1osaUJBQWlCO0VBQ2pCLGtCQUFrQjtFQUNsQix5QkFBeUI7RUFDekIsWUFBWTtBQUNkO0FBQ0E7O0VBRUUsdURBQXVEO0VBQ3ZELHlDQUF5QztBQUMzQztBQUNBO0VBQ0UsdUJBQXVCO0FBQ3pCO0FBQ0E7RUFDRSxxQkFBcUI7QUFDdkI7QUFDQTtFQUNFLFlBQVk7QUFDZDtBQUNBO0VBQ0Usa0JBQWtCO0VBQ2xCLGFBQWE7RUFDYixVQUFVO0VBQ1YsZ0NBQWdDO0VBQ2hDLDZDQUE2QztFQUM3Qyw4Q0FBOEM7RUFDOUMsNkJBQTZCO0VBQzdCLHVDQUF1QztFQUN2QyxjQUFjO0FBQ2hCO0FBQ0E7RUFDRSxVQUFVO0VBQ1Ysa0JBQWtCO0VBQ2xCLFFBQVE7RUFDUiw4Q0FBOEM7QUFDaEQ7QUFDQTtFQUNFLFdBQVc7RUFDWCxnQkFBZ0I7RUFDaEIsY0FBYztBQUNoQjtBQUNBO0VBQ0UsWUFBWTtFQUNaLGNBQWM7RUFDZCxxREFBcUQ7QUFDdkQ7QUFDQTtFQUNFLGNBQWM7RUFDZCxZQUFZO0VBQ1oscURBQXFEO0FBQ3ZEO0FBQ0E7RUFDRSxjQUFjO0VBQ2QsWUFBWTtFQUNaLHFEQUFxRDtBQUN2RDtBQUNBO0VBQ0UsV0FBVztFQUNYLHlDQUF5QztFQUN6QyxrQkFBa0I7RUFDbEIseUJBQXlCO0VBQ3pCLGdCQUFnQjtBQUNsQjtBQUNBO0FBQ0E7SUFDSSxrQkFBa0I7SUFDbEIsV0FBVztJQUNYLG1CQUFtQjtJQUNuQix5Q0FBeUM7SUFDekMsa0JBQWtCO0lBQ2xCLHlCQUF5QjtJQUN6QixnQkFBZ0I7QUFDcEI7QUFDQTs7QUFFQSxnQkFBZ0I7QUFDaEI7O0VBRUUseUJBQXlCO0FBQzNCO0FBQ0E7O0VBRUUsVUFBVTtBQUNaO0FBQ0E7O0VBRUUsa0JBQWtCO0VBQ2xCLFVBQVU7QUFDWjtBQUNBOzs7O0VBSUUseUJBQXlCO0FBQzNCO0FBQ0E7Ozs7RUFJRSxVQUFVO0FBQ1o7QUFDQTs7RUFFRSxxQkFBcUI7QUFDdkI7QUFDQTs7RUFFRSxxQkFBcUI7QUFDdkI7QUFDQTtFQUNFLGtCQUFrQjtFQUNsQixNQUFNO0VBQ04scUJBQXFCO0VBQ3JCLHlCQUF5QjtBQUMzQjtBQUNBO0VBQ0UsbUNBQW1DO0VBQ25DLHlCQUF5QjtFQUN6QixnRUFBZ0U7RUFDaEUscUJBQXFCO0VBQ3JCLGdDQUFnQztFQUNoQywrQkFBK0I7QUFDakM7QUFDQTtFQUNFLG1FQUFtRTtBQUNyRTtBQUNBO0VBQ0UsdUNBQXVDO0FBQ3pDO0FBQ0E7QUFDQTtJQUNJLGdDQUFnQztBQUNwQztBQUNBO0lBQ0ksb0JBQW9CO0FBQ3hCO0FBQ0E7QUFDQTtBQUNBO0lBQ0ksVUFBVTtBQUNkO0FBQ0E7SUFDSSxVQUFVO0FBQ2Q7QUFDQTtJQUNJLFVBQVU7QUFDZDtBQUNBIiwic291cmNlc0NvbnRlbnQiOlsiLyoqXG4gKiBTUERYLUZpbGVDb3B5cmlnaHRUZXh0OiAyMDE5IE5leHRjbG91ZCBHbWJIIGFuZCBOZXh0Y2xvdWQgY29udHJpYnV0b3JzXG4gKiBTUERYLUxpY2Vuc2UtSWRlbnRpZmllcjogQUdQTC0zLjAtb3ItbGF0ZXJcbiAqL1xuLyoqXG4gKiBTUERYLUZpbGVDb3B5cmlnaHRUZXh0OiAyMDIxIE5leHRjbG91ZCBHbWJIIGFuZCBOZXh0Y2xvdWQgY29udHJpYnV0b3JzXG4gKiBTUERYLUxpY2Vuc2UtSWRlbnRpZmllcjogQUdQTC0zLjAtb3ItbGF0ZXJcbiAqL1xuLypcbiogRW5zdXJlIHByb3BlciBhbGlnbm1lbnQgb2YgdGhlIHZ1ZSBtYXRlcmlhbCBpY29uc1xuKi9cbi5tYXRlcmlhbC1kZXNpZ24taWNvbltkYXRhLXYtMTYzOWFhZDBdIHtcbiAgZGlzcGxheTogZmxleDtcbiAgYWxpZ24tc2VsZjogY2VudGVyO1xuICBqdXN0aWZ5LXNlbGY6IGNlbnRlcjtcbiAgYWxpZ24taXRlbXM6IGNlbnRlcjtcbiAganVzdGlmeS1jb250ZW50OiBjZW50ZXI7XG59XG4ubW9kYWwtbWFza1tkYXRhLXYtMTYzOWFhZDBdIHtcbiAgcG9zaXRpb246IGZpeGVkO1xuICB6LWluZGV4OiA5OTk4O1xuICB0b3A6IDA7XG4gIGluc2V0LWlubGluZS1zdGFydDogMDtcbiAgZGlzcGxheTogYmxvY2s7XG4gIHdpZHRoOiAxMDAlO1xuICBoZWlnaHQ6IDEwMCU7XG4gIC0tYmFja2Ryb3AtY29sb3I6IDAsIDAsIDA7XG4gIGJhY2tncm91bmQtY29sb3I6IHJnYmEodmFyKC0tYmFja2Ryb3AtY29sb3IpLCAwLjUpO1xufVxuLm1vZGFsLW1hc2tbZGF0YS12LTE2MzlhYWQwXSwgLm1vZGFsLW1hc2tbZGF0YS12LTE2MzlhYWQwXSAqIHtcbiAgYm94LXNpemluZzogYm9yZGVyLWJveDtcbn1cbi5tb2RhbC1tYXNrLS1vcGFxdWVbZGF0YS12LTE2MzlhYWQwXSB7XG4gIGJhY2tncm91bmQtY29sb3I6IHJnYmEodmFyKC0tYmFja2Ryb3AtY29sb3IpLCAwLjkyKTtcbn1cbi5tb2RhbC1tYXNrLS1saWdodFtkYXRhLXYtMTYzOWFhZDBdIHtcbiAgLS1iYWNrZHJvcC1jb2xvcjogMjU1LCAyNTUsIDI1NTtcbn1cbi5tb2RhbC1oZWFkZXJbZGF0YS12LTE2MzlhYWQwXSB7XG4gIHBvc2l0aW9uOiBhYnNvbHV0ZTtcbiAgei1pbmRleDogMTAwMDE7XG4gIHRvcDogMDtcbiAgaW5zZXQtaW5saW5lOiAwIDA7XG4gIGRpc3BsYXk6IGZsZXggIWltcG9ydGFudDtcbiAgYWxpZ24taXRlbXM6IGNlbnRlcjtcbiAganVzdGlmeS1jb250ZW50OiBjZW50ZXI7XG4gIHdpZHRoOiAxMDAlO1xuICBoZWlnaHQ6IHZhcigtLWhlYWRlci1oZWlnaHQpO1xuICBvdmVyZmxvdzogaGlkZGVuO1xuICB0cmFuc2l0aW9uOiBvcGFjaXR5IDI1MG1zLCB2aXNpYmlsaXR5IDI1MG1zO1xufVxuLm1vZGFsLWhlYWRlcl9fbmFtZVtkYXRhLXYtMTYzOWFhZDBdIHtcbiAgb3ZlcmZsb3cteDogaGlkZGVuO1xuICB3aWR0aDogMTAwJTtcbiAgcGFkZGluZzogMCBjYWxjKHZhcigtLWRlZmF1bHQtY2xpY2thYmxlLWFyZWEpICogMykgMCAxMnB4O1xuICB0cmFuc2l0aW9uOiBwYWRkaW5nIGVhc2UgMTAwbXM7XG4gIHdoaXRlLXNwYWNlOiBub3dyYXA7XG4gIHRleHQtb3ZlcmZsb3c6IGVsbGlwc2lzO1xuICBmb250LXNpemU6IDE2cHg7XG4gIG1hcmdpbi1ibG9jazogMDtcbn1cbkBtZWRpYSBvbmx5IHNjcmVlbiBhbmQgKG1pbi13aWR0aDogMTAyNHB4KSB7XG4ubW9kYWwtaGVhZGVyX19uYW1lW2RhdGEtdi0xNjM5YWFkMF0ge1xuICAgIHBhZGRpbmctaW5saW5lLXN0YXJ0OiBjYWxjKHZhcigtLWRlZmF1bHQtY2xpY2thYmxlLWFyZWEpICogMyk7XG4gICAgdGV4dC1hbGlnbjogY2VudGVyO1xufVxufVxuLm1vZGFsLWhlYWRlciAuaWNvbnMtbWVudVtkYXRhLXYtMTYzOWFhZDBdIHtcbiAgcG9zaXRpb246IGFic29sdXRlO1xuICBpbnNldC1pbmxpbmUtZW5kOiAwO1xuICBkaXNwbGF5OiBmbGV4O1xuICBhbGlnbi1pdGVtczogY2VudGVyO1xuICBqdXN0aWZ5LWNvbnRlbnQ6IGZsZXgtZW5kO1xufVxuLm1vZGFsLWhlYWRlciAuaWNvbnMtbWVudSAuaGVhZGVyLWNsb3NlW2RhdGEtdi0xNjM5YWFkMF0ge1xuICBkaXNwbGF5OiBmbGV4O1xuICBhbGlnbi1pdGVtczogY2VudGVyO1xuICBqdXN0aWZ5LWNvbnRlbnQ6IGNlbnRlcjtcbiAgbWFyZ2luOiBjYWxjKCh2YXIoLS1oZWFkZXItaGVpZ2h0KSAtIHZhcigtLWRlZmF1bHQtY2xpY2thYmxlLWFyZWEpKSAvIDIpO1xuICBwYWRkaW5nOiAwO1xufVxuLm1vZGFsLWhlYWRlciAuaWNvbnMtbWVudSAucGxheS1wYXVzZS1pY29uc1tkYXRhLXYtMTYzOWFhZDBdIHtcbiAgcG9zaXRpb246IHJlbGF0aXZlO1xuICB3aWR0aDogdmFyKC0taGVhZGVyLWhlaWdodCk7XG4gIGhlaWdodDogdmFyKC0taGVhZGVyLWhlaWdodCk7XG4gIG1hcmdpbjogMDtcbiAgcGFkZGluZzogMDtcbiAgY3Vyc29yOiBwb2ludGVyO1xuICBib3JkZXI6IG5vbmU7XG4gIGJhY2tncm91bmQtY29sb3I6IHRyYW5zcGFyZW50O1xufVxuLm1vZGFsLWhlYWRlciAuaWNvbnMtbWVudSAucGxheS1wYXVzZS1pY29uczpob3ZlciAucGxheS1wYXVzZS1pY29uc19faWNvbltkYXRhLXYtMTYzOWFhZDBdLCAubW9kYWwtaGVhZGVyIC5pY29ucy1tZW51IC5wbGF5LXBhdXNlLWljb25zOmZvY3VzIC5wbGF5LXBhdXNlLWljb25zX19pY29uW2RhdGEtdi0xNjM5YWFkMF0ge1xuICBvcGFjaXR5OiAxO1xuICBib3JkZXItcmFkaXVzOiBjYWxjKHZhcigtLWRlZmF1bHQtY2xpY2thYmxlLWFyZWEpIC8gMik7XG4gIGJhY2tncm91bmQtY29sb3I6IHJnYmEoMTI3LCAxMjcsIDEyNywgMC4yNSk7XG59XG4ubW9kYWwtaGVhZGVyIC5pY29ucy1tZW51IC5wbGF5LXBhdXNlLWljb25zX19pY29uW2RhdGEtdi0xNjM5YWFkMF0ge1xuICB3aWR0aDogdmFyKC0tZGVmYXVsdC1jbGlja2FibGUtYXJlYSk7XG4gIGhlaWdodDogdmFyKC0tZGVmYXVsdC1jbGlja2FibGUtYXJlYSk7XG4gIG1hcmdpbjogY2FsYygodmFyKC0taGVhZGVyLWhlaWdodCkgLSB2YXIoLS1kZWZhdWx0LWNsaWNrYWJsZS1hcmVhKSkgLyAyKTtcbiAgY3Vyc29yOiBwb2ludGVyO1xuICBvcGFjaXR5OiAwLjc7XG59XG4ubW9kYWwtaGVhZGVyIC5pY29ucy1tZW51W2RhdGEtdi0xNjM5YWFkMF0gIC5hY3Rpb24taXRlbSB7XG4gIG1hcmdpbjogY2FsYygodmFyKC0taGVhZGVyLWhlaWdodCkgLSB2YXIoLS1kZWZhdWx0LWNsaWNrYWJsZS1hcmVhKSkgLyAyKTtcbn1cbi5tb2RhbC1oZWFkZXIgLmljb25zLW1lbnVbZGF0YS12LTE2MzlhYWQwXSAgLmFjdGlvbi1pdGVtLS1zaW5nbGUge1xuICB3aWR0aDogdmFyKC0tZGVmYXVsdC1jbGlja2FibGUtYXJlYSk7XG4gIGhlaWdodDogdmFyKC0tZGVmYXVsdC1jbGlja2FibGUtYXJlYSk7XG4gIGN1cnNvcjogcG9pbnRlcjtcbiAgYmFja2dyb3VuZC1wb3NpdGlvbjogY2VudGVyO1xuICBiYWNrZ3JvdW5kLXNpemU6IDIycHg7XG59XG4ubW9kYWwtaGVhZGVyIC5pY29ucy1tZW51IC5oZWFkZXItYWN0aW9uc1tkYXRhLXYtMTYzOWFhZDBdIGJ1dHRvbjpmb2N1cy12aXNpYmxlIHtcbiAgYm94LXNoYWRvdzogbm9uZSAhaW1wb3J0YW50O1xuICBvdXRsaW5lOiAycHggc29saWQgI2ZmZiAhaW1wb3J0YW50O1xufVxuLm1vZGFsLXdyYXBwZXJbZGF0YS12LTE2MzlhYWQwXSB7XG4gIGRpc3BsYXk6IGZsZXg7XG4gIGFsaWduLWl0ZW1zOiBjZW50ZXI7XG4gIGp1c3RpZnktY29udGVudDogY2VudGVyO1xuICB3aWR0aDogMTAwJTtcbiAgaGVpZ2h0OiAxMDAlO1xuICAvKiBOYXZpZ2F0aW9uIGJ1dHRvbnMgKi9cbn1cbi5tb2RhbC13cmFwcGVyIC5wcmV2W2RhdGEtdi0xNjM5YWFkMF0sXG4ubW9kYWwtd3JhcHBlciAubmV4dFtkYXRhLXYtMTYzOWFhZDBdIHtcbiAgei1pbmRleDogMTAwMDA7XG4gIGhlaWdodDogMzV2aDtcbiAgbWluLWhlaWdodDogMzAwcHg7XG4gIHBvc2l0aW9uOiBhYnNvbHV0ZTtcbiAgdHJhbnNpdGlvbjogb3BhY2l0eSAyNTBtcztcbiAgY29sb3I6IHdoaXRlO1xufVxuLm1vZGFsLXdyYXBwZXIgLnByZXZbZGF0YS12LTE2MzlhYWQwXTpmb2N1cy12aXNpYmxlLFxuLm1vZGFsLXdyYXBwZXIgLm5leHRbZGF0YS12LTE2MzlhYWQwXTpmb2N1cy12aXNpYmxlIHtcbiAgYm94LXNoYWRvdzogMCAwIDAgMnB4IHZhcigtLWNvbG9yLXByaW1hcnktZWxlbWVudC10ZXh0KTtcbiAgYmFja2dyb3VuZC1jb2xvcjogdmFyKC0tY29sb3ItYm94LXNoYWRvdyk7XG59XG4ubW9kYWwtd3JhcHBlciAucHJldltkYXRhLXYtMTYzOWFhZDBdIHtcbiAgaW5zZXQtaW5saW5lLXN0YXJ0OiAycHg7XG59XG4ubW9kYWwtd3JhcHBlciAubmV4dFtkYXRhLXYtMTYzOWFhZDBdIHtcbiAgaW5zZXQtaW5saW5lLWVuZDogMnB4O1xufVxuLm1vZGFsLXdyYXBwZXJbZGF0YS12LTE2MzlhYWQwXSB7XG4gIC8qIENvbnRlbnQgKi9cbn1cbi5tb2RhbC13cmFwcGVyIC5tb2RhbC1jb250YWluZXJbZGF0YS12LTE2MzlhYWQwXSB7XG4gIHBvc2l0aW9uOiByZWxhdGl2ZTtcbiAgZGlzcGxheTogZmxleDtcbiAgcGFkZGluZzogMDtcbiAgdHJhbnNpdGlvbjogdHJhbnNmb3JtIDMwMG1zIGVhc2U7XG4gIGJvcmRlci1yYWRpdXM6IHZhcigtLWJvcmRlci1yYWRpdXMtY29udGFpbmVyKTtcbiAgYmFja2dyb3VuZC1jb2xvcjogdmFyKC0tY29sb3ItbWFpbi1iYWNrZ3JvdW5kKTtcbiAgY29sb3I6IHZhcigtLWNvbG9yLW1haW4tdGV4dCk7XG4gIGJveC1zaGFkb3c6IDAgMCA0MHB4IHJnYmEoMCwgMCwgMCwgMC4yKTtcbiAgb3ZlcmZsb3c6IGF1dG87XG59XG4ubW9kYWwtd3JhcHBlciAubW9kYWwtY29udGFpbmVyX19jbG9zZVtkYXRhLXYtMTYzOWFhZDBdIHtcbiAgei1pbmRleDogMTtcbiAgcG9zaXRpb246IGFic29sdXRlO1xuICB0b3A6IDRweDtcbiAgaW5zZXQtaW5saW5lLWVuZDogdmFyKC0tZGVmYXVsdC1ncmlkLWJhc2VsaW5lKTtcbn1cbi5tb2RhbC13cmFwcGVyIC5tb2RhbC1jb250YWluZXJfX2NvbnRlbnRbZGF0YS12LTE2MzlhYWQwXSB7XG4gIHdpZHRoOiAxMDAlO1xuICBtaW4taGVpZ2h0OiA1MnB4O1xuICBvdmVyZmxvdzogYXV0bztcbn1cbi5tb2RhbC13cmFwcGVyLS1zbWFsbCA+IC5tb2RhbC1jb250YWluZXJbZGF0YS12LTE2MzlhYWQwXSB7XG4gIHdpZHRoOiA0MDBweDtcbiAgbWF4LXdpZHRoOiA5MCU7XG4gIG1heC1oZWlnaHQ6IG1pbig5MCUsIDEwMCUgLSAyICogdmFyKC0taGVhZGVyLWhlaWdodCkpO1xufVxuLm1vZGFsLXdyYXBwZXItLW5vcm1hbCA+IC5tb2RhbC1jb250YWluZXJbZGF0YS12LTE2MzlhYWQwXSB7XG4gIG1heC13aWR0aDogOTAlO1xuICB3aWR0aDogNjAwcHg7XG4gIG1heC1oZWlnaHQ6IG1pbig5MCUsIDEwMCUgLSAyICogdmFyKC0taGVhZGVyLWhlaWdodCkpO1xufVxuLm1vZGFsLXdyYXBwZXItLWxhcmdlID4gLm1vZGFsLWNvbnRhaW5lcltkYXRhLXYtMTYzOWFhZDBdIHtcbiAgbWF4LXdpZHRoOiA5MCU7XG4gIHdpZHRoOiA5MDBweDtcbiAgbWF4LWhlaWdodDogbWluKDkwJSwgMTAwJSAtIDIgKiB2YXIoLS1oZWFkZXItaGVpZ2h0KSk7XG59XG4ubW9kYWwtd3JhcHBlci0tZnVsbCA+IC5tb2RhbC1jb250YWluZXJbZGF0YS12LTE2MzlhYWQwXSB7XG4gIHdpZHRoOiAxMDAlO1xuICBoZWlnaHQ6IGNhbGMoMTAwJSAtIHZhcigtLWhlYWRlci1oZWlnaHQpKTtcbiAgcG9zaXRpb246IGFic29sdXRlO1xuICB0b3A6IHZhcigtLWhlYWRlci1oZWlnaHQpO1xuICBib3JkZXItcmFkaXVzOiAwO1xufVxuQG1lZGlhIG9ubHkgc2NyZWVuIGFuZCAoKG1heC13aWR0aDogNTEycHgpIG9yIChtYXgtaGVpZ2h0OiA0MDBweCkpIHtcbi5tb2RhbC13cmFwcGVyIC5tb2RhbC1jb250YWluZXJbZGF0YS12LTE2MzlhYWQwXSB7XG4gICAgbWF4LXdpZHRoOiBpbml0aWFsO1xuICAgIHdpZHRoOiAxMDAlO1xuICAgIG1heC1oZWlnaHQ6IGluaXRpYWw7XG4gICAgaGVpZ2h0OiBjYWxjKDEwMCUgLSB2YXIoLS1oZWFkZXItaGVpZ2h0KSk7XG4gICAgcG9zaXRpb246IGFic29sdXRlO1xuICAgIHRvcDogdmFyKC0taGVhZGVyLWhlaWdodCk7XG4gICAgYm9yZGVyLXJhZGl1czogMDtcbn1cbn1cblxuLyogVFJBTlNJVElPTlMgKi9cbi5mYWRlLWVudGVyLWFjdGl2ZVtkYXRhLXYtMTYzOWFhZDBdLFxuLmZhZGUtbGVhdmUtYWN0aXZlW2RhdGEtdi0xNjM5YWFkMF0ge1xuICB0cmFuc2l0aW9uOiBvcGFjaXR5IDI1MG1zO1xufVxuLmZhZGUtZW50ZXItZnJvbVtkYXRhLXYtMTYzOWFhZDBdLFxuLmZhZGUtbGVhdmUtdG9bZGF0YS12LTE2MzlhYWQwXSB7XG4gIG9wYWNpdHk6IDA7XG59XG4uZmFkZS12aXNpYmlsaXR5LWVudGVyLWZyb21bZGF0YS12LTE2MzlhYWQwXSxcbi5mYWRlLXZpc2liaWxpdHktbGVhdmUtdG9bZGF0YS12LTE2MzlhYWQwXSB7XG4gIHZpc2liaWxpdHk6IGhpZGRlbjtcbiAgb3BhY2l0eTogMDtcbn1cbi5tb2RhbC1pbi1lbnRlci1hY3RpdmVbZGF0YS12LTE2MzlhYWQwXSxcbi5tb2RhbC1pbi1sZWF2ZS1hY3RpdmVbZGF0YS12LTE2MzlhYWQwXSxcbi5tb2RhbC1vdXQtZW50ZXItYWN0aXZlW2RhdGEtdi0xNjM5YWFkMF0sXG4ubW9kYWwtb3V0LWxlYXZlLWFjdGl2ZVtkYXRhLXYtMTYzOWFhZDBdIHtcbiAgdHJhbnNpdGlvbjogb3BhY2l0eSAyNTBtcztcbn1cbi5tb2RhbC1pbi1lbnRlci1mcm9tW2RhdGEtdi0xNjM5YWFkMF0sXG4ubW9kYWwtaW4tbGVhdmUtdG9bZGF0YS12LTE2MzlhYWQwXSxcbi5tb2RhbC1vdXQtZW50ZXItZnJvbVtkYXRhLXYtMTYzOWFhZDBdLFxuLm1vZGFsLW91dC1sZWF2ZS10b1tkYXRhLXYtMTYzOWFhZDBdIHtcbiAgb3BhY2l0eTogMDtcbn1cbi5tb2RhbC1pbi1lbnRlciAubW9kYWwtY29udGFpbmVyW2RhdGEtdi0xNjM5YWFkMF0sXG4ubW9kYWwtaW4tbGVhdmUtdG8gLm1vZGFsLWNvbnRhaW5lcltkYXRhLXYtMTYzOWFhZDBdIHtcbiAgdHJhbnNmb3JtOiBzY2FsZSgwLjkpO1xufVxuLm1vZGFsLW91dC1lbnRlciAubW9kYWwtY29udGFpbmVyW2RhdGEtdi0xNjM5YWFkMF0sXG4ubW9kYWwtb3V0LWxlYXZlLXRvIC5tb2RhbC1jb250YWluZXJbZGF0YS12LTE2MzlhYWQwXSB7XG4gIHRyYW5zZm9ybTogc2NhbGUoMS4xKTtcbn1cbi5tb2RhbC1tYXNrIC5wbGF5LXBhdXNlLWljb25zIC5wcm9ncmVzcy1yaW5nW2RhdGEtdi0xNjM5YWFkMF0ge1xuICBwb3NpdGlvbjogYWJzb2x1dGU7XG4gIHRvcDogMDtcbiAgaW5zZXQtaW5saW5lLXN0YXJ0OiAwO1xuICB0cmFuc2Zvcm06IHJvdGF0ZSgtOTBkZWcpO1xufVxuLm1vZGFsLW1hc2sgLnBsYXktcGF1c2UtaWNvbnMgLnByb2dyZXNzLXJpbmcgLnByb2dyZXNzLXJpbmdfX2NpcmNsZVtkYXRhLXYtMTYzOWFhZDBdIHtcbiAgdHJhbnNpdGlvbjogMTAwbXMgc3Ryb2tlLWRhc2hvZmZzZXQ7XG4gIHRyYW5zZm9ybS1vcmlnaW46IDUwJSA1MCU7XG4gIGFuaW1hdGlvbjogcHJvZ3Jlc3NyaW5nLTE2MzlhYWQwIGxpbmVhciB2YXIoLS0zY2FhNmE0YikgaW5maW5pdGU7XG4gIHN0cm9rZS1saW5lY2FwOiByb3VuZDtcbiAgc3Ryb2tlLWRhc2hvZmZzZXQ6IDk0LjI0Nzc3OTYwNzc7XG4gIHN0cm9rZS1kYXNoYXJyYXk6IDk0LjI0Nzc3OTYwNzc7XG59XG4ubW9kYWwtbWFzayAucGxheS1wYXVzZS1pY29ucy0tcGF1c2VkIC5wbGF5LXBhdXNlLWljb25zX19pY29uW2RhdGEtdi0xNjM5YWFkMF0ge1xuICBhbmltYXRpb246IGJyZWF0aC0xNjM5YWFkMCAycyBjdWJpYy1iZXppZXIoMC40LCAwLCAwLjIsIDEpIGluZmluaXRlO1xufVxuLm1vZGFsLW1hc2sgLnBsYXktcGF1c2UtaWNvbnMtLXBhdXNlZCAucHJvZ3Jlc3MtcmluZ19fY2lyY2xlW2RhdGEtdi0xNjM5YWFkMF0ge1xuICBhbmltYXRpb24tcGxheS1zdGF0ZTogcGF1c2VkICFpbXBvcnRhbnQ7XG59XG5Aa2V5ZnJhbWVzIHByb2dyZXNzcmluZy0xNjM5YWFkMCB7XG5mcm9tIHtcbiAgICBzdHJva2UtZGFzaG9mZnNldDogOTQuMjQ3Nzc5NjA3Nztcbn1cbnRvIHtcbiAgICBzdHJva2UtZGFzaG9mZnNldDogMDtcbn1cbn1cbkBrZXlmcmFtZXMgYnJlYXRoLTE2MzlhYWQwIHtcbjAlIHtcbiAgICBvcGFjaXR5OiAxO1xufVxuNTAlIHtcbiAgICBvcGFjaXR5OiAwO1xufVxuMTAwJSB7XG4gICAgb3BhY2l0eTogMTtcbn1cbn0iXSwic291cmNlUm9vdCI6IiJ9 */</style><style>/**
* SPDX-FileCopyrightText: 2019 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/**
* SPDX-FileCopyrightText: 2021 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/*
* Ensure proper alignment of the vue material icons
*/
.material-design-icon[data-v-5f7eed6b] {
display: flex;
align-self: center;
justify-self: center;
align-items: center;
justify-content: center;
}
.action-items[data-v-5f7eed6b] {
display: flex;
align-items: center;
gap: calc((var(--default-clickable-area) - 16px) / 2 / 2);
}
.action-item[data-v-5f7eed6b] {
--open-background-color: var(--color-background-hover, $action-background-hover);
position: relative;
display: inline-block;
}
.action-item.action-item--primary[data-v-5f7eed6b] {
--open-background-color: var(--color-primary-element-hover);
}
.action-item.action-item--secondary[data-v-5f7eed6b] {
--open-background-color: var(--color-primary-element-light-hover);
}
.action-item.action-item--error[data-v-5f7eed6b] {
--open-background-color: var(--color-error-hover);
}
.action-item.action-item--warning[data-v-5f7eed6b] {
--open-background-color: var(--color-warning-hover);
}
.action-item.action-item--success[data-v-5f7eed6b] {
--open-background-color: var(--color-success-hover);
}
.action-item.action-item--tertiary-no-background[data-v-5f7eed6b] {
--open-background-color: transparent;
}
.action-item.action-item--open .action-item__menutoggle[data-v-5f7eed6b] {
background-color: var(--open-background-color);
}
.action-item__menutoggle__icon[data-v-5f7eed6b] {
width: 20px;
height: 20px;
object-fit: contain;
}/**
* SPDX-FileCopyrightText: 2019 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/**
* SPDX-FileCopyrightText: 2021 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/*
* Ensure proper alignment of the vue material icons
*/
.material-design-icon {
display: flex;
align-self: center;
justify-self: center;
align-items: center;
justify-content: center;
}
.v-popper--theme-nc-popover-9.v-popper__popper.action-item__popper .v-popper__wrapper {
border-radius: var(--border-radius-element);
}
.v-popper--theme-nc-popover-9.v-popper__popper.action-item__popper .v-popper__wrapper .v-popper__inner {
border-radius: var(--border-radius-element);
padding: 4px;
max-height: calc(100vh - var(--header-height));
overflow: auto;
}
/*# sourceMappingURL=data:application/json;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIndlYnBhY2s6Ly8uL25vZGVfbW9kdWxlcy9AbmV4dGNsb3VkL2RpYWxvZ3Mvbm9kZV9tb2R1bGVzL0BuZXh0Y2xvdWQvdnVlL2Rpc3QvYXNzZXRzL05jQWN0aW9ucy1ET0k3clJhMC5jc3MiXSwibmFtZXMiOltdLCJtYXBwaW5ncyI6IkFBQUE7OztFQUdFO0FBQ0Y7OztFQUdFO0FBQ0Y7O0NBRUM7QUFDRDtFQUNFLGFBQWE7RUFDYixrQkFBa0I7RUFDbEIsb0JBQW9CO0VBQ3BCLG1CQUFtQjtFQUNuQix1QkFBdUI7QUFDekI7QUFDQTtFQUNFLGFBQWE7RUFDYixtQkFBbUI7RUFDbkIseURBQXlEO0FBQzNEO0FBQ0E7RUFDRSxnRkFBZ0Y7RUFDaEYsa0JBQWtCO0VBQ2xCLHFCQUFxQjtBQUN2QjtBQUNBO0VBQ0UsMkRBQTJEO0FBQzdEO0FBQ0E7RUFDRSxpRUFBaUU7QUFDbkU7QUFDQTtFQUNFLGlEQUFpRDtBQUNuRDtBQUNBO0VBQ0UsbURBQW1EO0FBQ3JEO0FBQ0E7RUFDRSxtREFBbUQ7QUFDckQ7QUFDQTtFQUNFLG9DQUFvQztBQUN0QztBQUNBO0VBQ0UsOENBQThDO0FBQ2hEO0FBQ0E7RUFDRSxXQUFXO0VBQ1gsWUFBWTtFQUNaLG1CQUFtQjtBQUNyQixDQUFDOzs7RUFHQztBQUNGOzs7RUFHRTtBQUNGOztDQUVDO0FBQ0Q7RUFDRSxhQUFhO0VBQ2Isa0JBQWtCO0VBQ2xCLG9CQUFvQjtFQUNwQixtQkFBbUI7RUFDbkIsdUJBQXVCO0FBQ3pCO0FBQ0E7RUFDRSwyQ0FBMkM7QUFDN0M7QUFDQTtFQUNFLDJDQUEyQztFQUMzQyxZQUFZO0VBQ1osOENBQThDO0VBQzlDLGNBQWM7QUFDaEIiLCJzb3VyY2VzQ29udGVudCI6WyIvKipcbiAqIFNQRFgtRmlsZUNvcHlyaWdodFRleHQ6IDIwMTkgTmV4dGNsb3VkIEdtYkggYW5kIE5leHRjbG91ZCBjb250cmlidXRvcnNcbiAqIFNQRFgtTGljZW5zZS1JZGVudGlmaWVyOiBBR1BMLTMuMC1vci1sYXRlclxuICovXG4vKipcbiAqIFNQRFgtRmlsZUNvcHlyaWdodFRleHQ6IDIwMjEgTmV4dGNsb3VkIEdtYkggYW5kIE5leHRjbG91ZCBjb250cmlidXRvcnNcbiAqIFNQRFgtTGljZW5zZS1JZGVudGlmaWVyOiBBR1BMLTMuMC1vci1sYXRlclxuICovXG4vKlxuKiBFbnN1cmUgcHJvcGVyIGFsaWdubWVudCBvZiB0aGUgdnVlIG1hdGVyaWFsIGljb25zXG4qL1xuLm1hdGVyaWFsLWRlc2lnbi1pY29uW2RhdGEtdi01ZjdlZWQ2Yl0ge1xuICBkaXNwbGF5OiBmbGV4O1xuICBhbGlnbi1zZWxmOiBjZW50ZXI7XG4gIGp1c3RpZnktc2VsZjogY2VudGVyO1xuICBhbGlnbi1pdGVtczogY2VudGVyO1xuICBqdXN0aWZ5LWNvbnRlbnQ6IGNlbnRlcjtcbn1cbi5hY3Rpb24taXRlbXNbZGF0YS12LTVmN2VlZDZiXSB7XG4gIGRpc3BsYXk6IGZsZXg7XG4gIGFsaWduLWl0ZW1zOiBjZW50ZXI7XG4gIGdhcDogY2FsYygodmFyKC0tZGVmYXVsdC1jbGlja2FibGUtYXJlYSkgLSAxNnB4KSAvIDIgLyAyKTtcbn1cbi5hY3Rpb24taXRlbVtkYXRhLXYtNWY3ZWVkNmJdIHtcbiAgLS1vcGVuLWJhY2tncm91bmQtY29sb3I6IHZhcigtLWNvbG9yLWJhY2tncm91bmQtaG92ZXIsICRhY3Rpb24tYmFja2dyb3VuZC1ob3Zlcik7XG4gIHBvc2l0aW9uOiByZWxhdGl2ZTtcbiAgZGlzcGxheTogaW5saW5lLWJsb2NrO1xufVxuLmFjdGlvbi1pdGVtLmFjdGlvbi1pdGVtLS1wcmltYXJ5W2RhdGEtdi01ZjdlZWQ2Yl0ge1xuICAtLW9wZW4tYmFja2dyb3VuZC1jb2xvcjogdmFyKC0tY29sb3ItcHJpbWFyeS1lbGVtZW50LWhvdmVyKTtcbn1cbi5hY3Rpb24taXRlbS5hY3Rpb24taXRlbS0tc2Vjb25kYXJ5W2RhdGEtdi01ZjdlZWQ2Yl0ge1xuICAtLW9wZW4tYmFja2dyb3VuZC1jb2xvcjogdmFyKC0tY29sb3ItcHJpbWFyeS1lbGVtZW50LWxpZ2h0LWhvdmVyKTtcbn1cbi5hY3Rpb24taXRlbS5hY3Rpb24taXRlbS0tZXJyb3JbZGF0YS12LTVmN2VlZDZiXSB7XG4gIC0tb3Blbi1iYWNrZ3JvdW5kLWNvbG9yOiB2YXIoLS1jb2xvci1lcnJvci1ob3Zlcik7XG59XG4uYWN0aW9uLWl0ZW0uYWN0aW9uLWl0ZW0tLXdhcm5pbmdbZGF0YS12LTVmN2VlZDZiXSB7XG4gIC0tb3Blbi1iYWNrZ3JvdW5kLWNvbG9yOiB2YXIoLS1jb2xvci13YXJuaW5nLWhvdmVyKTtcbn1cbi5hY3Rpb24taXRlbS5hY3Rpb24taXRlbS0tc3VjY2Vzc1tkYXRhLXYtNWY3ZWVkNmJdIHtcbiAgLS1vcGVuLWJhY2tncm91bmQtY29sb3I6IHZhcigtLWNvbG9yLXN1Y2Nlc3MtaG92ZXIpO1xufVxuLmFjdGlvbi1pdGVtLmFjdGlvbi1pdGVtLS10ZXJ0aWFyeS1uby1iYWNrZ3JvdW5kW2RhdGEtdi01ZjdlZWQ2Yl0ge1xuICAtLW9wZW4tYmFja2dyb3VuZC1jb2xvcjogdHJhbnNwYXJlbnQ7XG59XG4uYWN0aW9uLWl0ZW0uYWN0aW9uLWl0ZW0tLW9wZW4gLmFjdGlvbi1pdGVtX19tZW51dG9nZ2xlW2RhdGEtdi01ZjdlZWQ2Yl0ge1xuICBiYWNrZ3JvdW5kLWNvbG9yOiB2YXIoLS1vcGVuLWJhY2tncm91bmQtY29sb3IpO1xufVxuLmFjdGlvbi1pdGVtX19tZW51dG9nZ2xlX19pY29uW2RhdGEtdi01ZjdlZWQ2Yl0ge1xuICB3aWR0aDogMjBweDtcbiAgaGVpZ2h0OiAyMHB4O1xuICBvYmplY3QtZml0OiBjb250YWluO1xufS8qKlxuICogU1BEWC1GaWxlQ29weXJpZ2h0VGV4dDogMjAxOSBOZXh0Y2xvdWQgR21iSCBhbmQgTmV4dGNsb3VkIGNvbnRyaWJ1dG9yc1xuICogU1BEWC1MaWNlbnNlLUlkZW50aWZpZXI6IEFHUEwtMy4wLW9yLWxhdGVyXG4gKi9cbi8qKlxuICogU1BEWC1GaWxlQ29weXJpZ2h0VGV4dDogMjAyMSBOZXh0Y2xvdWQgR21iSCBhbmQgTmV4dGNsb3VkIGNvbnRyaWJ1dG9yc1xuICogU1BEWC1MaWNlbnNlLUlkZW50aWZpZXI6IEFHUEwtMy4wLW9yLWxhdGVyXG4gKi9cbi8qXG4qIEVuc3VyZSBwcm9wZXIgYWxpZ25tZW50IG9mIHRoZSB2dWUgbWF0ZXJpYWwgaWNvbnNcbiovXG4ubWF0ZXJpYWwtZGVzaWduLWljb24ge1xuICBkaXNwbGF5OiBmbGV4O1xuICBhbGlnbi1zZWxmOiBjZW50ZXI7XG4gIGp1c3RpZnktc2VsZjogY2VudGVyO1xuICBhbGlnbi1pdGVtczogY2VudGVyO1xuICBqdXN0aWZ5LWNvbnRlbnQ6IGNlbnRlcjtcbn1cbi52LXBvcHBlci0tdGhlbWUtbmMtcG9wb3Zlci05LnYtcG9wcGVyX19wb3BwZXIuYWN0aW9uLWl0ZW1fX3BvcHBlciAudi1wb3BwZXJfX3dyYXBwZXIge1xuICBib3JkZXItcmFkaXVzOiB2YXIoLS1ib3JkZXItcmFkaXVzLWVsZW1lbnQpO1xufVxuLnYtcG9wcGVyLS10aGVtZS1uYy1wb3BvdmVyLTkudi1wb3BwZXJfX3BvcHBlci5hY3Rpb24taXRlbV9fcG9wcGVyIC52LXBvcHBlcl9fd3JhcHBlciAudi1wb3BwZXJfX2lubmVyIHtcbiAgYm9yZGVyLXJhZGl1czogdmFyKC0tYm9yZGVyLXJhZGl1cy1lbGVtZW50KTtcbiAgcGFkZGluZzogNHB4O1xuICBtYXgtaGVpZ2h0OiBjYWxjKDEwMHZoIC0gdmFyKC0taGVhZGVyLWhlaWdodCkpO1xuICBvdmVyZmxvdzogYXV0bztcbn0iXSwic291cmNlUm9vdCI6IiJ9 */</style><style>/**
* SPDX-FileCopyrightText: 2019 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/**
* SPDX-FileCopyrightText: 2021 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/*
* Ensure proper alignment of the vue material icons
*/
._material-design-icon_wpltc_12 {
display: flex;
align-self: center;
justify-self: center;
align-items: center;
justify-content: center;
}
._ncPopover_wpltc_20.v-popper--theme-nc-popover-9, ._ncPopover_wpltc_20.v-popper--theme-nc-popover-9 * {
box-sizing: border-box;
}
._ncPopover_wpltc_20.v-popper--theme-nc-popover-9 .resize-observer {
position: absolute;
top: 0;
/* stylelint-disable-next-line csstools/use-logical */ /* upstream logic */
left: 0;
z-index: -1;
width: 100%;
height: 100%;
border: none;
background-color: transparent;
pointer-events: none;
display: block;
overflow: hidden;
opacity: 0;
}
._ncPopover_wpltc_20.v-popper--theme-nc-popover-9 .resize-observer object {
display: block;
position: absolute;
top: 0;
/* stylelint-disable-next-line csstools/use-logical */ /* upstream logic */
left: 0;
height: 100%;
width: 100%;
overflow: hidden;
pointer-events: none;
z-index: -1;
}
._ncPopover_wpltc_20.v-popper--theme-nc-popover-9.v-popper__popper {
z-index: 100000;
top: 0;
/* stylelint-disable-next-line csstools/use-logical */ /* upstream logic */
left: 0;
display: block !important;
}
._ncPopover_wpltc_20.v-popper--theme-nc-popover-9.v-popper__popper .v-popper__wrapper {
/*
* In theory, "filter: drop-shadow" would look better here with arrow shadow.
* In fact, in results in a blurry popover in Chromium on scaling.
* The hypothesis is that "filter" creates a new composition layer,
* and with GPU acceleration requires the previous layers content to be rasterized.
* In combination with translate3d from floating-vue, it makes Chromium to first render and rasterize the popover
* and then apply scaling, which results in a blurry popover.
*/
box-shadow: 0 1px 10px var(--color-box-shadow);
border-radius: var(--border-radius-element);
}
._ncPopover_wpltc_20.v-popper--theme-nc-popover-9.v-popper__popper .v-popper__inner {
padding: 0;
color: var(--color-main-text);
border-radius: var(--border-radius-element);
overflow: hidden;
background: var(--color-main-background);
}
._ncPopover_wpltc_20.v-popper--theme-nc-popover-9.v-popper__popper .v-popper__arrow-container {
position: absolute;
z-index: 1;
width: 0;
height: 0;
border-style: solid;
border-color: transparent;
border-width: 10px;
}
._ncPopover_wpltc_20.v-popper--theme-nc-popover-9.v-popper__popper[data-popper-placement^=top] .v-popper__arrow-container {
bottom: -9px;
/* stylelint-disable-next-line csstools/use-logical */ /* upstream logic */
border-bottom-width: 0;
/* stylelint-disable-next-line csstools/use-logical */ /* upstream logic */
border-top-color: var(--color-main-background);
}
._ncPopover_wpltc_20.v-popper--theme-nc-popover-9.v-popper__popper[data-popper-placement^=bottom] .v-popper__arrow-container {
top: -9px;
/* stylelint-disable-next-line csstools/use-logical */ /* upstream logic */
border-top-width: 0;
/* stylelint-disable-next-line csstools/use-logical */ /* upstream logic */
border-bottom-color: var(--color-main-background);
}
._ncPopover_wpltc_20.v-popper--theme-nc-popover-9.v-popper__popper[data-popper-placement^=right] .v-popper__arrow-container {
/* stylelint-disable-next-line csstools/use-logical */ /* upstream logic */
left: -9px;
/* stylelint-disable-next-line csstools/use-logical */ /* upstream logic */
border-left-width: 0;
/* stylelint-disable-next-line csstools/use-logical */ /* upstream logic */
border-right-color: var(--color-main-background);
}
._ncPopover_wpltc_20.v-popper--theme-nc-popover-9.v-popper__popper[data-popper-placement^=left] .v-popper__arrow-container {
/* stylelint-disable-next-line csstools/use-logical */ /* upstream logic */
right: -9px;
/* stylelint-disable-next-line csstools/use-logical */ /* upstream logic */
border-right-width: 0;
/* stylelint-disable-next-line csstools/use-logical */ /* upstream logic */
border-left-color: var(--color-main-background);
}
._ncPopover_wpltc_20.v-popper--theme-nc-popover-9.v-popper__popper[aria-hidden=true] {
visibility: hidden;
transition: opacity var(--animation-quick), visibility var(--animation-quick);
opacity: 0;
}
._ncPopover_wpltc_20.v-popper--theme-nc-popover-9.v-popper__popper[aria-hidden=false] {
visibility: visible;
transition: opacity var(--animation-quick);
opacity: 1;
}
/*# sourceMappingURL=data:application/json;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIndlYnBhY2s6Ly8uL25vZGVfbW9kdWxlcy9AbmV4dGNsb3VkL2RpYWxvZ3Mvbm9kZV9tb2R1bGVzL0BuZXh0Y2xvdWQvdnVlL2Rpc3QvYXNzZXRzL05jUG9wb3Zlci1DWjNwTVU2WS5jc3MiXSwibmFtZXMiOltdLCJtYXBwaW5ncyI6IkFBQUE7OztFQUdFO0FBQ0Y7OztFQUdFO0FBQ0Y7O0NBRUM7QUFDRDtFQUNFLGFBQWE7RUFDYixrQkFBa0I7RUFDbEIsb0JBQW9CO0VBQ3BCLG1CQUFtQjtFQUNuQix1QkFBdUI7QUFDekI7QUFDQTtFQUNFLHNCQUFzQjtBQUN4QjtBQUNBO0VBQ0Usa0JBQWtCO0VBQ2xCLE1BQU07RUFDTixxREFBcUQsRUFBRSxtQkFBbUI7RUFDMUUsT0FBTztFQUNQLFdBQVc7RUFDWCxXQUFXO0VBQ1gsWUFBWTtFQUNaLFlBQVk7RUFDWiw2QkFBNkI7RUFDN0Isb0JBQW9CO0VBQ3BCLGNBQWM7RUFDZCxnQkFBZ0I7RUFDaEIsVUFBVTtBQUNaO0FBQ0E7RUFDRSxjQUFjO0VBQ2Qsa0JBQWtCO0VBQ2xCLE1BQU07RUFDTixxREFBcUQsRUFBRSxtQkFBbUI7RUFDMUUsT0FBTztFQUNQLFlBQVk7RUFDWixXQUFXO0VBQ1gsZ0JBQWdCO0VBQ2hCLG9CQUFvQjtFQUNwQixXQUFXO0FBQ2I7QUFDQTtFQUNFLGVBQWU7RUFDZixNQUFNO0VBQ04scURBQXFELEVBQUUsbUJBQW1CO0VBQzFFLE9BQU87RUFDUCx5QkFBeUI7QUFDM0I7QUFDQTtFQUNFOzs7Ozs7O0lBT0U7RUFDRiw4Q0FBOEM7RUFDOUMsMkNBQTJDO0FBQzdDO0FBQ0E7RUFDRSxVQUFVO0VBQ1YsNkJBQTZCO0VBQzdCLDJDQUEyQztFQUMzQyxnQkFBZ0I7RUFDaEIsd0NBQXdDO0FBQzFDO0FBQ0E7RUFDRSxrQkFBa0I7RUFDbEIsVUFBVTtFQUNWLFFBQVE7RUFDUixTQUFTO0VBQ1QsbUJBQW1CO0VBQ25CLHlCQUF5QjtFQUN6QixrQkFBa0I7QUFDcEI7QUFDQTtFQUNFLFlBQVk7RUFDWixxREFBcUQsRUFBRSxtQkFBbUI7RUFDMUUsc0JBQXNCO0VBQ3RCLHFEQUFxRCxFQUFFLG1CQUFtQjtFQUMxRSw4Q0FBOEM7QUFDaEQ7QUFDQTtFQUNFLFNBQVM7RUFDVCxxREFBcUQsRUFBRSxtQkFBbUI7RUFDMUUsbUJBQW1CO0VBQ25CLHFEQUFxRCxFQUFFLG1CQUFtQjtFQUMxRSxpREFBaUQ7QUFDbkQ7QUFDQTtFQUNFLHFEQUFxRCxFQUFFLG1CQUFtQjtFQUMxRSxVQUFVO0VBQ1YscURBQXFELEVBQUUsbUJBQW1CO0VBQzFFLG9CQUFvQjtFQUNwQixxREFBcUQsRUFBRSxtQkFBbUI7RUFDMUUsZ0RBQWdEO0FBQ2xEO0FBQ0E7RUFDRSxxREFBcUQsRUFBRSxtQkFBbUI7RUFDMUUsV0FBVztFQUNYLHFEQUFxRCxFQUFFLG1CQUFtQjtFQUMxRSxxQkFBcUI7RUFDckIscURBQXFELEVBQUUsbUJBQW1CO0VBQzFFLCtDQUErQztBQUNqRDtBQUNBO0VBQ0Usa0JBQWtCO0VBQ2xCLDZFQUE2RTtFQUM3RSxVQUFVO0FBQ1o7QUFDQTtFQUNFLG1CQUFtQjtFQUNuQiwwQ0FBMEM7RUFDMUMsVUFBVTtBQUNaIiwic291cmNlc0NvbnRlbnQiOlsiLyoqXG4gKiBTUERYLUZpbGVDb3B5cmlnaHRUZXh0OiAyMDE5IE5leHRjbG91ZCBHbWJIIGFuZCBOZXh0Y2xvdWQgY29udHJpYnV0b3JzXG4gKiBTUERYLUxpY2Vuc2UtSWRlbnRpZmllcjogQUdQTC0zLjAtb3ItbGF0ZXJcbiAqL1xuLyoqXG4gKiBTUERYLUZpbGVDb3B5cmlnaHRUZXh0OiAyMDIxIE5leHRjbG91ZCBHbWJIIGFuZCBOZXh0Y2xvdWQgY29udHJpYnV0b3JzXG4gKiBTUERYLUxpY2Vuc2UtSWRlbnRpZmllcjogQUdQTC0zLjAtb3ItbGF0ZXJcbiAqL1xuLypcbiogRW5zdXJlIHByb3BlciBhbGlnbm1lbnQgb2YgdGhlIHZ1ZSBtYXRlcmlhbCBpY29uc1xuKi9cbi5fbWF0ZXJpYWwtZGVzaWduLWljb25fd3BsdGNfMTIge1xuICBkaXNwbGF5OiBmbGV4O1xuICBhbGlnbi1zZWxmOiBjZW50ZXI7XG4gIGp1c3RpZnktc2VsZjogY2VudGVyO1xuICBhbGlnbi1pdGVtczogY2VudGVyO1xuICBqdXN0aWZ5LWNvbnRlbnQ6IGNlbnRlcjtcbn1cbi5fbmNQb3BvdmVyX3dwbHRjXzIwLnYtcG9wcGVyLS10aGVtZS1uYy1wb3BvdmVyLTksIC5fbmNQb3BvdmVyX3dwbHRjXzIwLnYtcG9wcGVyLS10aGVtZS1uYy1wb3BvdmVyLTkgKiB7XG4gIGJveC1zaXppbmc6IGJvcmRlci1ib3g7XG59XG4uX25jUG9wb3Zlcl93cGx0Y18yMC52LXBvcHBlci0tdGhlbWUtbmMtcG9wb3Zlci05IC5yZXNpemUtb2JzZXJ2ZXIge1xuICBwb3NpdGlvbjogYWJzb2x1dGU7XG4gIHRvcDogMDtcbiAgLyogc3R5bGVsaW50LWRpc2FibGUtbmV4dC1saW5lIGNzc3Rvb2xzL3VzZS1sb2dpY2FsICovIC8qIHVwc3RyZWFtIGxvZ2ljICovXG4gIGxlZnQ6IDA7XG4gIHotaW5kZXg6IC0xO1xuICB3aWR0aDogMTAwJTtcbiAgaGVpZ2h0OiAxMDAlO1xuICBib3JkZXI6IG5vbmU7XG4gIGJhY2tncm91bmQtY29sb3I6IHRyYW5zcGFyZW50O1xuICBwb2ludGVyLWV2ZW50czogbm9uZTtcbiAgZGlzcGxheTogYmxvY2s7XG4gIG92ZXJmbG93OiBoaWRkZW47XG4gIG9wYWNpdHk6IDA7XG59XG4uX25jUG9wb3Zlcl93cGx0Y18yMC52LXBvcHBlci0tdGhlbWUtbmMtcG9wb3Zlci05IC5yZXNpemUtb2JzZXJ2ZXIgb2JqZWN0IHtcbiAgZGlzcGxheTogYmxvY2s7XG4gIHBvc2l0aW9uOiBhYnNvbHV0ZTtcbiAgdG9wOiAwO1xuICAvKiBzdHlsZWxpbnQtZGlzYWJsZS1uZXh0LWxpbmUgY3NzdG9vbHMvdXNlLWxvZ2ljYWwgKi8gLyogdXBzdHJlYW0gbG9naWMgKi9cbiAgbGVmdDogMDtcbiAgaGVpZ2h0OiAxMDAlO1xuICB3aWR0aDogMTAwJTtcbiAgb3ZlcmZsb3c6IGhpZGRlbjtcbiAgcG9pbnRlci1ldmVudHM6IG5vbmU7XG4gIHotaW5kZXg6IC0xO1xufVxuLl9uY1BvcG92ZXJfd3BsdGNfMjAudi1wb3BwZXItLXRoZW1lLW5jLXBvcG92ZXItOS52LXBvcHBlcl9fcG9wcGVyIHtcbiAgei1pbmRleDogMTAwMDAwO1xuICB0b3A6IDA7XG4gIC8qIHN0eWxlbGludC1kaXNhYmxlLW5leHQtbGluZSBjc3N0b29scy91c2UtbG9naWNhbCAqLyAvKiB1cHN0cmVhbSBsb2dpYyAqL1xuICBsZWZ0OiAwO1xuICBkaXNwbGF5OiBibG9jayAhaW1wb3J0YW50O1xufVxuLl9uY1BvcG92ZXJfd3BsdGNfMjAudi1wb3BwZXItLXRoZW1lLW5jLXBvcG92ZXItOS52LXBvcHBlcl9fcG9wcGVyIC52LXBvcHBlcl9fd3JhcHBlciB7XG4gIC8qXG4gICAqIEluIHRoZW9yeSwgXCJmaWx0ZXI6IGRyb3Atc2hhZG93XCIgd291bGQgbG9vayBiZXR0ZXIgaGVyZSB3aXRoIGFycm93IHNoYWRvdy5cbiAgICogSW4gZmFjdCwgaW4gcmVzdWx0cyBpbiBhIGJsdXJyeSBwb3BvdmVyIGluIENocm9taXVtIG9uIHNjYWxpbmcuXG4gICAqIFRoZSBoeXBvdGhlc2lzIGlzIHRoYXQgXCJmaWx0ZXJcIiBjcmVhdGVzIGEgbmV3IGNvbXBvc2l0aW9uIGxheWVyLFxuICAgKiBhbmQgd2l0aCBHUFUgYWNjZWxlcmF0aW9uIHJlcXVpcmVzIHRoZSBwcmV2aW91cyBsYXllcnMgY29udGVudCB0byBiZSByYXN0ZXJpemVkLlxuICAgKiBJbiBjb21iaW5hdGlvbiB3aXRoIHRyYW5zbGF0ZTNkIGZyb20gZmxvYXRpbmctdnVlLCBpdCBtYWtlcyBDaHJvbWl1bSB0byBmaXJzdCByZW5kZXIgYW5kIHJhc3Rlcml6ZSB0aGUgcG9wb3ZlclxuICAgKiBhbmQgdGhlbiBhcHBseSBzY2FsaW5nLCB3aGljaCByZXN1bHRzIGluIGEgYmx1cnJ5IHBvcG92ZXIuXG4gICAqL1xuICBib3gtc2hhZG93OiAwIDFweCAxMHB4IHZhcigtLWNvbG9yLWJveC1zaGFkb3cpO1xuICBib3JkZXItcmFkaXVzOiB2YXIoLS1ib3JkZXItcmFkaXVzLWVsZW1lbnQpO1xufVxuLl9uY1BvcG92ZXJfd3BsdGNfMjAudi1wb3BwZXItLXRoZW1lLW5jLXBvcG92ZXItOS52LXBvcHBlcl9fcG9wcGVyIC52LXBvcHBlcl9faW5uZXIge1xuICBwYWRkaW5nOiAwO1xuICBjb2xvcjogdmFyKC0tY29sb3ItbWFpbi10ZXh0KTtcbiAgYm9yZGVyLXJhZGl1czogdmFyKC0tYm9yZGVyLXJhZGl1cy1lbGVtZW50KTtcbiAgb3ZlcmZsb3c6IGhpZGRlbjtcbiAgYmFja2dyb3VuZDogdmFyKC0tY29sb3ItbWFpbi1iYWNrZ3JvdW5kKTtcbn1cbi5fbmNQb3BvdmVyX3dwbHRjXzIwLnYtcG9wcGVyLS10aGVtZS1uYy1wb3BvdmVyLTkudi1wb3BwZXJfX3BvcHBlciAudi1wb3BwZXJfX2Fycm93LWNvbnRhaW5lciB7XG4gIHBvc2l0aW9uOiBhYnNvbHV0ZTtcbiAgei1pbmRleDogMTtcbiAgd2lkdGg6IDA7XG4gIGhlaWdodDogMDtcbiAgYm9yZGVyLXN0eWxlOiBzb2xpZDtcbiAgYm9yZGVyLWNvbG9yOiB0cmFuc3BhcmVudDtcbiAgYm9yZGVyLXdpZHRoOiAxMHB4O1xufVxuLl9uY1BvcG92ZXJfd3BsdGNfMjAudi1wb3BwZXItLXRoZW1lLW5jLXBvcG92ZXItOS52LXBvcHBlcl9fcG9wcGVyW2RhdGEtcG9wcGVyLXBsYWNlbWVudF49dG9wXSAudi1wb3BwZXJfX2Fycm93LWNvbnRhaW5lciB7XG4gIGJvdHRvbTogLTlweDtcbiAgLyogc3R5bGVsaW50LWRpc2FibGUtbmV4dC1saW5lIGNzc3Rvb2xzL3VzZS1sb2dpY2FsICovIC8qIHVwc3RyZWFtIGxvZ2ljICovXG4gIGJvcmRlci1ib3R0b20td2lkdGg6IDA7XG4gIC8qIHN0eWxlbGludC1kaXNhYmxlLW5leHQtbGluZSBjc3N0b29scy91c2UtbG9naWNhbCAqLyAvKiB1cHN0cmVhbSBsb2dpYyAqL1xuICBib3JkZXItdG9wLWNvbG9yOiB2YXIoLS1jb2xvci1tYWluLWJhY2tncm91bmQpO1xufVxuLl9uY1BvcG92ZXJfd3BsdGNfMjAudi1wb3BwZXItLXRoZW1lLW5jLXBvcG92ZXItOS52LXBvcHBlcl9fcG9wcGVyW2RhdGEtcG9wcGVyLXBsYWNlbWVudF49Ym90dG9tXSAudi1wb3BwZXJfX2Fycm93LWNvbnRhaW5lciB7XG4gIHRvcDogLTlweDtcbiAgLyogc3R5bGVsaW50LWRpc2FibGUtbmV4dC1saW5lIGNzc3Rvb2xzL3VzZS1sb2dpY2FsICovIC8qIHVwc3RyZWFtIGxvZ2ljICovXG4gIGJvcmRlci10b3Atd2lkdGg6IDA7XG4gIC8qIHN0eWxlbGludC1kaXNhYmxlLW5leHQtbGluZSBjc3N0b29scy91c2UtbG9naWNhbCAqLyAvKiB1cHN0cmVhbSBsb2dpYyAqL1xuICBib3JkZXItYm90dG9tLWNvbG9yOiB2YXIoLS1jb2xvci1tYWluLWJhY2tncm91bmQpO1xufVxuLl9uY1BvcG92ZXJfd3BsdGNfMjAudi1wb3BwZXItLXRoZW1lLW5jLXBvcG92ZXItOS52LXBvcHBlcl9fcG9wcGVyW2RhdGEtcG9wcGVyLXBsYWNlbWVudF49cmlnaHRdIC52LXBvcHBlcl9fYXJyb3ctY29udGFpbmVyIHtcbiAgLyogc3R5bGVsaW50LWRpc2FibGUtbmV4dC1saW5lIGNzc3Rvb2xzL3VzZS1sb2dpY2FsICovIC8qIHVwc3RyZWFtIGxvZ2ljICovXG4gIGxlZnQ6IC05cHg7XG4gIC8qIHN0eWxlbGludC1kaXNhYmxlLW5leHQtbGluZSBjc3N0b29scy91c2UtbG9naWNhbCAqLyAvKiB1cHN0cmVhbSBsb2dpYyAqL1xuICBib3JkZXItbGVmdC13aWR0aDogMDtcbiAgLyogc3R5bGVsaW50LWRpc2FibGUtbmV4dC1saW5lIGNzc3Rvb2xzL3VzZS1sb2dpY2FsICovIC8qIHVwc3RyZWFtIGxvZ2ljICovXG4gIGJvcmRlci1yaWdodC1jb2xvcjogdmFyKC0tY29sb3ItbWFpbi1iYWNrZ3JvdW5kKTtcbn1cbi5fbmNQb3BvdmVyX3dwbHRjXzIwLnYtcG9wcGVyLS10aGVtZS1uYy1wb3BvdmVyLTkudi1wb3BwZXJfX3BvcHBlcltkYXRhLXBvcHBlci1wbGFjZW1lbnRePWxlZnRdIC52LXBvcHBlcl9fYXJyb3ctY29udGFpbmVyIHtcbiAgLyogc3R5bGVsaW50LWRpc2FibGUtbmV4dC1saW5lIGNzc3Rvb2xzL3VzZS1sb2dpY2FsICovIC8qIHVwc3RyZWFtIGxvZ2ljICovXG4gIHJpZ2h0OiAtOXB4O1xuICAvKiBzdHlsZWxpbnQtZGlzYWJsZS1uZXh0LWxpbmUgY3NzdG9vbHMvdXNlLWxvZ2ljYWwgKi8gLyogdXBzdHJlYW0gbG9naWMgKi9cbiAgYm9yZGVyLXJpZ2h0LXdpZHRoOiAwO1xuICAvKiBzdHlsZWxpbnQtZGlzYWJsZS1uZXh0LWxpbmUgY3NzdG9vbHMvdXNlLWxvZ2ljYWwgKi8gLyogdXBzdHJlYW0gbG9naWMgKi9cbiAgYm9yZGVyLWxlZnQtY29sb3I6IHZhcigtLWNvbG9yLW1haW4tYmFja2dyb3VuZCk7XG59XG4uX25jUG9wb3Zlcl93cGx0Y18yMC52LXBvcHBlci0tdGhlbWUtbmMtcG9wb3Zlci05LnYtcG9wcGVyX19wb3BwZXJbYXJpYS1oaWRkZW49dHJ1ZV0ge1xuICB2aXNpYmlsaXR5OiBoaWRkZW47XG4gIHRyYW5zaXRpb246IG9wYWNpdHkgdmFyKC0tYW5pbWF0aW9uLXF1aWNrKSwgdmlzaWJpbGl0eSB2YXIoLS1hbmltYXRpb24tcXVpY2spO1xuICBvcGFjaXR5OiAwO1xufVxuLl9uY1BvcG92ZXJfd3BsdGNfMjAudi1wb3BwZXItLXRoZW1lLW5jLXBvcG92ZXItOS52LXBvcHBlcl9fcG9wcGVyW2FyaWEtaGlkZGVuPWZhbHNlXSB7XG4gIHZpc2liaWxpdHk6IHZpc2libGU7XG4gIHRyYW5zaXRpb246IG9wYWNpdHkgdmFyKC0tYW5pbWF0aW9uLXF1aWNrKTtcbiAgb3BhY2l0eTogMTtcbn0iXSwic291cmNlUm9vdCI6IiJ9 */</style><style>/**
* SPDX-FileCopyrightText: 2019 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/**
* SPDX-FileCopyrightText: 2021 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/*
* Ensure proper alignment of the vue material icons
*/
.material-design-icon[data-v-7e4656f9] {
display: flex;
align-self: center;
justify-self: center;
align-items: center;
justify-content: center;
}
.notecard[data-v-7e4656f9] {
--note-card-icon-size: 20px;
--note-card-padding: calc(2 * var(--default-grid-baseline));
color: var(--color-main-text) !important;
background-color: var(--note-background) !important;
border-inline-start: var(--default-grid-baseline) solid var(--note-theme);
border-radius: var(--border-radius-small);
margin: 1rem 0;
padding: var(--note-card-padding);
display: flex;
flex-direction: row;
gap: var(--note-card-padding);
}
.notecard__heading[data-v-7e4656f9] {
font-size: var(--note-card-icon-size);
font-weight: 600;
}
.notecard__icon[data-v-7e4656f9] {
color: var(--note-theme);
}
.notecard__icon--heading[data-v-7e4656f9] {
font-size: var(--note-card-icon-size);
margin-block: calc((1lh - 1em) / 2) auto;
}
.notecard--success[data-v-7e4656f9] {
--note-background: var(--color-success);
--note-theme: var(--color-success-text);
}
.notecard--info[data-v-7e4656f9] {
--note-background: var(--color-info);
--note-theme: var(--color-info-text);
}
.notecard--error[data-v-7e4656f9] {
--note-background: var(--color-error);
--note-theme: var(--color-error-text);
}
.notecard--warning[data-v-7e4656f9] {
--note-background: var(--color-warning);
--note-theme: var(--color-warning-text);
}
.notecard--legacy[data-v-7e4656f9] {
background-color: color-mix(in srgb, var(--note-background), var(--color-main-background) 80%) !important;
color: var(--color-main-text) !important;
}
/*# sourceMappingURL=data:application/json;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIndlYnBhY2s6Ly8uL25vZGVfbW9kdWxlcy9AbmV4dGNsb3VkL2RpYWxvZ3Mvbm9kZV9tb2R1bGVzL0BuZXh0Y2xvdWQvdnVlL2Rpc3QvYXNzZXRzL05jTm90ZUNhcmQtRFpTdVlYNC0uY3NzIl0sIm5hbWVzIjpbXSwibWFwcGluZ3MiOiJBQUFBOzs7RUFHRTtBQUNGOzs7RUFHRTtBQUNGOztDQUVDO0FBQ0Q7RUFDRSxhQUFhO0VBQ2Isa0JBQWtCO0VBQ2xCLG9CQUFvQjtFQUNwQixtQkFBbUI7RUFDbkIsdUJBQXVCO0FBQ3pCO0FBQ0E7RUFDRSwyQkFBMkI7RUFDM0IsMkRBQTJEO0VBQzNELHdDQUF3QztFQUN4QyxtREFBbUQ7RUFDbkQseUVBQXlFO0VBQ3pFLHlDQUF5QztFQUN6QyxjQUFjO0VBQ2QsaUNBQWlDO0VBQ2pDLGFBQWE7RUFDYixtQkFBbUI7RUFDbkIsNkJBQTZCO0FBQy9CO0FBQ0E7RUFDRSxxQ0FBcUM7RUFDckMsZ0JBQWdCO0FBQ2xCO0FBQ0E7RUFDRSx3QkFBd0I7QUFDMUI7QUFDQTtFQUNFLHFDQUFxQztFQUNyQyx3Q0FBd0M7QUFDMUM7QUFDQTtFQUNFLHVDQUF1QztFQUN2Qyx1Q0FBdUM7QUFDekM7QUFDQTtFQUNFLG9DQUFvQztFQUNwQyxvQ0FBb0M7QUFDdEM7QUFDQTtFQUNFLHFDQUFxQztFQUNyQyxxQ0FBcUM7QUFDdkM7QUFDQTtFQUNFLHVDQUF1QztFQUN2Qyx1Q0FBdUM7QUFDekM7QUFDQTtFQUNFLHlHQUF5RztFQUN6Ryx3Q0FBd0M7QUFDMUMiLCJzb3VyY2VzQ29udGVudCI6WyIvKipcbiAqIFNQRFgtRmlsZUNvcHlyaWdodFRleHQ6IDIwMTkgTmV4dGNsb3VkIEdtYkggYW5kIE5leHRjbG91ZCBjb250cmlidXRvcnNcbiAqIFNQRFgtTGljZW5zZS1JZGVudGlmaWVyOiBBR1BMLTMuMC1vci1sYXRlclxuICovXG4vKipcbiAqIFNQRFgtRmlsZUNvcHlyaWdodFRleHQ6IDIwMjEgTmV4dGNsb3VkIEdtYkggYW5kIE5leHRjbG91ZCBjb250cmlidXRvcnNcbiAqIFNQRFgtTGljZW5zZS1JZGVudGlmaWVyOiBBR1BMLTMuMC1vci1sYXRlclxuICovXG4vKlxuKiBFbnN1cmUgcHJvcGVyIGFsaWdubWVudCBvZiB0aGUgdnVlIG1hdGVyaWFsIGljb25zXG4qL1xuLm1hdGVyaWFsLWRlc2lnbi1pY29uW2RhdGEtdi03ZTQ2NTZmOV0ge1xuICBkaXNwbGF5OiBmbGV4O1xuICBhbGlnbi1zZWxmOiBjZW50ZXI7XG4gIGp1c3RpZnktc2VsZjogY2VudGVyO1xuICBhbGlnbi1pdGVtczogY2VudGVyO1xuICBqdXN0aWZ5LWNvbnRlbnQ6IGNlbnRlcjtcbn1cbi5ub3RlY2FyZFtkYXRhLXYtN2U0NjU2ZjldIHtcbiAgLS1ub3RlLWNhcmQtaWNvbi1zaXplOiAyMHB4O1xuICAtLW5vdGUtY2FyZC1wYWRkaW5nOiBjYWxjKDIgKiB2YXIoLS1kZWZhdWx0LWdyaWQtYmFzZWxpbmUpKTtcbiAgY29sb3I6IHZhcigtLWNvbG9yLW1haW4tdGV4dCkgIWltcG9ydGFudDtcbiAgYmFja2dyb3VuZC1jb2xvcjogdmFyKC0tbm90ZS1iYWNrZ3JvdW5kKSAhaW1wb3J0YW50O1xuICBib3JkZXItaW5saW5lLXN0YXJ0OiB2YXIoLS1kZWZhdWx0LWdyaWQtYmFzZWxpbmUpIHNvbGlkIHZhcigtLW5vdGUtdGhlbWUpO1xuICBib3JkZXItcmFkaXVzOiB2YXIoLS1ib3JkZXItcmFkaXVzLXNtYWxsKTtcbiAgbWFyZ2luOiAxcmVtIDA7XG4gIHBhZGRpbmc6IHZhcigtLW5vdGUtY2FyZC1wYWRkaW5nKTtcbiAgZGlzcGxheTogZmxleDtcbiAgZmxleC1kaXJlY3Rpb246IHJvdztcbiAgZ2FwOiB2YXIoLS1ub3RlLWNhcmQtcGFkZGluZyk7XG59XG4ubm90ZWNhcmRfX2hlYWRpbmdbZGF0YS12LTdlNDY1NmY5XSB7XG4gIGZvbnQtc2l6ZTogdmFyKC0tbm90ZS1jYXJkLWljb24tc2l6ZSk7XG4gIGZvbnQtd2VpZ2h0OiA2MDA7XG59XG4ubm90ZWNhcmRfX2ljb25bZGF0YS12LTdlNDY1NmY5XSB7XG4gIGNvbG9yOiB2YXIoLS1ub3RlLXRoZW1lKTtcbn1cbi5ub3RlY2FyZF9faWNvbi0taGVhZGluZ1tkYXRhLXYtN2U0NjU2ZjldIHtcbiAgZm9udC1zaXplOiB2YXIoLS1ub3RlLWNhcmQtaWNvbi1zaXplKTtcbiAgbWFyZ2luLWJsb2NrOiBjYWxjKCgxbGggLSAxZW0pIC8gMikgYXV0bztcbn1cbi5ub3RlY2FyZC0tc3VjY2Vzc1tkYXRhLXYtN2U0NjU2ZjldIHtcbiAgLS1ub3RlLWJhY2tncm91bmQ6IHZhcigtLWNvbG9yLXN1Y2Nlc3MpO1xuICAtLW5vdGUtdGhlbWU6IHZhcigtLWNvbG9yLXN1Y2Nlc3MtdGV4dCk7XG59XG4ubm90ZWNhcmQtLWluZm9bZGF0YS12LTdlNDY1NmY5XSB7XG4gIC0tbm90ZS1iYWNrZ3JvdW5kOiB2YXIoLS1jb2xvci1pbmZvKTtcbiAgLS1ub3RlLXRoZW1lOiB2YXIoLS1jb2xvci1pbmZvLXRleHQpO1xufVxuLm5vdGVjYXJkLS1lcnJvcltkYXRhLXYtN2U0NjU2ZjldIHtcbiAgLS1ub3RlLWJhY2tncm91bmQ6IHZhcigtLWNvbG9yLWVycm9yKTtcbiAgLS1ub3RlLXRoZW1lOiB2YXIoLS1jb2xvci1lcnJvci10ZXh0KTtcbn1cbi5ub3RlY2FyZC0td2FybmluZ1tkYXRhLXYtN2U0NjU2ZjldIHtcbiAgLS1ub3RlLWJhY2tncm91bmQ6IHZhcigtLWNvbG9yLXdhcm5pbmcpO1xuICAtLW5vdGUtdGhlbWU6IHZhcigtLWNvbG9yLXdhcm5pbmctdGV4dCk7XG59XG4ubm90ZWNhcmQtLWxlZ2FjeVtkYXRhLXYtN2U0NjU2ZjldIHtcbiAgYmFja2dyb3VuZC1jb2xvcjogY29sb3ItbWl4KGluIHNyZ2IsIHZhcigtLW5vdGUtYmFja2dyb3VuZCksIHZhcigtLWNvbG9yLW1haW4tYmFja2dyb3VuZCkgODAlKSAhaW1wb3J0YW50O1xuICBjb2xvcjogdmFyKC0tY29sb3ItbWFpbi10ZXh0KSAhaW1wb3J0YW50O1xufSJdLCJzb3VyY2VSb290IjoiIn0= */</style><style>/**
* SPDX-FileCopyrightText: 2019 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/**
* SPDX-FileCopyrightText: 2021 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/*
* Ensure proper alignment of the vue material icons
*/
.material-design-icon {
display: flex;
align-self: center;
justify-self: center;
align-items: center;
justify-content: center;
}

/** When having the small dialog style we override the modal styling so dialogs look more dialog like */
@media only screen and (max-width: 512px) {
.dialog__modal .modal-wrapper--small .modal-container {
width: fit-content;
height: unset;
max-height: 90%;
position: relative;
top: unset;
border-radius: var(--border-radius-large);
}
}/**
* SPDX-FileCopyrightText: 2019 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/**
* SPDX-FileCopyrightText: 2021 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/*
* Ensure proper alignment of the vue material icons
*/
.material-design-icon[data-v-66c29e13] {
display: flex;
align-self: center;
justify-self: center;
align-items: center;
justify-content: center;
}
.dialog[data-v-66c29e13] {
height: 100%;
width: 100%;
display: flex;
flex-direction: column;
justify-content: space-between;
overflow: hidden;
}
.dialog__modal[data-v-66c29e13] .modal-wrapper .modal-container {
display: flex !important;
padding-block: 4px 0;
padding-inline: 12px 0;
}
.dialog__modal[data-v-66c29e13] .modal-wrapper .modal-container__content {
display: flex;
flex-direction: column;
overflow: hidden;
}
.dialog__wrapper[data-v-66c29e13] {
display: flex;
flex-direction: row;
flex: 1;
min-height: 0;
overflow: hidden;
}
.dialog__wrapper--collapsed[data-v-66c29e13] {
flex-direction: column;
}
.dialog__navigation[data-v-66c29e13] {
display: flex;
flex-shrink: 0;
}
.dialog__wrapper:not(.dialog__wrapper--collapsed) .dialog__navigation[data-v-66c29e13] {
flex-direction: column;
overflow: hidden auto;
height: 100%;
min-width: 200px;
margin-inline-end: 20px;
}
.dialog__wrapper.dialog__wrapper--collapsed .dialog__navigation[data-v-66c29e13] {
flex-direction: row;
justify-content: space-between;
overflow: auto hidden;
width: 100%;
min-width: 100%;
}
.dialog__name[data-v-66c29e13] {
font-size: 21px;
text-align: center;
height: fit-content;
min-height: var(--default-clickable-area);
line-height: var(--default-clickable-area);
overflow-wrap: break-word;
margin-block: 0 12px;
}
.dialog__content[data-v-66c29e13] {
flex: 1;
min-height: 0;
overflow: auto;
padding-inline-end: 12px;
}
.dialog__text[data-v-66c29e13] {
padding-block-end: 6px;
}
.dialog__actions[data-v-66c29e13] {
box-sizing: border-box;
display: flex;
gap: 6px;
align-content: center;
justify-content: end;
width: 100%;
max-width: 100%;
padding-inline: 0 12px;
margin-inline: 0;
margin-block: 0;
}
.dialog__actions[data-v-66c29e13]:not(:empty) {
margin-block: 6px 12px;
}
@media only screen and (max-width: 512px) {
.dialog__name[data-v-66c29e13] {
text-align: start;
margin-inline-end: var(--default-clickable-area);
}
}
/*# sourceMappingURL=data:application/json;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIndlYnBhY2s6Ly8uL25vZGVfbW9kdWxlcy9AbmV4dGNsb3VkL3Z1ZS9kaXN0L2Fzc2V0cy9OY0RpYWxvZy1DT3VGYjQ3ay5jc3MiXSwibmFtZXMiOltdLCJtYXBwaW5ncyI6IkFBQUE7OztFQUdFO0FBQ0Y7OztFQUdFO0FBQ0Y7O0NBRUM7QUFDRDtFQUNFLGFBQWE7RUFDYixrQkFBa0I7RUFDbEIsb0JBQW9CO0VBQ3BCLG1CQUFtQjtFQUNuQix1QkFBdUI7QUFDekI7O0FBRUEsdUdBQXVHO0FBQ3ZHO0FBQ0E7SUFDSSxrQkFBa0I7SUFDbEIsYUFBYTtJQUNiLGVBQWU7SUFDZixrQkFBa0I7SUFDbEIsVUFBVTtJQUNWLHlDQUF5QztBQUM3QztBQUNBLENBQUM7OztFQUdDO0FBQ0Y7OztFQUdFO0FBQ0Y7O0NBRUM7QUFDRDtFQUNFLGFBQWE7RUFDYixrQkFBa0I7RUFDbEIsb0JBQW9CO0VBQ3BCLG1CQUFtQjtFQUNuQix1QkFBdUI7QUFDekI7QUFDQTtFQUNFLFlBQVk7RUFDWixXQUFXO0VBQ1gsYUFBYTtFQUNiLHNCQUFzQjtFQUN0Qiw4QkFBOEI7RUFDOUIsZ0JBQWdCO0FBQ2xCO0FBQ0E7RUFDRSx3QkFBd0I7RUFDeEIsb0JBQW9CO0VBQ3BCLHNCQUFzQjtBQUN4QjtBQUNBO0VBQ0UsYUFBYTtFQUNiLHNCQUFzQjtFQUN0QixnQkFBZ0I7QUFDbEI7QUFDQTtFQUNFLGFBQWE7RUFDYixtQkFBbUI7RUFDbkIsT0FBTztFQUNQLGFBQWE7RUFDYixnQkFBZ0I7QUFDbEI7QUFDQTtFQUNFLHNCQUFzQjtBQUN4QjtBQUNBO0VBQ0UsYUFBYTtFQUNiLGNBQWM7QUFDaEI7QUFDQTtFQUNFLHNCQUFzQjtFQUN0QixxQkFBcUI7RUFDckIsWUFBWTtFQUNaLGdCQUFnQjtFQUNoQix1QkFBdUI7QUFDekI7QUFDQTtFQUNFLG1CQUFtQjtFQUNuQiw4QkFBOEI7RUFDOUIscUJBQXFCO0VBQ3JCLFdBQVc7RUFDWCxlQUFlO0FBQ2pCO0FBQ0E7RUFDRSxlQUFlO0VBQ2Ysa0JBQWtCO0VBQ2xCLG1CQUFtQjtFQUNuQix5Q0FBeUM7RUFDekMsMENBQTBDO0VBQzFDLHlCQUF5QjtFQUN6QixvQkFBb0I7QUFDdEI7QUFDQTtFQUNFLE9BQU87RUFDUCxhQUFhO0VBQ2IsY0FBYztFQUNkLHdCQUF3QjtBQUMxQjtBQUNBO0VBQ0Usc0JBQXNCO0FBQ3hCO0FBQ0E7RUFDRSxzQkFBc0I7RUFDdEIsYUFBYTtFQUNiLFFBQVE7RUFDUixxQkFBcUI7RUFDckIsb0JBQW9CO0VBQ3BCLFdBQVc7RUFDWCxlQUFlO0VBQ2Ysc0JBQXNCO0VBQ3RCLGdCQUFnQjtFQUNoQixlQUFlO0FBQ2pCO0FBQ0E7RUFDRSxzQkFBc0I7QUFDeEI7QUFDQTtBQUNBO0lBQ0ksaUJBQWlCO0lBQ2pCLGdEQUFnRDtBQUNwRDtBQUNBIiwic291cmNlc0NvbnRlbnQiOlsiLyoqXG4gKiBTUERYLUZpbGVDb3B5cmlnaHRUZXh0OiAyMDE5IE5leHRjbG91ZCBHbWJIIGFuZCBOZXh0Y2xvdWQgY29udHJpYnV0b3JzXG4gKiBTUERYLUxpY2Vuc2UtSWRlbnRpZmllcjogQUdQTC0zLjAtb3ItbGF0ZXJcbiAqL1xuLyoqXG4gKiBTUERYLUZpbGVDb3B5cmlnaHRUZXh0OiAyMDIxIE5leHRjbG91ZCBHbWJIIGFuZCBOZXh0Y2xvdWQgY29udHJpYnV0b3JzXG4gKiBTUERYLUxpY2Vuc2UtSWRlbnRpZmllcjogQUdQTC0zLjAtb3ItbGF0ZXJcbiAqL1xuLypcbiogRW5zdXJlIHByb3BlciBhbGlnbm1lbnQgb2YgdGhlIHZ1ZSBtYXRlcmlhbCBpY29uc1xuKi9cbi5tYXRlcmlhbC1kZXNpZ24taWNvbiB7XG4gIGRpc3BsYXk6IGZsZXg7XG4gIGFsaWduLXNlbGY6IGNlbnRlcjtcbiAganVzdGlmeS1zZWxmOiBjZW50ZXI7XG4gIGFsaWduLWl0ZW1zOiBjZW50ZXI7XG4gIGp1c3RpZnktY29udGVudDogY2VudGVyO1xufVxuXG4vKiogV2hlbiBoYXZpbmcgdGhlIHNtYWxsIGRpYWxvZyBzdHlsZSB3ZSBvdmVycmlkZSB0aGUgbW9kYWwgc3R5bGluZyBzbyBkaWFsb2dzIGxvb2sgbW9yZSBkaWFsb2cgbGlrZSAqL1xuQG1lZGlhIG9ubHkgc2NyZWVuIGFuZCAobWF4LXdpZHRoOiA1MTJweCkge1xuLmRpYWxvZ19fbW9kYWwgLm1vZGFsLXdyYXBwZXItLXNtYWxsIC5tb2RhbC1jb250YWluZXIge1xuICAgIHdpZHRoOiBmaXQtY29udGVudDtcbiAgICBoZWlnaHQ6IHVuc2V0O1xuICAgIG1heC1oZWlnaHQ6IDkwJTtcbiAgICBwb3NpdGlvbjogcmVsYXRpdmU7XG4gICAgdG9wOiB1bnNldDtcbiAgICBib3JkZXItcmFkaXVzOiB2YXIoLS1ib3JkZXItcmFkaXVzLWxhcmdlKTtcbn1cbn0vKipcbiAqIFNQRFgtRmlsZUNvcHlyaWdodFRleHQ6IDIwMTkgTmV4dGNsb3VkIEdtYkggYW5kIE5leHRjbG91ZCBjb250cmlidXRvcnNcbiAqIFNQRFgtTGljZW5zZS1JZGVudGlmaWVyOiBBR1BMLTMuMC1vci1sYXRlclxuICovXG4vKipcbiAqIFNQRFgtRmlsZUNvcHlyaWdodFRleHQ6IDIwMjEgTmV4dGNsb3VkIEdtYkggYW5kIE5leHRjbG91ZCBjb250cmlidXRvcnNcbiAqIFNQRFgtTGljZW5zZS1JZGVudGlmaWVyOiBBR1BMLTMuMC1vci1sYXRlclxuICovXG4vKlxuKiBFbnN1cmUgcHJvcGVyIGFsaWdubWVudCBvZiB0aGUgdnVlIG1hdGVyaWFsIGljb25zXG4qL1xuLm1hdGVyaWFsLWRlc2lnbi1pY29uW2RhdGEtdi02NmMyOWUxM10ge1xuICBkaXNwbGF5OiBmbGV4O1xuICBhbGlnbi1zZWxmOiBjZW50ZXI7XG4gIGp1c3RpZnktc2VsZjogY2VudGVyO1xuICBhbGlnbi1pdGVtczogY2VudGVyO1xuICBqdXN0aWZ5LWNvbnRlbnQ6IGNlbnRlcjtcbn1cbi5kaWFsb2dbZGF0YS12LTY2YzI5ZTEzXSB7XG4gIGhlaWdodDogMTAwJTtcbiAgd2lkdGg6IDEwMCU7XG4gIGRpc3BsYXk6IGZsZXg7XG4gIGZsZXgtZGlyZWN0aW9uOiBjb2x1bW47XG4gIGp1c3RpZnktY29udGVudDogc3BhY2UtYmV0d2VlbjtcbiAgb3ZlcmZsb3c6IGhpZGRlbjtcbn1cbi5kaWFsb2dfX21vZGFsW2RhdGEtdi02NmMyOWUxM10gLm1vZGFsLXdyYXBwZXIgLm1vZGFsLWNvbnRhaW5lciB7XG4gIGRpc3BsYXk6IGZsZXggIWltcG9ydGFudDtcbiAgcGFkZGluZy1ibG9jazogNHB4IDA7XG4gIHBhZGRpbmctaW5saW5lOiAxMnB4IDA7XG59XG4uZGlhbG9nX19tb2RhbFtkYXRhLXYtNjZjMjllMTNdIC5tb2RhbC13cmFwcGVyIC5tb2RhbC1jb250YWluZXJfX2NvbnRlbnQge1xuICBkaXNwbGF5OiBmbGV4O1xuICBmbGV4LWRpcmVjdGlvbjogY29sdW1uO1xuICBvdmVyZmxvdzogaGlkZGVuO1xufVxuLmRpYWxvZ19fd3JhcHBlcltkYXRhLXYtNjZjMjllMTNdIHtcbiAgZGlzcGxheTogZmxleDtcbiAgZmxleC1kaXJlY3Rpb246IHJvdztcbiAgZmxleDogMTtcbiAgbWluLWhlaWdodDogMDtcbiAgb3ZlcmZsb3c6IGhpZGRlbjtcbn1cbi5kaWFsb2dfX3dyYXBwZXItLWNvbGxhcHNlZFtkYXRhLXYtNjZjMjllMTNdIHtcbiAgZmxleC1kaXJlY3Rpb246IGNvbHVtbjtcbn1cbi5kaWFsb2dfX25hdmlnYXRpb25bZGF0YS12LTY2YzI5ZTEzXSB7XG4gIGRpc3BsYXk6IGZsZXg7XG4gIGZsZXgtc2hyaW5rOiAwO1xufVxuLmRpYWxvZ19fd3JhcHBlcjpub3QoLmRpYWxvZ19fd3JhcHBlci0tY29sbGFwc2VkKSAuZGlhbG9nX19uYXZpZ2F0aW9uW2RhdGEtdi02NmMyOWUxM10ge1xuICBmbGV4LWRpcmVjdGlvbjogY29sdW1uO1xuICBvdmVyZmxvdzogaGlkZGVuIGF1dG87XG4gIGhlaWdodDogMTAwJTtcbiAgbWluLXdpZHRoOiAyMDBweDtcbiAgbWFyZ2luLWlubGluZS1lbmQ6IDIwcHg7XG59XG4uZGlhbG9nX193cmFwcGVyLmRpYWxvZ19fd3JhcHBlci0tY29sbGFwc2VkIC5kaWFsb2dfX25hdmlnYXRpb25bZGF0YS12LTY2YzI5ZTEzXSB7XG4gIGZsZXgtZGlyZWN0aW9uOiByb3c7XG4gIGp1c3RpZnktY29udGVudDogc3BhY2UtYmV0d2VlbjtcbiAgb3ZlcmZsb3c6IGF1dG8gaGlkZGVuO1xuICB3aWR0aDogMTAwJTtcbiAgbWluLXdpZHRoOiAxMDAlO1xufVxuLmRpYWxvZ19fbmFtZVtkYXRhLXYtNjZjMjllMTNdIHtcbiAgZm9udC1zaXplOiAyMXB4O1xuICB0ZXh0LWFsaWduOiBjZW50ZXI7XG4gIGhlaWdodDogZml0LWNvbnRlbnQ7XG4gIG1pbi1oZWlnaHQ6IHZhcigtLWRlZmF1bHQtY2xpY2thYmxlLWFyZWEpO1xuICBsaW5lLWhlaWdodDogdmFyKC0tZGVmYXVsdC1jbGlja2FibGUtYXJlYSk7XG4gIG92ZXJmbG93LXdyYXA6IGJyZWFrLXdvcmQ7XG4gIG1hcmdpbi1ibG9jazogMCAxMnB4O1xufVxuLmRpYWxvZ19fY29udGVudFtkYXRhLXYtNjZjMjllMTNdIHtcbiAgZmxleDogMTtcbiAgbWluLWhlaWdodDogMDtcbiAgb3ZlcmZsb3c6IGF1dG87XG4gIHBhZGRpbmctaW5saW5lLWVuZDogMTJweDtcbn1cbi5kaWFsb2dfX3RleHRbZGF0YS12LTY2YzI5ZTEzXSB7XG4gIHBhZGRpbmctYmxvY2stZW5kOiA2cHg7XG59XG4uZGlhbG9nX19hY3Rpb25zW2RhdGEtdi02NmMyOWUxM10ge1xuICBib3gtc2l6aW5nOiBib3JkZXItYm94O1xuICBkaXNwbGF5OiBmbGV4O1xuICBnYXA6IDZweDtcbiAgYWxpZ24tY29udGVudDogY2VudGVyO1xuICBqdXN0aWZ5LWNvbnRlbnQ6IGVuZDtcbiAgd2lkdGg6IDEwMCU7XG4gIG1heC13aWR0aDogMTAwJTtcbiAgcGFkZGluZy1pbmxpbmU6IDAgMTJweDtcbiAgbWFyZ2luLWlubGluZTogMDtcbiAgbWFyZ2luLWJsb2NrOiAwO1xufVxuLmRpYWxvZ19fYWN0aW9uc1tkYXRhLXYtNjZjMjllMTNdOm5vdCg6ZW1wdHkpIHtcbiAgbWFyZ2luLWJsb2NrOiA2cHggMTJweDtcbn1cbkBtZWRpYSBvbmx5IHNjcmVlbiBhbmQgKG1heC13aWR0aDogNTEycHgpIHtcbi5kaWFsb2dfX25hbWVbZGF0YS12LTY2YzI5ZTEzXSB7XG4gICAgdGV4dC1hbGlnbjogc3RhcnQ7XG4gICAgbWFyZ2luLWlubGluZS1lbmQ6IHZhcigtLWRlZmF1bHQtY2xpY2thYmxlLWFyZWEpO1xufVxufSJdLCJzb3VyY2VSb290IjoiIn0= */</style><style>/**
* SPDX-FileCopyrightText: 2019 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/**
* SPDX-FileCopyrightText: 2021 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/*
* Ensure proper alignment of the vue material icons
*/
.material-design-icon[data-v-8a49b234] {
display: flex;
align-self: center;
justify-self: center;
align-items: center;
justify-content: center;
}
.button-vue[data-v-8a49b234] {
--button-size: var(--default-clickable-area);
--button-inner-size: calc(var(--button-size) - 4px);
--button-radius: var(--border-radius-element, calc(var(--button-size) / 2));
--button-padding-default: clamp(var(--default-grid-baseline), var(--button-radius), calc(var(--default-grid-baseline) * 4));
--button-padding: var(--default-grid-baseline) var(--button-padding-default);
color: var(--color-primary-element-light-text);
background-color: var(--color-primary-element-light);
border: 1px solid var(--color-primary-element-light-hover);
border-bottom-width: 2px;
border-radius: var(--button-radius);
box-sizing: border-box;
position: relative;
width: fit-content;
overflow: hidden;
padding-block: 1px 0;
padding-inline: var(--button-padding);
min-height: var(--button-size);
min-width: var(--button-size);
display: flex;
align-items: center;
justify-content: center;
transition-property: color, border-color, background-color;
transition-duration: 0.1s;
transition-timing-function: linear;
cursor: pointer;
font-size: var(--default-font-size);
font-weight: bold;
}
.button-vue--size-small[data-v-8a49b234] {
--button-size: var(--clickable-area-small, 24px);
--button-radius: var(--border-radius);
}
.button-vue--size-large[data-v-8a49b234] {
--button-size: var(--clickable-area-large, 48px);
}
.button-vue[data-v-8a49b234], .button-vue[data-v-8a49b234] * {
cursor: pointer;
}
.button-vue[data-v-8a49b234]:focus {
outline: none;
}
.button-vue[data-v-8a49b234]:disabled {
cursor: default;
opacity: 0.5;
filter: saturate(0.7);
}
.button-vue[data-v-8a49b234]:disabled * {
cursor: default;
}
.button-vue[data-v-8a49b234]:hover:not(:disabled) {
background-color: var(--color-primary-element-light-hover);
}
.button-vue[data-v-8a49b234]:active {
background-color: var(--color-primary-element-light);
}
.button-vue__wrapper[data-v-8a49b234] {
display: inline-flex;
align-items: center;
justify-content: center;
width: 100%;
}
.button-vue--end .button-vue__wrapper[data-v-8a49b234] {
justify-content: end;
}
.button-vue--start .button-vue__wrapper[data-v-8a49b234] {
justify-content: start;
}
.button-vue--reverse .button-vue__wrapper[data-v-8a49b234] {
flex-direction: row-reverse;
}
.button-vue--reverse.button-vue--icon-and-text[data-v-8a49b234] {
--button-padding: var(--button-padding-default) var(--default-grid-baseline);
}
.button-vue__icon[data-v-8a49b234] {
--default-clickable-area: var(--button-inner-size);
height: var(--button-inner-size);
width: var(--button-inner-size);
min-height: var(--button-inner-size);
min-width: var(--button-inner-size);
display: flex;
justify-content: center;
align-items: center;
}
.button-vue--size-small .button-vue__icon[data-v-8a49b234] > * {
max-height: 16px;
max-width: 16px;
}
.button-vue--size-small .button-vue__icon[data-v-8a49b234] svg {
height: 16px;
width: 16px;
}
.button-vue__text[data-v-8a49b234] {
font-weight: bold;
margin-bottom: 1px;
padding: 2px 0;
white-space: nowrap;
text-overflow: ellipsis;
overflow: hidden;
}
.button-vue--icon-only[data-v-8a49b234] {
--button-padding: clamp(var(--default-grid-baseline), var(--button-radius), calc(var(--default-grid-baseline) * 4));
line-height: 1;
width: var(--button-size) !important;
}
.button-vue--text-only[data-v-8a49b234] {
--button-padding: var(--button-padding-default);
}
.button-vue--text-only .button-vue__text[data-v-8a49b234] {
margin-inline: 4px;
}
.button-vue--wide[data-v-8a49b234] {
width: 100%;
}
.button-vue[data-v-8a49b234]:focus-visible {
outline: 2px solid var(--color-main-text) !important;
box-shadow: 0 0 0 4px var(--color-main-background) !important;
}
.button-vue:focus-visible.button-vue--vue-tertiary-on-primary[data-v-8a49b234] {
outline: 2px solid var(--color-primary-element-text);
border-radius: var(--border-radius-element, var(--border-radius));
background-color: transparent;
}
.button-vue--vue-primary[data-v-8a49b234] {
background-color: var(--color-primary-element);
border-color: var(--color-primary-element-hover);
color: var(--color-primary-element-text);
}
.button-vue--vue-primary[data-v-8a49b234]:hover:not(:disabled) {
background-color: var(--color-primary-element-hover);
}
.button-vue--vue-primary[data-v-8a49b234]:active {
background-color: var(--color-primary-element);
}
.button-vue--vue-secondary[data-v-8a49b234] {
background-color: var(--color-primary-element-light);
border-color: var(--color-primary-element-light-hover);
color: var(--color-primary-element-light-text);
}
.button-vue--vue-secondary[data-v-8a49b234]:hover:not(:disabled) {
color: var(--color-primary-element-light-text);
background-color: var(--color-primary-element-light-hover);
}
.button-vue--tertiary[data-v-8a49b234], .button-vue--vue-tertiary[data-v-8a49b234] {
background-color: transparent;
border-color: transparent;
color: var(--color-main-text);
}
.button-vue--tertiary[data-v-8a49b234]:hover:not(:disabled), .button-vue--vue-tertiary[data-v-8a49b234]:hover:not(:disabled) {
background-color: var(--color-background-hover);
}
.button-vue--vue-tertiary-no-background[data-v-8a49b234]:hover:not(:disabled) {
background-color: transparent;
}
.button-vue--vue-tertiary-on-primary[data-v-8a49b234] {
color: var(--color-primary-element-text);
}
.button-vue--vue-tertiary-on-primary[data-v-8a49b234]:hover:not(:disabled) {
background-color: transparent;
}
.button-vue--vue-success[data-v-8a49b234] {
background-color: var(--color-success);
border-color: var(--color-success-hover);
color: var(--color-success-text);
}
.button-vue--vue-success[data-v-8a49b234]:hover:not(:disabled) {
background-color: var(--color-success-hover);
}
.button-vue--vue-success[data-v-8a49b234]:active {
background-color: var(--color-success);
}
.button-vue--vue-warning[data-v-8a49b234] {
background-color: var(--color-warning);
border-color: var(--color-warning-hover);
color: var(--color-warning-text);
}
.button-vue--vue-warning[data-v-8a49b234]:hover:not(:disabled) {
background-color: var(--color-warning-hover);
}
.button-vue--vue-warning[data-v-8a49b234]:active {
background-color: var(--color-warning);
}
.button-vue--vue-error[data-v-8a49b234] {
background-color: var(--color-error);
border-color: var(--color-error-hover);
color: var(--color-error-text);
}
.button-vue--vue-error[data-v-8a49b234]:hover:not(:disabled) {
background-color: var(--color-error-hover);
}
.button-vue--vue-error[data-v-8a49b234]:active {
background-color: var(--color-error);
}
.button-vue--legacy[data-v-8a49b234] {
--button-inner-size: var(--button-size);
border: none;
padding-block: 0;
}
.button-vue--legacy.button-vue--vue-error[data-v-8a49b234], .button-vue--legacy.button-vue--vue-success[data-v-8a49b234], .button-vue--legacy.button-vue--vue-warning[data-v-8a49b234] {
color: white;
}
/*# sourceMappingURL=data:application/json;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIndlYnBhY2s6Ly8uL25vZGVfbW9kdWxlcy9AbmV4dGNsb3VkL3Z1ZS9kaXN0L2Fzc2V0cy9OY0J1dHRvbi1uLUtJOEJxYi5jc3MiXSwibmFtZXMiOltdLCJtYXBwaW5ncyI6IkFBQUE7OztFQUdFO0FBQ0Y7OztFQUdFO0FBQ0Y7O0NBRUM7QUFDRDtFQUNFLGFBQWE7RUFDYixrQkFBa0I7RUFDbEIsb0JBQW9CO0VBQ3BCLG1CQUFtQjtFQUNuQix1QkFBdUI7QUFDekI7QUFDQTtFQUNFLDRDQUE0QztFQUM1QyxtREFBbUQ7RUFDbkQsMkVBQTJFO0VBQzNFLDJIQUEySDtFQUMzSCw0RUFBNEU7RUFDNUUsOENBQThDO0VBQzlDLG9EQUFvRDtFQUNwRCwwREFBMEQ7RUFDMUQsd0JBQXdCO0VBQ3hCLG1DQUFtQztFQUNuQyxzQkFBc0I7RUFDdEIsa0JBQWtCO0VBQ2xCLGtCQUFrQjtFQUNsQixnQkFBZ0I7RUFDaEIsb0JBQW9CO0VBQ3BCLHFDQUFxQztFQUNyQyw4QkFBOEI7RUFDOUIsNkJBQTZCO0VBQzdCLGFBQWE7RUFDYixtQkFBbUI7RUFDbkIsdUJBQXVCO0VBQ3ZCLDBEQUEwRDtFQUMxRCx5QkFBeUI7RUFDekIsa0NBQWtDO0VBQ2xDLGVBQWU7RUFDZixtQ0FBbUM7RUFDbkMsaUJBQWlCO0FBQ25CO0FBQ0E7RUFDRSxnREFBZ0Q7RUFDaEQscUNBQXFDO0FBQ3ZDO0FBQ0E7RUFDRSxnREFBZ0Q7QUFDbEQ7QUFDQTtFQUNFLGVBQWU7QUFDakI7QUFDQTtFQUNFLGFBQWE7QUFDZjtBQUNBO0VBQ0UsZUFBZTtFQUNmLFlBQVk7RUFDWixxQkFBcUI7QUFDdkI7QUFDQTtFQUNFLGVBQWU7QUFDakI7QUFDQTtFQUNFLDBEQUEwRDtBQUM1RDtBQUNBO0VBQ0Usb0RBQW9EO0FBQ3REO0FBQ0E7RUFDRSxvQkFBb0I7RUFDcEIsbUJBQW1CO0VBQ25CLHVCQUF1QjtFQUN2QixXQUFXO0FBQ2I7QUFDQTtFQUNFLG9CQUFvQjtBQUN0QjtBQUNBO0VBQ0Usc0JBQXNCO0FBQ3hCO0FBQ0E7RUFDRSwyQkFBMkI7QUFDN0I7QUFDQTtFQUNFLDRFQUE0RTtBQUM5RTtBQUNBO0VBQ0Usa0RBQWtEO0VBQ2xELGdDQUFnQztFQUNoQywrQkFBK0I7RUFDL0Isb0NBQW9DO0VBQ3BDLG1DQUFtQztFQUNuQyxhQUFhO0VBQ2IsdUJBQXVCO0VBQ3ZCLG1CQUFtQjtBQUNyQjtBQUNBO0VBQ0UsZ0JBQWdCO0VBQ2hCLGVBQWU7QUFDakI7QUFDQTtFQUNFLFlBQVk7RUFDWixXQUFXO0FBQ2I7QUFDQTtFQUNFLGlCQUFpQjtFQUNqQixrQkFBa0I7RUFDbEIsY0FBYztFQUNkLG1CQUFtQjtFQUNuQix1QkFBdUI7RUFDdkIsZ0JBQWdCO0FBQ2xCO0FBQ0E7RUFDRSxtSEFBbUg7RUFDbkgsY0FBYztFQUNkLG9DQUFvQztBQUN0QztBQUNBO0VBQ0UsK0NBQStDO0FBQ2pEO0FBQ0E7RUFDRSxrQkFBa0I7QUFDcEI7QUFDQTtFQUNFLFdBQVc7QUFDYjtBQUNBO0VBQ0Usb0RBQW9EO0VBQ3BELDZEQUE2RDtBQUMvRDtBQUNBO0VBQ0Usb0RBQW9EO0VBQ3BELGlFQUFpRTtFQUNqRSw2QkFBNkI7QUFDL0I7QUFDQTtFQUNFLDhDQUE4QztFQUM5QyxnREFBZ0Q7RUFDaEQsd0NBQXdDO0FBQzFDO0FBQ0E7RUFDRSxvREFBb0Q7QUFDdEQ7QUFDQTtFQUNFLDhDQUE4QztBQUNoRDtBQUNBO0VBQ0Usb0RBQW9EO0VBQ3BELHNEQUFzRDtFQUN0RCw4Q0FBOEM7QUFDaEQ7QUFDQTtFQUNFLDhDQUE4QztFQUM5QywwREFBMEQ7QUFDNUQ7QUFDQTtFQUNFLDZCQUE2QjtFQUM3Qix5QkFBeUI7RUFDekIsNkJBQTZCO0FBQy9CO0FBQ0E7RUFDRSwrQ0FBK0M7QUFDakQ7QUFDQTtFQUNFLDZCQUE2QjtBQUMvQjtBQUNBO0VBQ0Usd0NBQXdDO0FBQzFDO0FBQ0E7RUFDRSw2QkFBNkI7QUFDL0I7QUFDQTtFQUNFLHNDQUFzQztFQUN0Qyx3Q0FBd0M7RUFDeEMsZ0NBQWdDO0FBQ2xDO0FBQ0E7RUFDRSw0Q0FBNEM7QUFDOUM7QUFDQTtFQUNFLHNDQUFzQztBQUN4QztBQUNBO0VBQ0Usc0NBQXNDO0VBQ3RDLHdDQUF3QztFQUN4QyxnQ0FBZ0M7QUFDbEM7QUFDQTtFQUNFLDRDQUE0QztBQUM5QztBQUNBO0VBQ0Usc0NBQXNDO0FBQ3hDO0FBQ0E7RUFDRSxvQ0FBb0M7RUFDcEMsc0NBQXNDO0VBQ3RDLDhCQUE4QjtBQUNoQztBQUNBO0VBQ0UsMENBQTBDO0FBQzVDO0FBQ0E7RUFDRSxvQ0FBb0M7QUFDdEM7QUFDQTtFQUNFLHVDQUF1QztFQUN2QyxZQUFZO0VBQ1osZ0JBQWdCO0FBQ2xCO0FBQ0E7RUFDRSxZQUFZO0FBQ2QiLCJzb3VyY2VzQ29udGVudCI6WyIvKipcbiAqIFNQRFgtRmlsZUNvcHlyaWdodFRleHQ6IDIwMTkgTmV4dGNsb3VkIEdtYkggYW5kIE5leHRjbG91ZCBjb250cmlidXRvcnNcbiAqIFNQRFgtTGljZW5zZS1JZGVudGlmaWVyOiBBR1BMLTMuMC1vci1sYXRlclxuICovXG4vKipcbiAqIFNQRFgtRmlsZUNvcHlyaWdodFRleHQ6IDIwMjEgTmV4dGNsb3VkIEdtYkggYW5kIE5leHRjbG91ZCBjb250cmlidXRvcnNcbiAqIFNQRFgtTGljZW5zZS1JZGVudGlmaWVyOiBBR1BMLTMuMC1vci1sYXRlclxuICovXG4vKlxuKiBFbnN1cmUgcHJvcGVyIGFsaWdubWVudCBvZiB0aGUgdnVlIG1hdGVyaWFsIGljb25zXG4qL1xuLm1hdGVyaWFsLWRlc2lnbi1pY29uW2RhdGEtdi04YTQ5YjIzNF0ge1xuICBkaXNwbGF5OiBmbGV4O1xuICBhbGlnbi1zZWxmOiBjZW50ZXI7XG4gIGp1c3RpZnktc2VsZjogY2VudGVyO1xuICBhbGlnbi1pdGVtczogY2VudGVyO1xuICBqdXN0aWZ5LWNvbnRlbnQ6IGNlbnRlcjtcbn1cbi5idXR0b24tdnVlW2RhdGEtdi04YTQ5YjIzNF0ge1xuICAtLWJ1dHRvbi1zaXplOiB2YXIoLS1kZWZhdWx0LWNsaWNrYWJsZS1hcmVhKTtcbiAgLS1idXR0b24taW5uZXItc2l6ZTogY2FsYyh2YXIoLS1idXR0b24tc2l6ZSkgLSA0cHgpO1xuICAtLWJ1dHRvbi1yYWRpdXM6IHZhcigtLWJvcmRlci1yYWRpdXMtZWxlbWVudCwgY2FsYyh2YXIoLS1idXR0b24tc2l6ZSkgLyAyKSk7XG4gIC0tYnV0dG9uLXBhZGRpbmctZGVmYXVsdDogY2xhbXAodmFyKC0tZGVmYXVsdC1ncmlkLWJhc2VsaW5lKSwgdmFyKC0tYnV0dG9uLXJhZGl1cyksIGNhbGModmFyKC0tZGVmYXVsdC1ncmlkLWJhc2VsaW5lKSAqIDQpKTtcbiAgLS1idXR0b24tcGFkZGluZzogdmFyKC0tZGVmYXVsdC1ncmlkLWJhc2VsaW5lKSB2YXIoLS1idXR0b24tcGFkZGluZy1kZWZhdWx0KTtcbiAgY29sb3I6IHZhcigtLWNvbG9yLXByaW1hcnktZWxlbWVudC1saWdodC10ZXh0KTtcbiAgYmFja2dyb3VuZC1jb2xvcjogdmFyKC0tY29sb3ItcHJpbWFyeS1lbGVtZW50LWxpZ2h0KTtcbiAgYm9yZGVyOiAxcHggc29saWQgdmFyKC0tY29sb3ItcHJpbWFyeS1lbGVtZW50LWxpZ2h0LWhvdmVyKTtcbiAgYm9yZGVyLWJvdHRvbS13aWR0aDogMnB4O1xuICBib3JkZXItcmFkaXVzOiB2YXIoLS1idXR0b24tcmFkaXVzKTtcbiAgYm94LXNpemluZzogYm9yZGVyLWJveDtcbiAgcG9zaXRpb246IHJlbGF0aXZlO1xuICB3aWR0aDogZml0LWNvbnRlbnQ7XG4gIG92ZXJmbG93OiBoaWRkZW47XG4gIHBhZGRpbmctYmxvY2s6IDFweCAwO1xuICBwYWRkaW5nLWlubGluZTogdmFyKC0tYnV0dG9uLXBhZGRpbmcpO1xuICBtaW4taGVpZ2h0OiB2YXIoLS1idXR0b24tc2l6ZSk7XG4gIG1pbi13aWR0aDogdmFyKC0tYnV0dG9uLXNpemUpO1xuICBkaXNwbGF5OiBmbGV4O1xuICBhbGlnbi1pdGVtczogY2VudGVyO1xuICBqdXN0aWZ5LWNvbnRlbnQ6IGNlbnRlcjtcbiAgdHJhbnNpdGlvbi1wcm9wZXJ0eTogY29sb3IsIGJvcmRlci1jb2xvciwgYmFja2dyb3VuZC1jb2xvcjtcbiAgdHJhbnNpdGlvbi1kdXJhdGlvbjogMC4xcztcbiAgdHJhbnNpdGlvbi10aW1pbmctZnVuY3Rpb246IGxpbmVhcjtcbiAgY3Vyc29yOiBwb2ludGVyO1xuICBmb250LXNpemU6IHZhcigtLWRlZmF1bHQtZm9udC1zaXplKTtcbiAgZm9udC13ZWlnaHQ6IGJvbGQ7XG59XG4uYnV0dG9uLXZ1ZS0tc2l6ZS1zbWFsbFtkYXRhLXYtOGE0OWIyMzRdIHtcbiAgLS1idXR0b24tc2l6ZTogdmFyKC0tY2xpY2thYmxlLWFyZWEtc21hbGwsIDI0cHgpO1xuICAtLWJ1dHRvbi1yYWRpdXM6IHZhcigtLWJvcmRlci1yYWRpdXMpO1xufVxuLmJ1dHRvbi12dWUtLXNpemUtbGFyZ2VbZGF0YS12LThhNDliMjM0XSB7XG4gIC0tYnV0dG9uLXNpemU6IHZhcigtLWNsaWNrYWJsZS1hcmVhLWxhcmdlLCA0OHB4KTtcbn1cbi5idXR0b24tdnVlW2RhdGEtdi04YTQ5YjIzNF0sIC5idXR0b24tdnVlW2RhdGEtdi04YTQ5YjIzNF0gKiB7XG4gIGN1cnNvcjogcG9pbnRlcjtcbn1cbi5idXR0b24tdnVlW2RhdGEtdi04YTQ5YjIzNF06Zm9jdXMge1xuICBvdXRsaW5lOiBub25lO1xufVxuLmJ1dHRvbi12dWVbZGF0YS12LThhNDliMjM0XTpkaXNhYmxlZCB7XG4gIGN1cnNvcjogZGVmYXVsdDtcbiAgb3BhY2l0eTogMC41O1xuICBmaWx0ZXI6IHNhdHVyYXRlKDAuNyk7XG59XG4uYnV0dG9uLXZ1ZVtkYXRhLXYtOGE0OWIyMzRdOmRpc2FibGVkICoge1xuICBjdXJzb3I6IGRlZmF1bHQ7XG59XG4uYnV0dG9uLXZ1ZVtkYXRhLXYtOGE0OWIyMzRdOmhvdmVyOm5vdCg6ZGlzYWJsZWQpIHtcbiAgYmFja2dyb3VuZC1jb2xvcjogdmFyKC0tY29sb3ItcHJpbWFyeS1lbGVtZW50LWxpZ2h0LWhvdmVyKTtcbn1cbi5idXR0b24tdnVlW2RhdGEtdi04YTQ5YjIzNF06YWN0aXZlIHtcbiAgYmFja2dyb3VuZC1jb2xvcjogdmFyKC0tY29sb3ItcHJpbWFyeS1lbGVtZW50LWxpZ2h0KTtcbn1cbi5idXR0b24tdnVlX193cmFwcGVyW2RhdGEtdi04YTQ5YjIzNF0ge1xuICBkaXNwbGF5OiBpbmxpbmUtZmxleDtcbiAgYWxpZ24taXRlbXM6IGNlbnRlcjtcbiAganVzdGlmeS1jb250ZW50OiBjZW50ZXI7XG4gIHdpZHRoOiAxMDAlO1xufVxuLmJ1dHRvbi12dWUtLWVuZCAuYnV0dG9uLXZ1ZV9fd3JhcHBlcltkYXRhLXYtOGE0OWIyMzRdIHtcbiAganVzdGlmeS1jb250ZW50OiBlbmQ7XG59XG4uYnV0dG9uLXZ1ZS0tc3RhcnQgLmJ1dHRvbi12dWVfX3dyYXBwZXJbZGF0YS12LThhNDliMjM0XSB7XG4gIGp1c3RpZnktY29udGVudDogc3RhcnQ7XG59XG4uYnV0dG9uLXZ1ZS0tcmV2ZXJzZSAuYnV0dG9uLXZ1ZV9fd3JhcHBlcltkYXRhLXYtOGE0OWIyMzRdIHtcbiAgZmxleC1kaXJlY3Rpb246IHJvdy1yZXZlcnNlO1xufVxuLmJ1dHRvbi12dWUtLXJldmVyc2UuYnV0dG9uLXZ1ZS0taWNvbi1hbmQtdGV4dFtkYXRhLXYtOGE0OWIyMzRdIHtcbiAgLS1idXR0b24tcGFkZGluZzogdmFyKC0tYnV0dG9uLXBhZGRpbmctZGVmYXVsdCkgdmFyKC0tZGVmYXVsdC1ncmlkLWJhc2VsaW5lKTtcbn1cbi5idXR0b24tdnVlX19pY29uW2RhdGEtdi04YTQ5YjIzNF0ge1xuICAtLWRlZmF1bHQtY2xpY2thYmxlLWFyZWE6IHZhcigtLWJ1dHRvbi1pbm5lci1zaXplKTtcbiAgaGVpZ2h0OiB2YXIoLS1idXR0b24taW5uZXItc2l6ZSk7XG4gIHdpZHRoOiB2YXIoLS1idXR0b24taW5uZXItc2l6ZSk7XG4gIG1pbi1oZWlnaHQ6IHZhcigtLWJ1dHRvbi1pbm5lci1zaXplKTtcbiAgbWluLXdpZHRoOiB2YXIoLS1idXR0b24taW5uZXItc2l6ZSk7XG4gIGRpc3BsYXk6IGZsZXg7XG4gIGp1c3RpZnktY29udGVudDogY2VudGVyO1xuICBhbGlnbi1pdGVtczogY2VudGVyO1xufVxuLmJ1dHRvbi12dWUtLXNpemUtc21hbGwgLmJ1dHRvbi12dWVfX2ljb25bZGF0YS12LThhNDliMjM0XSA+ICoge1xuICBtYXgtaGVpZ2h0OiAxNnB4O1xuICBtYXgtd2lkdGg6IDE2cHg7XG59XG4uYnV0dG9uLXZ1ZS0tc2l6ZS1zbWFsbCAuYnV0dG9uLXZ1ZV9faWNvbltkYXRhLXYtOGE0OWIyMzRdIHN2ZyB7XG4gIGhlaWdodDogMTZweDtcbiAgd2lkdGg6IDE2cHg7XG59XG4uYnV0dG9uLXZ1ZV9fdGV4dFtkYXRhLXYtOGE0OWIyMzRdIHtcbiAgZm9udC13ZWlnaHQ6IGJvbGQ7XG4gIG1hcmdpbi1ib3R0b206IDFweDtcbiAgcGFkZGluZzogMnB4IDA7XG4gIHdoaXRlLXNwYWNlOiBub3dyYXA7XG4gIHRleHQtb3ZlcmZsb3c6IGVsbGlwc2lzO1xuICBvdmVyZmxvdzogaGlkZGVuO1xufVxuLmJ1dHRvbi12dWUtLWljb24tb25seVtkYXRhLXYtOGE0OWIyMzRdIHtcbiAgLS1idXR0b24tcGFkZGluZzogY2xhbXAodmFyKC0tZGVmYXVsdC1ncmlkLWJhc2VsaW5lKSwgdmFyKC0tYnV0dG9uLXJhZGl1cyksIGNhbGModmFyKC0tZGVmYXVsdC1ncmlkLWJhc2VsaW5lKSAqIDQpKTtcbiAgbGluZS1oZWlnaHQ6IDE7XG4gIHdpZHRoOiB2YXIoLS1idXR0b24tc2l6ZSkgIWltcG9ydGFudDtcbn1cbi5idXR0b24tdnVlLS10ZXh0LW9ubHlbZGF0YS12LThhNDliMjM0XSB7XG4gIC0tYnV0dG9uLXBhZGRpbmc6IHZhcigtLWJ1dHRvbi1wYWRkaW5nLWRlZmF1bHQpO1xufVxuLmJ1dHRvbi12dWUtLXRleHQtb25seSAuYnV0dG9uLXZ1ZV9fdGV4dFtkYXRhLXYtOGE0OWIyMzRdIHtcbiAgbWFyZ2luLWlubGluZTogNHB4O1xufVxuLmJ1dHRvbi12dWUtLXdpZGVbZGF0YS12LThhNDliMjM0XSB7XG4gIHdpZHRoOiAxMDAlO1xufVxuLmJ1dHRvbi12dWVbZGF0YS12LThhNDliMjM0XTpmb2N1cy12aXNpYmxlIHtcbiAgb3V0bGluZTogMnB4IHNvbGlkIHZhcigtLWNvbG9yLW1haW4tdGV4dCkgIWltcG9ydGFudDtcbiAgYm94LXNoYWRvdzogMCAwIDAgNHB4IHZhcigtLWNvbG9yLW1haW4tYmFja2dyb3VuZCkgIWltcG9ydGFudDtcbn1cbi5idXR0b24tdnVlOmZvY3VzLXZpc2libGUuYnV0dG9uLXZ1ZS0tdnVlLXRlcnRpYXJ5LW9uLXByaW1hcnlbZGF0YS12LThhNDliMjM0XSB7XG4gIG91dGxpbmU6IDJweCBzb2xpZCB2YXIoLS1jb2xvci1wcmltYXJ5LWVsZW1lbnQtdGV4dCk7XG4gIGJvcmRlci1yYWRpdXM6IHZhcigtLWJvcmRlci1yYWRpdXMtZWxlbWVudCwgdmFyKC0tYm9yZGVyLXJhZGl1cykpO1xuICBiYWNrZ3JvdW5kLWNvbG9yOiB0cmFuc3BhcmVudDtcbn1cbi5idXR0b24tdnVlLS12dWUtcHJpbWFyeVtkYXRhLXYtOGE0OWIyMzRdIHtcbiAgYmFja2dyb3VuZC1jb2xvcjogdmFyKC0tY29sb3ItcHJpbWFyeS1lbGVtZW50KTtcbiAgYm9yZGVyLWNvbG9yOiB2YXIoLS1jb2xvci1wcmltYXJ5LWVsZW1lbnQtaG92ZXIpO1xuICBjb2xvcjogdmFyKC0tY29sb3ItcHJpbWFyeS1lbGVtZW50LXRleHQpO1xufVxuLmJ1dHRvbi12dWUtLXZ1ZS1wcmltYXJ5W2RhdGEtdi04YTQ5YjIzNF06aG92ZXI6bm90KDpkaXNhYmxlZCkge1xuICBiYWNrZ3JvdW5kLWNvbG9yOiB2YXIoLS1jb2xvci1wcmltYXJ5LWVsZW1lbnQtaG92ZXIpO1xufVxuLmJ1dHRvbi12dWUtLXZ1ZS1wcmltYXJ5W2RhdGEtdi04YTQ5YjIzNF06YWN0aXZlIHtcbiAgYmFja2dyb3VuZC1jb2xvcjogdmFyKC0tY29sb3ItcHJpbWFyeS1lbGVtZW50KTtcbn1cbi5idXR0b24tdnVlLS12dWUtc2Vjb25kYXJ5W2RhdGEtdi04YTQ5YjIzNF0ge1xuICBiYWNrZ3JvdW5kLWNvbG9yOiB2YXIoLS1jb2xvci1wcmltYXJ5LWVsZW1lbnQtbGlnaHQpO1xuICBib3JkZXItY29sb3I6IHZhcigtLWNvbG9yLXByaW1hcnktZWxlbWVudC1saWdodC1ob3Zlcik7XG4gIGNvbG9yOiB2YXIoLS1jb2xvci1wcmltYXJ5LWVsZW1lbnQtbGlnaHQtdGV4dCk7XG59XG4uYnV0dG9uLXZ1ZS0tdnVlLXNlY29uZGFyeVtkYXRhLXYtOGE0OWIyMzRdOmhvdmVyOm5vdCg6ZGlzYWJsZWQpIHtcbiAgY29sb3I6IHZhcigtLWNvbG9yLXByaW1hcnktZWxlbWVudC1saWdodC10ZXh0KTtcbiAgYmFja2dyb3VuZC1jb2xvcjogdmFyKC0tY29sb3ItcHJpbWFyeS1lbGVtZW50LWxpZ2h0LWhvdmVyKTtcbn1cbi5idXR0b24tdnVlLS10ZXJ0aWFyeVtkYXRhLXYtOGE0OWIyMzRdLCAuYnV0dG9uLXZ1ZS0tdnVlLXRlcnRpYXJ5W2RhdGEtdi04YTQ5YjIzNF0ge1xuICBiYWNrZ3JvdW5kLWNvbG9yOiB0cmFuc3BhcmVudDtcbiAgYm9yZGVyLWNvbG9yOiB0cmFuc3BhcmVudDtcbiAgY29sb3I6IHZhcigtLWNvbG9yLW1haW4tdGV4dCk7XG59XG4uYnV0dG9uLXZ1ZS0tdGVydGlhcnlbZGF0YS12LThhNDliMjM0XTpob3Zlcjpub3QoOmRpc2FibGVkKSwgLmJ1dHRvbi12dWUtLXZ1ZS10ZXJ0aWFyeVtkYXRhLXYtOGE0OWIyMzRdOmhvdmVyOm5vdCg6ZGlzYWJsZWQpIHtcbiAgYmFja2dyb3VuZC1jb2xvcjogdmFyKC0tY29sb3ItYmFja2dyb3VuZC1ob3Zlcik7XG59XG4uYnV0dG9uLXZ1ZS0tdnVlLXRlcnRpYXJ5LW5vLWJhY2tncm91bmRbZGF0YS12LThhNDliMjM0XTpob3Zlcjpub3QoOmRpc2FibGVkKSB7XG4gIGJhY2tncm91bmQtY29sb3I6IHRyYW5zcGFyZW50O1xufVxuLmJ1dHRvbi12dWUtLXZ1ZS10ZXJ0aWFyeS1vbi1wcmltYXJ5W2RhdGEtdi04YTQ5YjIzNF0ge1xuICBjb2xvcjogdmFyKC0tY29sb3ItcHJpbWFyeS1lbGVtZW50LXRleHQpO1xufVxuLmJ1dHRvbi12dWUtLXZ1ZS10ZXJ0aWFyeS1vbi1wcmltYXJ5W2RhdGEtdi04YTQ5YjIzNF06aG92ZXI6bm90KDpkaXNhYmxlZCkge1xuICBiYWNrZ3JvdW5kLWNvbG9yOiB0cmFuc3BhcmVudDtcbn1cbi5idXR0b24tdnVlLS12dWUtc3VjY2Vzc1tkYXRhLXYtOGE0OWIyMzRdIHtcbiAgYmFja2dyb3VuZC1jb2xvcjogdmFyKC0tY29sb3Itc3VjY2Vzcyk7XG4gIGJvcmRlci1jb2xvcjogdmFyKC0tY29sb3Itc3VjY2Vzcy1ob3Zlcik7XG4gIGNvbG9yOiB2YXIoLS1jb2xvci1zdWNjZXNzLXRleHQpO1xufVxuLmJ1dHRvbi12dWUtLXZ1ZS1zdWNjZXNzW2RhdGEtdi04YTQ5YjIzNF06aG92ZXI6bm90KDpkaXNhYmxlZCkge1xuICBiYWNrZ3JvdW5kLWNvbG9yOiB2YXIoLS1jb2xvci1zdWNjZXNzLWhvdmVyKTtcbn1cbi5idXR0b24tdnVlLS12dWUtc3VjY2Vzc1tkYXRhLXYtOGE0OWIyMzRdOmFjdGl2ZSB7XG4gIGJhY2tncm91bmQtY29sb3I6IHZhcigtLWNvbG9yLXN1Y2Nlc3MpO1xufVxuLmJ1dHRvbi12dWUtLXZ1ZS13YXJuaW5nW2RhdGEtdi04YTQ5YjIzNF0ge1xuICBiYWNrZ3JvdW5kLWNvbG9yOiB2YXIoLS1jb2xvci13YXJuaW5nKTtcbiAgYm9yZGVyLWNvbG9yOiB2YXIoLS1jb2xvci13YXJuaW5nLWhvdmVyKTtcbiAgY29sb3I6IHZhcigtLWNvbG9yLXdhcm5pbmctdGV4dCk7XG59XG4uYnV0dG9uLXZ1ZS0tdnVlLXdhcm5pbmdbZGF0YS12LThhNDliMjM0XTpob3Zlcjpub3QoOmRpc2FibGVkKSB7XG4gIGJhY2tncm91bmQtY29sb3I6IHZhcigtLWNvbG9yLXdhcm5pbmctaG92ZXIpO1xufVxuLmJ1dHRvbi12dWUtLXZ1ZS13YXJuaW5nW2RhdGEtdi04YTQ5YjIzNF06YWN0aXZlIHtcbiAgYmFja2dyb3VuZC1jb2xvcjogdmFyKC0tY29sb3Itd2FybmluZyk7XG59XG4uYnV0dG9uLXZ1ZS0tdnVlLWVycm9yW2RhdGEtdi04YTQ5YjIzNF0ge1xuICBiYWNrZ3JvdW5kLWNvbG9yOiB2YXIoLS1jb2xvci1lcnJvcik7XG4gIGJvcmRlci1jb2xvcjogdmFyKC0tY29sb3ItZXJyb3ItaG92ZXIpO1xuICBjb2xvcjogdmFyKC0tY29sb3ItZXJyb3ItdGV4dCk7XG59XG4uYnV0dG9uLXZ1ZS0tdnVlLWVycm9yW2RhdGEtdi04YTQ5YjIzNF06aG92ZXI6bm90KDpkaXNhYmxlZCkge1xuICBiYWNrZ3JvdW5kLWNvbG9yOiB2YXIoLS1jb2xvci1lcnJvci1ob3Zlcik7XG59XG4uYnV0dG9uLXZ1ZS0tdnVlLWVycm9yW2RhdGEtdi04YTQ5YjIzNF06YWN0aXZlIHtcbiAgYmFja2dyb3VuZC1jb2xvcjogdmFyKC0tY29sb3ItZXJyb3IpO1xufVxuLmJ1dHRvbi12dWUtLWxlZ2FjeVtkYXRhLXYtOGE0OWIyMzRdIHtcbiAgLS1idXR0b24taW5uZXItc2l6ZTogdmFyKC0tYnV0dG9uLXNpemUpO1xuICBib3JkZXI6IG5vbmU7XG4gIHBhZGRpbmctYmxvY2s6IDA7XG59XG4uYnV0dG9uLXZ1ZS0tbGVnYWN5LmJ1dHRvbi12dWUtLXZ1ZS1lcnJvcltkYXRhLXYtOGE0OWIyMzRdLCAuYnV0dG9uLXZ1ZS0tbGVnYWN5LmJ1dHRvbi12dWUtLXZ1ZS1zdWNjZXNzW2RhdGEtdi04YTQ5YjIzNF0sIC5idXR0b24tdnVlLS1sZWdhY3kuYnV0dG9uLXZ1ZS0tdnVlLXdhcm5pbmdbZGF0YS12LThhNDliMjM0XSB7XG4gIGNvbG9yOiB3aGl0ZTtcbn0iXSwic291cmNlUm9vdCI6IiJ9 */</style><style>/**
* SPDX-FileCopyrightText: 2019 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/**
* SPDX-FileCopyrightText: 2021 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/*
* Ensure proper alignment of the vue material icons
*/
.material-design-icon[data-v-4625d649] {
display: flex;
align-self: center;
justify-self: center;
align-items: center;
justify-content: center;
}
.icon-vue[data-v-4625d649] {
--icon-size: var(--dad67fa8);
display: flex;
justify-content: center;
align-items: center;
min-width: var(--default-clickable-area);
min-height: var(--default-clickable-area);
opacity: 1;
}
.icon-vue--inline[data-v-4625d649] {
display: inline-flex;
min-width: fit-content;
min-height: fit-content;
vertical-align: text-bottom;
}
.icon-vue span[data-v-4625d649] {
line-height: 0;
}
.icon-vue[data-v-4625d649] svg {
fill: currentColor;
width: var(--icon-size, 20px);
height: var(--icon-size, 20px);
max-width: var(--icon-size, 20px);
max-height: var(--icon-size, 20px);
}
.icon-vue--directional[data-v-4625d649] svg:dir(rtl) {
transform: scaleX(-1);
}
/*# sourceMappingURL=data:application/json;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIndlYnBhY2s6Ly8uL25vZGVfbW9kdWxlcy9AbmV4dGNsb3VkL3Z1ZS9kaXN0L2Fzc2V0cy9OY0ljb25TdmdXcmFwcGVyLUNtMURtbGlqLmNzcyJdLCJuYW1lcyI6W10sIm1hcHBpbmdzIjoiQUFBQTs7O0VBR0U7QUFDRjs7O0VBR0U7QUFDRjs7Q0FFQztBQUNEO0VBQ0UsYUFBYTtFQUNiLGtCQUFrQjtFQUNsQixvQkFBb0I7RUFDcEIsbUJBQW1CO0VBQ25CLHVCQUF1QjtBQUN6QjtBQUNBO0VBQ0UsNEJBQTRCO0VBQzVCLGFBQWE7RUFDYix1QkFBdUI7RUFDdkIsbUJBQW1CO0VBQ25CLHdDQUF3QztFQUN4Qyx5Q0FBeUM7RUFDekMsVUFBVTtBQUNaO0FBQ0E7RUFDRSxvQkFBb0I7RUFDcEIsc0JBQXNCO0VBQ3RCLHVCQUF1QjtFQUN2QiwyQkFBMkI7QUFDN0I7QUFDQTtFQUNFLGNBQWM7QUFDaEI7QUFDQTtFQUNFLGtCQUFrQjtFQUNsQiw2QkFBNkI7RUFDN0IsOEJBQThCO0VBQzlCLGlDQUFpQztFQUNqQyxrQ0FBa0M7QUFDcEM7QUFDQTtFQUNFLHFCQUFxQjtBQUN2QiIsInNvdXJjZXNDb250ZW50IjpbIi8qKlxuICogU1BEWC1GaWxlQ29weXJpZ2h0VGV4dDogMjAxOSBOZXh0Y2xvdWQgR21iSCBhbmQgTmV4dGNsb3VkIGNvbnRyaWJ1dG9yc1xuICogU1BEWC1MaWNlbnNlLUlkZW50aWZpZXI6IEFHUEwtMy4wLW9yLWxhdGVyXG4gKi9cbi8qKlxuICogU1BEWC1GaWxlQ29weXJpZ2h0VGV4dDogMjAyMSBOZXh0Y2xvdWQgR21iSCBhbmQgTmV4dGNsb3VkIGNvbnRyaWJ1dG9yc1xuICogU1BEWC1MaWNlbnNlLUlkZW50aWZpZXI6IEFHUEwtMy4wLW9yLWxhdGVyXG4gKi9cbi8qXG4qIEVuc3VyZSBwcm9wZXIgYWxpZ25tZW50IG9mIHRoZSB2dWUgbWF0ZXJpYWwgaWNvbnNcbiovXG4ubWF0ZXJpYWwtZGVzaWduLWljb25bZGF0YS12LTQ2MjVkNjQ5XSB7XG4gIGRpc3BsYXk6IGZsZXg7XG4gIGFsaWduLXNlbGY6IGNlbnRlcjtcbiAganVzdGlmeS1zZWxmOiBjZW50ZXI7XG4gIGFsaWduLWl0ZW1zOiBjZW50ZXI7XG4gIGp1c3RpZnktY29udGVudDogY2VudGVyO1xufVxuLmljb24tdnVlW2RhdGEtdi00NjI1ZDY0OV0ge1xuICAtLWljb24tc2l6ZTogdmFyKC0tZGFkNjdmYTgpO1xuICBkaXNwbGF5OiBmbGV4O1xuICBqdXN0aWZ5LWNvbnRlbnQ6IGNlbnRlcjtcbiAgYWxpZ24taXRlbXM6IGNlbnRlcjtcbiAgbWluLXdpZHRoOiB2YXIoLS1kZWZhdWx0LWNsaWNrYWJsZS1hcmVhKTtcbiAgbWluLWhlaWdodDogdmFyKC0tZGVmYXVsdC1jbGlja2FibGUtYXJlYSk7XG4gIG9wYWNpdHk6IDE7XG59XG4uaWNvbi12dWUtLWlubGluZVtkYXRhLXYtNDYyNWQ2NDldIHtcbiAgZGlzcGxheTogaW5saW5lLWZsZXg7XG4gIG1pbi13aWR0aDogZml0LWNvbnRlbnQ7XG4gIG1pbi1oZWlnaHQ6IGZpdC1jb250ZW50O1xuICB2ZXJ0aWNhbC1hbGlnbjogdGV4dC1ib3R0b207XG59XG4uaWNvbi12dWUgc3BhbltkYXRhLXYtNDYyNWQ2NDldIHtcbiAgbGluZS1oZWlnaHQ6IDA7XG59XG4uaWNvbi12dWVbZGF0YS12LTQ2MjVkNjQ5XSBzdmcge1xuICBmaWxsOiBjdXJyZW50Q29sb3I7XG4gIHdpZHRoOiB2YXIoLS1pY29uLXNpemUsIDIwcHgpO1xuICBoZWlnaHQ6IHZhcigtLWljb24tc2l6ZSwgMjBweCk7XG4gIG1heC13aWR0aDogdmFyKC0taWNvbi1zaXplLCAyMHB4KTtcbiAgbWF4LWhlaWdodDogdmFyKC0taWNvbi1zaXplLCAyMHB4KTtcbn1cbi5pY29uLXZ1ZS0tZGlyZWN0aW9uYWxbZGF0YS12LTQ2MjVkNjQ5XSBzdmc6ZGlyKHJ0bCkge1xuICB0cmFuc2Zvcm06IHNjYWxlWCgtMSk7XG59Il0sInNvdXJjZVJvb3QiOiIifQ== */</style><style>/**
* SPDX-FileCopyrightText: 2019 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/**
* SPDX-FileCopyrightText: 2021 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/*
* Ensure proper alignment of the vue material icons
*/
.material-design-icon[data-v-94ff8098] {
display: flex;
align-self: center;
justify-self: center;
align-items: center;
justify-content: center;
}
.loading-icon[data-v-94ff8098] {
overflow: hidden;
}
.loading-icon svg[data-v-94ff8098] {
animation: rotate var(--animation-duration, 0.8s) linear infinite;
}
/*# sourceMappingURL=data:application/json;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIndlYnBhY2s6Ly8uL25vZGVfbW9kdWxlcy9AbmV4dGNsb3VkL3Z1ZS9kaXN0L2Fzc2V0cy9OY0xvYWRpbmdJY29uLUM3UzJfd21pLmNzcyJdLCJuYW1lcyI6W10sIm1hcHBpbmdzIjoiQUFBQTs7O0VBR0U7QUFDRjs7O0VBR0U7QUFDRjs7Q0FFQztBQUNEO0VBQ0UsYUFBYTtFQUNiLGtCQUFrQjtFQUNsQixvQkFBb0I7RUFDcEIsbUJBQW1CO0VBQ25CLHVCQUF1QjtBQUN6QjtBQUNBO0VBQ0UsZ0JBQWdCO0FBQ2xCO0FBQ0E7RUFDRSxpRUFBaUU7QUFDbkUiLCJzb3VyY2VzQ29udGVudCI6WyIvKipcbiAqIFNQRFgtRmlsZUNvcHlyaWdodFRleHQ6IDIwMTkgTmV4dGNsb3VkIEdtYkggYW5kIE5leHRjbG91ZCBjb250cmlidXRvcnNcbiAqIFNQRFgtTGljZW5zZS1JZGVudGlmaWVyOiBBR1BMLTMuMC1vci1sYXRlclxuICovXG4vKipcbiAqIFNQRFgtRmlsZUNvcHlyaWdodFRleHQ6IDIwMjEgTmV4dGNsb3VkIEdtYkggYW5kIE5leHRjbG91ZCBjb250cmlidXRvcnNcbiAqIFNQRFgtTGljZW5zZS1JZGVudGlmaWVyOiBBR1BMLTMuMC1vci1sYXRlclxuICovXG4vKlxuKiBFbnN1cmUgcHJvcGVyIGFsaWdubWVudCBvZiB0aGUgdnVlIG1hdGVyaWFsIGljb25zXG4qL1xuLm1hdGVyaWFsLWRlc2lnbi1pY29uW2RhdGEtdi05NGZmODA5OF0ge1xuICBkaXNwbGF5OiBmbGV4O1xuICBhbGlnbi1zZWxmOiBjZW50ZXI7XG4gIGp1c3RpZnktc2VsZjogY2VudGVyO1xuICBhbGlnbi1pdGVtczogY2VudGVyO1xuICBqdXN0aWZ5LWNvbnRlbnQ6IGNlbnRlcjtcbn1cbi5sb2FkaW5nLWljb25bZGF0YS12LTk0ZmY4MDk4XSB7XG4gIG92ZXJmbG93OiBoaWRkZW47XG59XG4ubG9hZGluZy1pY29uIHN2Z1tkYXRhLXYtOTRmZjgwOThdIHtcbiAgYW5pbWF0aW9uOiByb3RhdGUgdmFyKC0tYW5pbWF0aW9uLWR1cmF0aW9uLCAwLjhzKSBsaW5lYXIgaW5maW5pdGU7XG59Il0sInNvdXJjZVJvb3QiOiIifQ== */</style><style>/**
* SPDX-FileCopyrightText: 2019 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/**
* SPDX-FileCopyrightText: 2021 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/*
* Ensure proper alignment of the vue material icons
*/
.material-design-icon[data-v-2451d211] {
display: flex;
align-self: center;
justify-self: center;
align-items: center;
justify-content: center;
}
.modal-mask[data-v-2451d211] {
--backdrop-color: 0, 0, 0;
--icon-size: 20px;
--slideshow-duration: var(--d87c3654);
position: fixed;
z-index: 9998;
top: 0;
inset-inline-start: 0;
display: block;
width: 100%;
height: 100%;
background-color: rgba(var(--backdrop-color), 0.5);
}
.modal-mask--opaque[data-v-2451d211] {
background-color: rgba(var(--backdrop-color), 0.92);
}
.modal-mask--light[data-v-2451d211] {
--backdrop-color: 255, 255, 255;
}
.modal-header[data-v-2451d211] {
position: absolute;
z-index: 10001;
top: 0;
inset-inline: 0 0;
display: flex !important;
align-items: center;
justify-content: center;
width: 100%;
height: var(--header-height);
overflow: hidden;
transition: opacity 250ms, visibility 250ms;
}
.modal-header__name[data-v-2451d211] {
overflow-x: hidden;
box-sizing: border-box;
width: 100%;
padding: 0 calc(var(--default-clickable-area) * 3) 0 12px;
transition: padding ease 100ms;
white-space: nowrap;
text-overflow: ellipsis;
font-size: 16px;
margin-block: 0;
}
@media only screen and (min-width: 1024px) {
.modal-header__name[data-v-2451d211] {
padding-inline-start: calc(var(--default-clickable-area) * 3);
text-align: center;
}
}
.modal-header .icons-menu[data-v-2451d211] {
position: absolute;
inset-inline-end: 0;
display: flex;
align-items: center;
justify-content: flex-end;
}
.modal-header .icons-menu .header-close[data-v-2451d211] {
display: flex;
align-items: center;
justify-content: center;
box-sizing: border-box;
margin: calc((var(--header-height) - var(--default-clickable-area)) / 2);
padding: 0;
}
.modal-header .icons-menu .play-pause-icons[data-v-2451d211] {
position: relative;
width: var(--header-height);
height: var(--header-height);
margin: 0;
padding: 0;
cursor: pointer;
border: none;
background-color: transparent;
}
.modal-header .icons-menu .play-pause-icons:hover .play-pause-icons__play[data-v-2451d211],
.modal-header .icons-menu .play-pause-icons:hover .play-pause-icons__pause[data-v-2451d211], .modal-header .icons-menu .play-pause-icons:focus .play-pause-icons__play[data-v-2451d211],
.modal-header .icons-menu .play-pause-icons:focus .play-pause-icons__pause[data-v-2451d211] {
opacity: 1;
border-radius: calc(var(--default-clickable-area) / 2);
background-color: rgba(127, 127, 127, 0.25);
}
.modal-header .icons-menu .play-pause-icons__play[data-v-2451d211], .modal-header .icons-menu .play-pause-icons__pause[data-v-2451d211] {
box-sizing: border-box;
width: var(--default-clickable-area);
height: var(--default-clickable-area);
margin: calc((var(--header-height) - var(--default-clickable-area)) / 2);
cursor: pointer;
opacity: 0.7;
}
.modal-header .icons-menu[data-v-2451d211]  .action-item {
margin: calc((var(--header-height) - var(--default-clickable-area)) / 2);
}
.modal-header .icons-menu[data-v-2451d211]  .action-item--single {
box-sizing: border-box;
width: var(--default-clickable-area);
height: var(--default-clickable-area);
cursor: pointer;
background-position: center;
background-size: 22px;
}
.modal-header .icons-menu .header-actions[data-v-2451d211] button:focus-visible {
box-shadow: none !important;
outline: 2px solid #fff !important;
}
.modal-header .icons-menu[data-v-2451d211] .action-item__menutoggle {
padding: 0;
}
.modal-header .icons-menu[data-v-2451d211] .action-item__menutoggle span, .modal-header .icons-menu[data-v-2451d211] .action-item__menutoggle svg {
width: var(--icon-size);
height: var(--icon-size);
}
.modal-wrapper[data-v-2451d211] {
display: flex;
align-items: center;
justify-content: center;
box-sizing: border-box;
width: 100%;
height: 100%;
/* Navigation buttons */
}
.modal-wrapper .prev[data-v-2451d211],
.modal-wrapper .next[data-v-2451d211] {
z-index: 10000;
height: 35vh;
min-height: 300px;
position: absolute;
transition: opacity 250ms;
color: white;
}
.modal-wrapper .prev[data-v-2451d211]:focus-visible,
.modal-wrapper .next[data-v-2451d211]:focus-visible {
box-shadow: 0 0 0 2px var(--color-primary-element-text);
background-color: var(--color-box-shadow);
}
.modal-wrapper .prev[data-v-2451d211] {
inset-inline-start: 2px;
}
.modal-wrapper .next[data-v-2451d211] {
inset-inline-end: 2px;
}
.modal-wrapper[data-v-2451d211] {
/* Content */
}
.modal-wrapper .modal-container[data-v-2451d211] {
position: relative;
display: flex;
padding: 0;
transition: transform 300ms ease;
border-radius: var(--border-radius-container, var(--border-radius-rounded));
background-color: var(--color-main-background);
color: var(--color-main-text);
box-shadow: 0 0 40px rgba(0, 0, 0, 0.2);
}
.modal-wrapper .modal-container__close[data-v-2451d211] {
z-index: 1;
position: absolute;
top: 4px;
inset-inline-end: var(--default-grid-baseline);
}
.modal-wrapper .modal-container__content[data-v-2451d211] {
width: 100%;
min-height: 52px;
overflow: auto;
}
.modal-wrapper--small > .modal-container[data-v-2451d211] {
width: 400px;
max-width: 90%;
max-height: min(90%, 100% - 2 * var(--header-height));
}
.modal-wrapper--normal > .modal-container[data-v-2451d211] {
max-width: 90%;
width: 600px;
max-height: min(90%, 100% - 2 * var(--header-height));
}
.modal-wrapper--large > .modal-container[data-v-2451d211] {
max-width: 90%;
width: 900px;
max-height: min(90%, 100% - 2 * var(--header-height));
}
.modal-wrapper--full > .modal-container[data-v-2451d211] {
width: 100%;
height: calc(100% - var(--header-height));
position: absolute;
top: var(--header-height);
border-radius: 0;
}
@media only screen and ((max-width: 512px) or (max-height: 400px)) {
.modal-wrapper .modal-container[data-v-2451d211] {
max-width: initial;
width: 100%;
max-height: initial;
height: calc(100% - var(--header-height));
position: absolute;
top: var(--header-height);
border-radius: 0;
}
}

/* TRANSITIONS */
.fade-enter-active[data-v-2451d211],
.fade-leave-active[data-v-2451d211] {
transition: opacity 250ms;
}
.fade-enter[data-v-2451d211],
.fade-leave-to[data-v-2451d211] {
opacity: 0;
}
.fade-visibility-enter[data-v-2451d211],
.fade-visibility-leave-to[data-v-2451d211] {
visibility: hidden;
opacity: 0;
}
.modal-in-enter-active[data-v-2451d211],
.modal-in-leave-active[data-v-2451d211],
.modal-out-enter-active[data-v-2451d211],
.modal-out-leave-active[data-v-2451d211] {
transition: opacity 250ms;
}
.modal-in-enter[data-v-2451d211],
.modal-in-leave-to[data-v-2451d211],
.modal-out-enter[data-v-2451d211],
.modal-out-leave-to[data-v-2451d211] {
opacity: 0;
}
.modal-in-enter .modal-container[data-v-2451d211],
.modal-in-leave-to .modal-container[data-v-2451d211] {
transform: scale(0.9);
}
.modal-out-enter .modal-container[data-v-2451d211],
.modal-out-leave-to .modal-container[data-v-2451d211] {
transform: scale(1.1);
}
.modal-mask .play-pause-icons .progress-ring[data-v-2451d211] {
position: absolute;
top: 0;
inset-inline-start: 0;
transform: rotate(-90deg);
}
.modal-mask .play-pause-icons .progress-ring .progress-ring__circle[data-v-2451d211] {
transition: 100ms stroke-dashoffset;
transform-origin: 50% 50%;
animation: progressring-2451d211 linear var(--slideshow-duration) infinite;
stroke-linecap: round;
stroke-dashoffset: 94.2477796077;
stroke-dasharray: 94.2477796077;
}
.modal-mask .play-pause-icons--paused .icon-pause[data-v-2451d211] {
animation: breath-2451d211 2s cubic-bezier(0.4, 0, 0.2, 1) infinite;
}
.modal-mask .play-pause-icons--paused .progress-ring__circle[data-v-2451d211] {
animation-play-state: paused !important;
}
@keyframes progressring-2451d211 {
from {
stroke-dashoffset: 94.2477796077;
}
to {
stroke-dashoffset: 0;
}
}
@keyframes breath-2451d211 {
0% {
opacity: 1;
}
50% {
opacity: 0;
}
100% {
opacity: 1;
}
}
/*# sourceMappingURL=data:application/json;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIndlYnBhY2s6Ly8uL25vZGVfbW9kdWxlcy9AbmV4dGNsb3VkL3Z1ZS9kaXN0L2Fzc2V0cy9OY01vZGFsLTRaUFZVbUcyLmNzcyJdLCJuYW1lcyI6W10sIm1hcHBpbmdzIjoiQUFBQTs7O0VBR0U7QUFDRjs7O0VBR0U7QUFDRjs7Q0FFQztBQUNEO0VBQ0UsYUFBYTtFQUNiLGtCQUFrQjtFQUNsQixvQkFBb0I7RUFDcEIsbUJBQW1CO0VBQ25CLHVCQUF1QjtBQUN6QjtBQUNBO0VBQ0UseUJBQXlCO0VBQ3pCLGlCQUFpQjtFQUNqQixxQ0FBcUM7RUFDckMsZUFBZTtFQUNmLGFBQWE7RUFDYixNQUFNO0VBQ04scUJBQXFCO0VBQ3JCLGNBQWM7RUFDZCxXQUFXO0VBQ1gsWUFBWTtFQUNaLGtEQUFrRDtBQUNwRDtBQUNBO0VBQ0UsbURBQW1EO0FBQ3JEO0FBQ0E7RUFDRSwrQkFBK0I7QUFDakM7QUFDQTtFQUNFLGtCQUFrQjtFQUNsQixjQUFjO0VBQ2QsTUFBTTtFQUNOLGlCQUFpQjtFQUNqQix3QkFBd0I7RUFDeEIsbUJBQW1CO0VBQ25CLHVCQUF1QjtFQUN2QixXQUFXO0VBQ1gsNEJBQTRCO0VBQzVCLGdCQUFnQjtFQUNoQiwyQ0FBMkM7QUFDN0M7QUFDQTtFQUNFLGtCQUFrQjtFQUNsQixzQkFBc0I7RUFDdEIsV0FBVztFQUNYLHlEQUF5RDtFQUN6RCw4QkFBOEI7RUFDOUIsbUJBQW1CO0VBQ25CLHVCQUF1QjtFQUN2QixlQUFlO0VBQ2YsZUFBZTtBQUNqQjtBQUNBO0FBQ0E7SUFDSSw2REFBNkQ7SUFDN0Qsa0JBQWtCO0FBQ3RCO0FBQ0E7QUFDQTtFQUNFLGtCQUFrQjtFQUNsQixtQkFBbUI7RUFDbkIsYUFBYTtFQUNiLG1CQUFtQjtFQUNuQix5QkFBeUI7QUFDM0I7QUFDQTtFQUNFLGFBQWE7RUFDYixtQkFBbUI7RUFDbkIsdUJBQXVCO0VBQ3ZCLHNCQUFzQjtFQUN0Qix3RUFBd0U7RUFDeEUsVUFBVTtBQUNaO0FBQ0E7RUFDRSxrQkFBa0I7RUFDbEIsMkJBQTJCO0VBQzNCLDRCQUE0QjtFQUM1QixTQUFTO0VBQ1QsVUFBVTtFQUNWLGVBQWU7RUFDZixZQUFZO0VBQ1osNkJBQTZCO0FBQy9CO0FBQ0E7OztFQUdFLFVBQVU7RUFDVixzREFBc0Q7RUFDdEQsMkNBQTJDO0FBQzdDO0FBQ0E7RUFDRSxzQkFBc0I7RUFDdEIsb0NBQW9DO0VBQ3BDLHFDQUFxQztFQUNyQyx3RUFBd0U7RUFDeEUsZUFBZTtFQUNmLFlBQVk7QUFDZDtBQUNBO0VBQ0Usd0VBQXdFO0FBQzFFO0FBQ0E7RUFDRSxzQkFBc0I7RUFDdEIsb0NBQW9DO0VBQ3BDLHFDQUFxQztFQUNyQyxlQUFlO0VBQ2YsMkJBQTJCO0VBQzNCLHFCQUFxQjtBQUN2QjtBQUNBO0VBQ0UsMkJBQTJCO0VBQzNCLGtDQUFrQztBQUNwQztBQUNBO0VBQ0UsVUFBVTtBQUNaO0FBQ0E7RUFDRSx1QkFBdUI7RUFDdkIsd0JBQXdCO0FBQzFCO0FBQ0E7RUFDRSxhQUFhO0VBQ2IsbUJBQW1CO0VBQ25CLHVCQUF1QjtFQUN2QixzQkFBc0I7RUFDdEIsV0FBVztFQUNYLFlBQVk7RUFDWix1QkFBdUI7QUFDekI7QUFDQTs7RUFFRSxjQUFjO0VBQ2QsWUFBWTtFQUNaLGlCQUFpQjtFQUNqQixrQkFBa0I7RUFDbEIseUJBQXlCO0VBQ3pCLFlBQVk7QUFDZDtBQUNBOztFQUVFLHVEQUF1RDtFQUN2RCx5Q0FBeUM7QUFDM0M7QUFDQTtFQUNFLHVCQUF1QjtBQUN6QjtBQUNBO0VBQ0UscUJBQXFCO0FBQ3ZCO0FBQ0E7RUFDRSxZQUFZO0FBQ2Q7QUFDQTtFQUNFLGtCQUFrQjtFQUNsQixhQUFhO0VBQ2IsVUFBVTtFQUNWLGdDQUFnQztFQUNoQywyRUFBMkU7RUFDM0UsOENBQThDO0VBQzlDLDZCQUE2QjtFQUM3Qix1Q0FBdUM7QUFDekM7QUFDQTtFQUNFLFVBQVU7RUFDVixrQkFBa0I7RUFDbEIsUUFBUTtFQUNSLDhDQUE4QztBQUNoRDtBQUNBO0VBQ0UsV0FBVztFQUNYLGdCQUFnQjtFQUNoQixjQUFjO0FBQ2hCO0FBQ0E7RUFDRSxZQUFZO0VBQ1osY0FBYztFQUNkLHFEQUFxRDtBQUN2RDtBQUNBO0VBQ0UsY0FBYztFQUNkLFlBQVk7RUFDWixxREFBcUQ7QUFDdkQ7QUFDQTtFQUNFLGNBQWM7RUFDZCxZQUFZO0VBQ1oscURBQXFEO0FBQ3ZEO0FBQ0E7RUFDRSxXQUFXO0VBQ1gseUNBQXlDO0VBQ3pDLGtCQUFrQjtFQUNsQix5QkFBeUI7RUFDekIsZ0JBQWdCO0FBQ2xCO0FBQ0E7QUFDQTtJQUNJLGtCQUFrQjtJQUNsQixXQUFXO0lBQ1gsbUJBQW1CO0lBQ25CLHlDQUF5QztJQUN6QyxrQkFBa0I7SUFDbEIseUJBQXlCO0lBQ3pCLGdCQUFnQjtBQUNwQjtBQUNBOztBQUVBLGdCQUFnQjtBQUNoQjs7RUFFRSx5QkFBeUI7QUFDM0I7QUFDQTs7RUFFRSxVQUFVO0FBQ1o7QUFDQTs7RUFFRSxrQkFBa0I7RUFDbEIsVUFBVTtBQUNaO0FBQ0E7Ozs7RUFJRSx5QkFBeUI7QUFDM0I7QUFDQTs7OztFQUlFLFVBQVU7QUFDWjtBQUNBOztFQUVFLHFCQUFxQjtBQUN2QjtBQUNBOztFQUVFLHFCQUFxQjtBQUN2QjtBQUNBO0VBQ0Usa0JBQWtCO0VBQ2xCLE1BQU07RUFDTixxQkFBcUI7RUFDckIseUJBQXlCO0FBQzNCO0FBQ0E7RUFDRSxtQ0FBbUM7RUFDbkMseUJBQXlCO0VBQ3pCLDBFQUEwRTtFQUMxRSxxQkFBcUI7RUFDckIsZ0NBQWdDO0VBQ2hDLCtCQUErQjtBQUNqQztBQUNBO0VBQ0UsbUVBQW1FO0FBQ3JFO0FBQ0E7RUFDRSx1Q0FBdUM7QUFDekM7QUFDQTtBQUNBO0lBQ0ksZ0NBQWdDO0FBQ3BDO0FBQ0E7SUFDSSxvQkFBb0I7QUFDeEI7QUFDQTtBQUNBO0FBQ0E7SUFDSSxVQUFVO0FBQ2Q7QUFDQTtJQUNJLFVBQVU7QUFDZDtBQUNBO0lBQ0ksVUFBVTtBQUNkO0FBQ0EiLCJzb3VyY2VzQ29udGVudCI6WyIvKipcbiAqIFNQRFgtRmlsZUNvcHlyaWdodFRleHQ6IDIwMTkgTmV4dGNsb3VkIEdtYkggYW5kIE5leHRjbG91ZCBjb250cmlidXRvcnNcbiAqIFNQRFgtTGljZW5zZS1JZGVudGlmaWVyOiBBR1BMLTMuMC1vci1sYXRlclxuICovXG4vKipcbiAqIFNQRFgtRmlsZUNvcHlyaWdodFRleHQ6IDIwMjEgTmV4dGNsb3VkIEdtYkggYW5kIE5leHRjbG91ZCBjb250cmlidXRvcnNcbiAqIFNQRFgtTGljZW5zZS1JZGVudGlmaWVyOiBBR1BMLTMuMC1vci1sYXRlclxuICovXG4vKlxuKiBFbnN1cmUgcHJvcGVyIGFsaWdubWVudCBvZiB0aGUgdnVlIG1hdGVyaWFsIGljb25zXG4qL1xuLm1hdGVyaWFsLWRlc2lnbi1pY29uW2RhdGEtdi0yNDUxZDIxMV0ge1xuICBkaXNwbGF5OiBmbGV4O1xuICBhbGlnbi1zZWxmOiBjZW50ZXI7XG4gIGp1c3RpZnktc2VsZjogY2VudGVyO1xuICBhbGlnbi1pdGVtczogY2VudGVyO1xuICBqdXN0aWZ5LWNvbnRlbnQ6IGNlbnRlcjtcbn1cbi5tb2RhbC1tYXNrW2RhdGEtdi0yNDUxZDIxMV0ge1xuICAtLWJhY2tkcm9wLWNvbG9yOiAwLCAwLCAwO1xuICAtLWljb24tc2l6ZTogMjBweDtcbiAgLS1zbGlkZXNob3ctZHVyYXRpb246IHZhcigtLWQ4N2MzNjU0KTtcbiAgcG9zaXRpb246IGZpeGVkO1xuICB6LWluZGV4OiA5OTk4O1xuICB0b3A6IDA7XG4gIGluc2V0LWlubGluZS1zdGFydDogMDtcbiAgZGlzcGxheTogYmxvY2s7XG4gIHdpZHRoOiAxMDAlO1xuICBoZWlnaHQ6IDEwMCU7XG4gIGJhY2tncm91bmQtY29sb3I6IHJnYmEodmFyKC0tYmFja2Ryb3AtY29sb3IpLCAwLjUpO1xufVxuLm1vZGFsLW1hc2stLW9wYXF1ZVtkYXRhLXYtMjQ1MWQyMTFdIHtcbiAgYmFja2dyb3VuZC1jb2xvcjogcmdiYSh2YXIoLS1iYWNrZHJvcC1jb2xvciksIDAuOTIpO1xufVxuLm1vZGFsLW1hc2stLWxpZ2h0W2RhdGEtdi0yNDUxZDIxMV0ge1xuICAtLWJhY2tkcm9wLWNvbG9yOiAyNTUsIDI1NSwgMjU1O1xufVxuLm1vZGFsLWhlYWRlcltkYXRhLXYtMjQ1MWQyMTFdIHtcbiAgcG9zaXRpb246IGFic29sdXRlO1xuICB6LWluZGV4OiAxMDAwMTtcbiAgdG9wOiAwO1xuICBpbnNldC1pbmxpbmU6IDAgMDtcbiAgZGlzcGxheTogZmxleCAhaW1wb3J0YW50O1xuICBhbGlnbi1pdGVtczogY2VudGVyO1xuICBqdXN0aWZ5LWNvbnRlbnQ6IGNlbnRlcjtcbiAgd2lkdGg6IDEwMCU7XG4gIGhlaWdodDogdmFyKC0taGVhZGVyLWhlaWdodCk7XG4gIG92ZXJmbG93OiBoaWRkZW47XG4gIHRyYW5zaXRpb246IG9wYWNpdHkgMjUwbXMsIHZpc2liaWxpdHkgMjUwbXM7XG59XG4ubW9kYWwtaGVhZGVyX19uYW1lW2RhdGEtdi0yNDUxZDIxMV0ge1xuICBvdmVyZmxvdy14OiBoaWRkZW47XG4gIGJveC1zaXppbmc6IGJvcmRlci1ib3g7XG4gIHdpZHRoOiAxMDAlO1xuICBwYWRkaW5nOiAwIGNhbGModmFyKC0tZGVmYXVsdC1jbGlja2FibGUtYXJlYSkgKiAzKSAwIDEycHg7XG4gIHRyYW5zaXRpb246IHBhZGRpbmcgZWFzZSAxMDBtcztcbiAgd2hpdGUtc3BhY2U6IG5vd3JhcDtcbiAgdGV4dC1vdmVyZmxvdzogZWxsaXBzaXM7XG4gIGZvbnQtc2l6ZTogMTZweDtcbiAgbWFyZ2luLWJsb2NrOiAwO1xufVxuQG1lZGlhIG9ubHkgc2NyZWVuIGFuZCAobWluLXdpZHRoOiAxMDI0cHgpIHtcbi5tb2RhbC1oZWFkZXJfX25hbWVbZGF0YS12LTI0NTFkMjExXSB7XG4gICAgcGFkZGluZy1pbmxpbmUtc3RhcnQ6IGNhbGModmFyKC0tZGVmYXVsdC1jbGlja2FibGUtYXJlYSkgKiAzKTtcbiAgICB0ZXh0LWFsaWduOiBjZW50ZXI7XG59XG59XG4ubW9kYWwtaGVhZGVyIC5pY29ucy1tZW51W2RhdGEtdi0yNDUxZDIxMV0ge1xuICBwb3NpdGlvbjogYWJzb2x1dGU7XG4gIGluc2V0LWlubGluZS1lbmQ6IDA7XG4gIGRpc3BsYXk6IGZsZXg7XG4gIGFsaWduLWl0ZW1zOiBjZW50ZXI7XG4gIGp1c3RpZnktY29udGVudDogZmxleC1lbmQ7XG59XG4ubW9kYWwtaGVhZGVyIC5pY29ucy1tZW51IC5oZWFkZXItY2xvc2VbZGF0YS12LTI0NTFkMjExXSB7XG4gIGRpc3BsYXk6IGZsZXg7XG4gIGFsaWduLWl0ZW1zOiBjZW50ZXI7XG4gIGp1c3RpZnktY29udGVudDogY2VudGVyO1xuICBib3gtc2l6aW5nOiBib3JkZXItYm94O1xuICBtYXJnaW46IGNhbGMoKHZhcigtLWhlYWRlci1oZWlnaHQpIC0gdmFyKC0tZGVmYXVsdC1jbGlja2FibGUtYXJlYSkpIC8gMik7XG4gIHBhZGRpbmc6IDA7XG59XG4ubW9kYWwtaGVhZGVyIC5pY29ucy1tZW51IC5wbGF5LXBhdXNlLWljb25zW2RhdGEtdi0yNDUxZDIxMV0ge1xuICBwb3NpdGlvbjogcmVsYXRpdmU7XG4gIHdpZHRoOiB2YXIoLS1oZWFkZXItaGVpZ2h0KTtcbiAgaGVpZ2h0OiB2YXIoLS1oZWFkZXItaGVpZ2h0KTtcbiAgbWFyZ2luOiAwO1xuICBwYWRkaW5nOiAwO1xuICBjdXJzb3I6IHBvaW50ZXI7XG4gIGJvcmRlcjogbm9uZTtcbiAgYmFja2dyb3VuZC1jb2xvcjogdHJhbnNwYXJlbnQ7XG59XG4ubW9kYWwtaGVhZGVyIC5pY29ucy1tZW51IC5wbGF5LXBhdXNlLWljb25zOmhvdmVyIC5wbGF5LXBhdXNlLWljb25zX19wbGF5W2RhdGEtdi0yNDUxZDIxMV0sXG4ubW9kYWwtaGVhZGVyIC5pY29ucy1tZW51IC5wbGF5LXBhdXNlLWljb25zOmhvdmVyIC5wbGF5LXBhdXNlLWljb25zX19wYXVzZVtkYXRhLXYtMjQ1MWQyMTFdLCAubW9kYWwtaGVhZGVyIC5pY29ucy1tZW51IC5wbGF5LXBhdXNlLWljb25zOmZvY3VzIC5wbGF5LXBhdXNlLWljb25zX19wbGF5W2RhdGEtdi0yNDUxZDIxMV0sXG4ubW9kYWwtaGVhZGVyIC5pY29ucy1tZW51IC5wbGF5LXBhdXNlLWljb25zOmZvY3VzIC5wbGF5LXBhdXNlLWljb25zX19wYXVzZVtkYXRhLXYtMjQ1MWQyMTFdIHtcbiAgb3BhY2l0eTogMTtcbiAgYm9yZGVyLXJhZGl1czogY2FsYyh2YXIoLS1kZWZhdWx0LWNsaWNrYWJsZS1hcmVhKSAvIDIpO1xuICBiYWNrZ3JvdW5kLWNvbG9yOiByZ2JhKDEyNywgMTI3LCAxMjcsIDAuMjUpO1xufVxuLm1vZGFsLWhlYWRlciAuaWNvbnMtbWVudSAucGxheS1wYXVzZS1pY29uc19fcGxheVtkYXRhLXYtMjQ1MWQyMTFdLCAubW9kYWwtaGVhZGVyIC5pY29ucy1tZW51IC5wbGF5LXBhdXNlLWljb25zX19wYXVzZVtkYXRhLXYtMjQ1MWQyMTFdIHtcbiAgYm94LXNpemluZzogYm9yZGVyLWJveDtcbiAgd2lkdGg6IHZhcigtLWRlZmF1bHQtY2xpY2thYmxlLWFyZWEpO1xuICBoZWlnaHQ6IHZhcigtLWRlZmF1bHQtY2xpY2thYmxlLWFyZWEpO1xuICBtYXJnaW46IGNhbGMoKHZhcigtLWhlYWRlci1oZWlnaHQpIC0gdmFyKC0tZGVmYXVsdC1jbGlja2FibGUtYXJlYSkpIC8gMik7XG4gIGN1cnNvcjogcG9pbnRlcjtcbiAgb3BhY2l0eTogMC43O1xufVxuLm1vZGFsLWhlYWRlciAuaWNvbnMtbWVudVtkYXRhLXYtMjQ1MWQyMTFdICAuYWN0aW9uLWl0ZW0ge1xuICBtYXJnaW46IGNhbGMoKHZhcigtLWhlYWRlci1oZWlnaHQpIC0gdmFyKC0tZGVmYXVsdC1jbGlja2FibGUtYXJlYSkpIC8gMik7XG59XG4ubW9kYWwtaGVhZGVyIC5pY29ucy1tZW51W2RhdGEtdi0yNDUxZDIxMV0gIC5hY3Rpb24taXRlbS0tc2luZ2xlIHtcbiAgYm94LXNpemluZzogYm9yZGVyLWJveDtcbiAgd2lkdGg6IHZhcigtLWRlZmF1bHQtY2xpY2thYmxlLWFyZWEpO1xuICBoZWlnaHQ6IHZhcigtLWRlZmF1bHQtY2xpY2thYmxlLWFyZWEpO1xuICBjdXJzb3I6IHBvaW50ZXI7XG4gIGJhY2tncm91bmQtcG9zaXRpb246IGNlbnRlcjtcbiAgYmFja2dyb3VuZC1zaXplOiAyMnB4O1xufVxuLm1vZGFsLWhlYWRlciAuaWNvbnMtbWVudSAuaGVhZGVyLWFjdGlvbnNbZGF0YS12LTI0NTFkMjExXSBidXR0b246Zm9jdXMtdmlzaWJsZSB7XG4gIGJveC1zaGFkb3c6IG5vbmUgIWltcG9ydGFudDtcbiAgb3V0bGluZTogMnB4IHNvbGlkICNmZmYgIWltcG9ydGFudDtcbn1cbi5tb2RhbC1oZWFkZXIgLmljb25zLW1lbnVbZGF0YS12LTI0NTFkMjExXSAuYWN0aW9uLWl0ZW1fX21lbnV0b2dnbGUge1xuICBwYWRkaW5nOiAwO1xufVxuLm1vZGFsLWhlYWRlciAuaWNvbnMtbWVudVtkYXRhLXYtMjQ1MWQyMTFdIC5hY3Rpb24taXRlbV9fbWVudXRvZ2dsZSBzcGFuLCAubW9kYWwtaGVhZGVyIC5pY29ucy1tZW51W2RhdGEtdi0yNDUxZDIxMV0gLmFjdGlvbi1pdGVtX19tZW51dG9nZ2xlIHN2ZyB7XG4gIHdpZHRoOiB2YXIoLS1pY29uLXNpemUpO1xuICBoZWlnaHQ6IHZhcigtLWljb24tc2l6ZSk7XG59XG4ubW9kYWwtd3JhcHBlcltkYXRhLXYtMjQ1MWQyMTFdIHtcbiAgZGlzcGxheTogZmxleDtcbiAgYWxpZ24taXRlbXM6IGNlbnRlcjtcbiAganVzdGlmeS1jb250ZW50OiBjZW50ZXI7XG4gIGJveC1zaXppbmc6IGJvcmRlci1ib3g7XG4gIHdpZHRoOiAxMDAlO1xuICBoZWlnaHQ6IDEwMCU7XG4gIC8qIE5hdmlnYXRpb24gYnV0dG9ucyAqL1xufVxuLm1vZGFsLXdyYXBwZXIgLnByZXZbZGF0YS12LTI0NTFkMjExXSxcbi5tb2RhbC13cmFwcGVyIC5uZXh0W2RhdGEtdi0yNDUxZDIxMV0ge1xuICB6LWluZGV4OiAxMDAwMDtcbiAgaGVpZ2h0OiAzNXZoO1xuICBtaW4taGVpZ2h0OiAzMDBweDtcbiAgcG9zaXRpb246IGFic29sdXRlO1xuICB0cmFuc2l0aW9uOiBvcGFjaXR5IDI1MG1zO1xuICBjb2xvcjogd2hpdGU7XG59XG4ubW9kYWwtd3JhcHBlciAucHJldltkYXRhLXYtMjQ1MWQyMTFdOmZvY3VzLXZpc2libGUsXG4ubW9kYWwtd3JhcHBlciAubmV4dFtkYXRhLXYtMjQ1MWQyMTFdOmZvY3VzLXZpc2libGUge1xuICBib3gtc2hhZG93OiAwIDAgMCAycHggdmFyKC0tY29sb3ItcHJpbWFyeS1lbGVtZW50LXRleHQpO1xuICBiYWNrZ3JvdW5kLWNvbG9yOiB2YXIoLS1jb2xvci1ib3gtc2hhZG93KTtcbn1cbi5tb2RhbC13cmFwcGVyIC5wcmV2W2RhdGEtdi0yNDUxZDIxMV0ge1xuICBpbnNldC1pbmxpbmUtc3RhcnQ6IDJweDtcbn1cbi5tb2RhbC13cmFwcGVyIC5uZXh0W2RhdGEtdi0yNDUxZDIxMV0ge1xuICBpbnNldC1pbmxpbmUtZW5kOiAycHg7XG59XG4ubW9kYWwtd3JhcHBlcltkYXRhLXYtMjQ1MWQyMTFdIHtcbiAgLyogQ29udGVudCAqL1xufVxuLm1vZGFsLXdyYXBwZXIgLm1vZGFsLWNvbnRhaW5lcltkYXRhLXYtMjQ1MWQyMTFdIHtcbiAgcG9zaXRpb246IHJlbGF0aXZlO1xuICBkaXNwbGF5OiBmbGV4O1xuICBwYWRkaW5nOiAwO1xuICB0cmFuc2l0aW9uOiB0cmFuc2Zvcm0gMzAwbXMgZWFzZTtcbiAgYm9yZGVyLXJhZGl1czogdmFyKC0tYm9yZGVyLXJhZGl1cy1jb250YWluZXIsIHZhcigtLWJvcmRlci1yYWRpdXMtcm91bmRlZCkpO1xuICBiYWNrZ3JvdW5kLWNvbG9yOiB2YXIoLS1jb2xvci1tYWluLWJhY2tncm91bmQpO1xuICBjb2xvcjogdmFyKC0tY29sb3ItbWFpbi10ZXh0KTtcbiAgYm94LXNoYWRvdzogMCAwIDQwcHggcmdiYSgwLCAwLCAwLCAwLjIpO1xufVxuLm1vZGFsLXdyYXBwZXIgLm1vZGFsLWNvbnRhaW5lcl9fY2xvc2VbZGF0YS12LTI0NTFkMjExXSB7XG4gIHotaW5kZXg6IDE7XG4gIHBvc2l0aW9uOiBhYnNvbHV0ZTtcbiAgdG9wOiA0cHg7XG4gIGluc2V0LWlubGluZS1lbmQ6IHZhcigtLWRlZmF1bHQtZ3JpZC1iYXNlbGluZSk7XG59XG4ubW9kYWwtd3JhcHBlciAubW9kYWwtY29udGFpbmVyX19jb250ZW50W2RhdGEtdi0yNDUxZDIxMV0ge1xuICB3aWR0aDogMTAwJTtcbiAgbWluLWhlaWdodDogNTJweDtcbiAgb3ZlcmZsb3c6IGF1dG87XG59XG4ubW9kYWwtd3JhcHBlci0tc21hbGwgPiAubW9kYWwtY29udGFpbmVyW2RhdGEtdi0yNDUxZDIxMV0ge1xuICB3aWR0aDogNDAwcHg7XG4gIG1heC13aWR0aDogOTAlO1xuICBtYXgtaGVpZ2h0OiBtaW4oOTAlLCAxMDAlIC0gMiAqIHZhcigtLWhlYWRlci1oZWlnaHQpKTtcbn1cbi5tb2RhbC13cmFwcGVyLS1ub3JtYWwgPiAubW9kYWwtY29udGFpbmVyW2RhdGEtdi0yNDUxZDIxMV0ge1xuICBtYXgtd2lkdGg6IDkwJTtcbiAgd2lkdGg6IDYwMHB4O1xuICBtYXgtaGVpZ2h0OiBtaW4oOTAlLCAxMDAlIC0gMiAqIHZhcigtLWhlYWRlci1oZWlnaHQpKTtcbn1cbi5tb2RhbC13cmFwcGVyLS1sYXJnZSA+IC5tb2RhbC1jb250YWluZXJbZGF0YS12LTI0NTFkMjExXSB7XG4gIG1heC13aWR0aDogOTAlO1xuICB3aWR0aDogOTAwcHg7XG4gIG1heC1oZWlnaHQ6IG1pbig5MCUsIDEwMCUgLSAyICogdmFyKC0taGVhZGVyLWhlaWdodCkpO1xufVxuLm1vZGFsLXdyYXBwZXItLWZ1bGwgPiAubW9kYWwtY29udGFpbmVyW2RhdGEtdi0yNDUxZDIxMV0ge1xuICB3aWR0aDogMTAwJTtcbiAgaGVpZ2h0OiBjYWxjKDEwMCUgLSB2YXIoLS1oZWFkZXItaGVpZ2h0KSk7XG4gIHBvc2l0aW9uOiBhYnNvbHV0ZTtcbiAgdG9wOiB2YXIoLS1oZWFkZXItaGVpZ2h0KTtcbiAgYm9yZGVyLXJhZGl1czogMDtcbn1cbkBtZWRpYSBvbmx5IHNjcmVlbiBhbmQgKChtYXgtd2lkdGg6IDUxMnB4KSBvciAobWF4LWhlaWdodDogNDAwcHgpKSB7XG4ubW9kYWwtd3JhcHBlciAubW9kYWwtY29udGFpbmVyW2RhdGEtdi0yNDUxZDIxMV0ge1xuICAgIG1heC13aWR0aDogaW5pdGlhbDtcbiAgICB3aWR0aDogMTAwJTtcbiAgICBtYXgtaGVpZ2h0OiBpbml0aWFsO1xuICAgIGhlaWdodDogY2FsYygxMDAlIC0gdmFyKC0taGVhZGVyLWhlaWdodCkpO1xuICAgIHBvc2l0aW9uOiBhYnNvbHV0ZTtcbiAgICB0b3A6IHZhcigtLWhlYWRlci1oZWlnaHQpO1xuICAgIGJvcmRlci1yYWRpdXM6IDA7XG59XG59XG5cbi8qIFRSQU5TSVRJT05TICovXG4uZmFkZS1lbnRlci1hY3RpdmVbZGF0YS12LTI0NTFkMjExXSxcbi5mYWRlLWxlYXZlLWFjdGl2ZVtkYXRhLXYtMjQ1MWQyMTFdIHtcbiAgdHJhbnNpdGlvbjogb3BhY2l0eSAyNTBtcztcbn1cbi5mYWRlLWVudGVyW2RhdGEtdi0yNDUxZDIxMV0sXG4uZmFkZS1sZWF2ZS10b1tkYXRhLXYtMjQ1MWQyMTFdIHtcbiAgb3BhY2l0eTogMDtcbn1cbi5mYWRlLXZpc2liaWxpdHktZW50ZXJbZGF0YS12LTI0NTFkMjExXSxcbi5mYWRlLXZpc2liaWxpdHktbGVhdmUtdG9bZGF0YS12LTI0NTFkMjExXSB7XG4gIHZpc2liaWxpdHk6IGhpZGRlbjtcbiAgb3BhY2l0eTogMDtcbn1cbi5tb2RhbC1pbi1lbnRlci1hY3RpdmVbZGF0YS12LTI0NTFkMjExXSxcbi5tb2RhbC1pbi1sZWF2ZS1hY3RpdmVbZGF0YS12LTI0NTFkMjExXSxcbi5tb2RhbC1vdXQtZW50ZXItYWN0aXZlW2RhdGEtdi0yNDUxZDIxMV0sXG4ubW9kYWwtb3V0LWxlYXZlLWFjdGl2ZVtkYXRhLXYtMjQ1MWQyMTFdIHtcbiAgdHJhbnNpdGlvbjogb3BhY2l0eSAyNTBtcztcbn1cbi5tb2RhbC1pbi1lbnRlcltkYXRhLXYtMjQ1MWQyMTFdLFxuLm1vZGFsLWluLWxlYXZlLXRvW2RhdGEtdi0yNDUxZDIxMV0sXG4ubW9kYWwtb3V0LWVudGVyW2RhdGEtdi0yNDUxZDIxMV0sXG4ubW9kYWwtb3V0LWxlYXZlLXRvW2RhdGEtdi0yNDUxZDIxMV0ge1xuICBvcGFjaXR5OiAwO1xufVxuLm1vZGFsLWluLWVudGVyIC5tb2RhbC1jb250YWluZXJbZGF0YS12LTI0NTFkMjExXSxcbi5tb2RhbC1pbi1sZWF2ZS10byAubW9kYWwtY29udGFpbmVyW2RhdGEtdi0yNDUxZDIxMV0ge1xuICB0cmFuc2Zvcm06IHNjYWxlKDAuOSk7XG59XG4ubW9kYWwtb3V0LWVudGVyIC5tb2RhbC1jb250YWluZXJbZGF0YS12LTI0NTFkMjExXSxcbi5tb2RhbC1vdXQtbGVhdmUtdG8gLm1vZGFsLWNvbnRhaW5lcltkYXRhLXYtMjQ1MWQyMTFdIHtcbiAgdHJhbnNmb3JtOiBzY2FsZSgxLjEpO1xufVxuLm1vZGFsLW1hc2sgLnBsYXktcGF1c2UtaWNvbnMgLnByb2dyZXNzLXJpbmdbZGF0YS12LTI0NTFkMjExXSB7XG4gIHBvc2l0aW9uOiBhYnNvbHV0ZTtcbiAgdG9wOiAwO1xuICBpbnNldC1pbmxpbmUtc3RhcnQ6IDA7XG4gIHRyYW5zZm9ybTogcm90YXRlKC05MGRlZyk7XG59XG4ubW9kYWwtbWFzayAucGxheS1wYXVzZS1pY29ucyAucHJvZ3Jlc3MtcmluZyAucHJvZ3Jlc3MtcmluZ19fY2lyY2xlW2RhdGEtdi0yNDUxZDIxMV0ge1xuICB0cmFuc2l0aW9uOiAxMDBtcyBzdHJva2UtZGFzaG9mZnNldDtcbiAgdHJhbnNmb3JtLW9yaWdpbjogNTAlIDUwJTtcbiAgYW5pbWF0aW9uOiBwcm9ncmVzc3JpbmctMjQ1MWQyMTEgbGluZWFyIHZhcigtLXNsaWRlc2hvdy1kdXJhdGlvbikgaW5maW5pdGU7XG4gIHN0cm9rZS1saW5lY2FwOiByb3VuZDtcbiAgc3Ryb2tlLWRhc2hvZmZzZXQ6IDk0LjI0Nzc3OTYwNzc7XG4gIHN0cm9rZS1kYXNoYXJyYXk6IDk0LjI0Nzc3OTYwNzc7XG59XG4ubW9kYWwtbWFzayAucGxheS1wYXVzZS1pY29ucy0tcGF1c2VkIC5pY29uLXBhdXNlW2RhdGEtdi0yNDUxZDIxMV0ge1xuICBhbmltYXRpb246IGJyZWF0aC0yNDUxZDIxMSAycyBjdWJpYy1iZXppZXIoMC40LCAwLCAwLjIsIDEpIGluZmluaXRlO1xufVxuLm1vZGFsLW1hc2sgLnBsYXktcGF1c2UtaWNvbnMtLXBhdXNlZCAucHJvZ3Jlc3MtcmluZ19fY2lyY2xlW2RhdGEtdi0yNDUxZDIxMV0ge1xuICBhbmltYXRpb24tcGxheS1zdGF0ZTogcGF1c2VkICFpbXBvcnRhbnQ7XG59XG5Aa2V5ZnJhbWVzIHByb2dyZXNzcmluZy0yNDUxZDIxMSB7XG5mcm9tIHtcbiAgICBzdHJva2UtZGFzaG9mZnNldDogOTQuMjQ3Nzc5NjA3Nztcbn1cbnRvIHtcbiAgICBzdHJva2UtZGFzaG9mZnNldDogMDtcbn1cbn1cbkBrZXlmcmFtZXMgYnJlYXRoLTI0NTFkMjExIHtcbjAlIHtcbiAgICBvcGFjaXR5OiAxO1xufVxuNTAlIHtcbiAgICBvcGFjaXR5OiAwO1xufVxuMTAwJSB7XG4gICAgb3BhY2l0eTogMTtcbn1cbn0iXSwic291cmNlUm9vdCI6IiJ9 */</style><style>/**
* SPDX-FileCopyrightText: 2019 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/**
* SPDX-FileCopyrightText: 2021 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/*
* Ensure proper alignment of the vue material icons
*/
.material-design-icon[data-v-cf2bf155] {
display: flex;
align-self: center;
justify-self: center;
align-items: center;
justify-content: center;
}
.action-items[data-v-cf2bf155] {
display: flex;
align-items: center;
gap: calc((var(--default-clickable-area) - 16px) / 2 / 2);
}
.action-item[data-v-cf2bf155] {
--open-background-color: var(--color-background-hover, $action-background-hover);
position: relative;
display: inline-block;
}
.action-item.action-item--primary[data-v-cf2bf155] {
--open-background-color: var(--color-primary-element-hover);
}
.action-item.action-item--secondary[data-v-cf2bf155] {
--open-background-color: var(--color-primary-element-light-hover);
}
.action-item.action-item--error[data-v-cf2bf155] {
--open-background-color: var(--color-error-hover);
}
.action-item.action-item--warning[data-v-cf2bf155] {
--open-background-color: var(--color-warning-hover);
}
.action-item.action-item--success[data-v-cf2bf155] {
--open-background-color: var(--color-success-hover);
}
.action-item.action-item--tertiary-no-background[data-v-cf2bf155] {
--open-background-color: transparent;
}
.action-item.action-item--open .action-item__menutoggle[data-v-cf2bf155] {
background-color: var(--open-background-color);
}
.action-item__menutoggle__icon[data-v-cf2bf155] {
width: 20px;
height: 20px;
object-fit: contain;
}/**
* SPDX-FileCopyrightText: 2019 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/**
* SPDX-FileCopyrightText: 2021 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/*
* Ensure proper alignment of the vue material icons
*/
.material-design-icon {
display: flex;
align-self: center;
justify-self: center;
align-items: center;
justify-content: center;
}
.v-popper--theme-nc-popover-8.v-popper__popper.action-item__popper .v-popper__wrapper {
border-radius: var(--border-radius-large);
}
.v-popper--theme-nc-popover-8.v-popper__popper.action-item__popper .v-popper__wrapper .v-popper__inner {
border-radius: var(--border-radius-large);
padding: 4px;
max-height: calc(100vh - var(--header-height));
overflow: auto;
}
/*# sourceMappingURL=data:application/json;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIndlYnBhY2s6Ly8uL25vZGVfbW9kdWxlcy9AbmV4dGNsb3VkL3Z1ZS9kaXN0L2Fzc2V0cy9OY0FjdGlvbnMtQ1Z3MVNtQnUuY3NzIl0sIm5hbWVzIjpbXSwibWFwcGluZ3MiOiJBQUFBOzs7RUFHRTtBQUNGOzs7RUFHRTtBQUNGOztDQUVDO0FBQ0Q7RUFDRSxhQUFhO0VBQ2Isa0JBQWtCO0VBQ2xCLG9CQUFvQjtFQUNwQixtQkFBbUI7RUFDbkIsdUJBQXVCO0FBQ3pCO0FBQ0E7RUFDRSxhQUFhO0VBQ2IsbUJBQW1CO0VBQ25CLHlEQUF5RDtBQUMzRDtBQUNBO0VBQ0UsZ0ZBQWdGO0VBQ2hGLGtCQUFrQjtFQUNsQixxQkFBcUI7QUFDdkI7QUFDQTtFQUNFLDJEQUEyRDtBQUM3RDtBQUNBO0VBQ0UsaUVBQWlFO0FBQ25FO0FBQ0E7RUFDRSxpREFBaUQ7QUFDbkQ7QUFDQTtFQUNFLG1EQUFtRDtBQUNyRDtBQUNBO0VBQ0UsbURBQW1EO0FBQ3JEO0FBQ0E7RUFDRSxvQ0FBb0M7QUFDdEM7QUFDQTtFQUNFLDhDQUE4QztBQUNoRDtBQUNBO0VBQ0UsV0FBVztFQUNYLFlBQVk7RUFDWixtQkFBbUI7QUFDckIsQ0FBQzs7O0VBR0M7QUFDRjs7O0VBR0U7QUFDRjs7Q0FFQztBQUNEO0VBQ0UsYUFBYTtFQUNiLGtCQUFrQjtFQUNsQixvQkFBb0I7RUFDcEIsbUJBQW1CO0VBQ25CLHVCQUF1QjtBQUN6QjtBQUNBO0VBQ0UseUNBQXlDO0FBQzNDO0FBQ0E7RUFDRSx5Q0FBeUM7RUFDekMsWUFBWTtFQUNaLDhDQUE4QztFQUM5QyxjQUFjO0FBQ2hCIiwic291cmNlc0NvbnRlbnQiOlsiLyoqXG4gKiBTUERYLUZpbGVDb3B5cmlnaHRUZXh0OiAyMDE5IE5leHRjbG91ZCBHbWJIIGFuZCBOZXh0Y2xvdWQgY29udHJpYnV0b3JzXG4gKiBTUERYLUxpY2Vuc2UtSWRlbnRpZmllcjogQUdQTC0zLjAtb3ItbGF0ZXJcbiAqL1xuLyoqXG4gKiBTUERYLUZpbGVDb3B5cmlnaHRUZXh0OiAyMDIxIE5leHRjbG91ZCBHbWJIIGFuZCBOZXh0Y2xvdWQgY29udHJpYnV0b3JzXG4gKiBTUERYLUxpY2Vuc2UtSWRlbnRpZmllcjogQUdQTC0zLjAtb3ItbGF0ZXJcbiAqL1xuLypcbiogRW5zdXJlIHByb3BlciBhbGlnbm1lbnQgb2YgdGhlIHZ1ZSBtYXRlcmlhbCBpY29uc1xuKi9cbi5tYXRlcmlhbC1kZXNpZ24taWNvbltkYXRhLXYtY2YyYmYxNTVdIHtcbiAgZGlzcGxheTogZmxleDtcbiAgYWxpZ24tc2VsZjogY2VudGVyO1xuICBqdXN0aWZ5LXNlbGY6IGNlbnRlcjtcbiAgYWxpZ24taXRlbXM6IGNlbnRlcjtcbiAganVzdGlmeS1jb250ZW50OiBjZW50ZXI7XG59XG4uYWN0aW9uLWl0ZW1zW2RhdGEtdi1jZjJiZjE1NV0ge1xuICBkaXNwbGF5OiBmbGV4O1xuICBhbGlnbi1pdGVtczogY2VudGVyO1xuICBnYXA6IGNhbGMoKHZhcigtLWRlZmF1bHQtY2xpY2thYmxlLWFyZWEpIC0gMTZweCkgLyAyIC8gMik7XG59XG4uYWN0aW9uLWl0ZW1bZGF0YS12LWNmMmJmMTU1XSB7XG4gIC0tb3Blbi1iYWNrZ3JvdW5kLWNvbG9yOiB2YXIoLS1jb2xvci1iYWNrZ3JvdW5kLWhvdmVyLCAkYWN0aW9uLWJhY2tncm91bmQtaG92ZXIpO1xuICBwb3NpdGlvbjogcmVsYXRpdmU7XG4gIGRpc3BsYXk6IGlubGluZS1ibG9jaztcbn1cbi5hY3Rpb24taXRlbS5hY3Rpb24taXRlbS0tcHJpbWFyeVtkYXRhLXYtY2YyYmYxNTVdIHtcbiAgLS1vcGVuLWJhY2tncm91bmQtY29sb3I6IHZhcigtLWNvbG9yLXByaW1hcnktZWxlbWVudC1ob3Zlcik7XG59XG4uYWN0aW9uLWl0ZW0uYWN0aW9uLWl0ZW0tLXNlY29uZGFyeVtkYXRhLXYtY2YyYmYxNTVdIHtcbiAgLS1vcGVuLWJhY2tncm91bmQtY29sb3I6IHZhcigtLWNvbG9yLXByaW1hcnktZWxlbWVudC1saWdodC1ob3Zlcik7XG59XG4uYWN0aW9uLWl0ZW0uYWN0aW9uLWl0ZW0tLWVycm9yW2RhdGEtdi1jZjJiZjE1NV0ge1xuICAtLW9wZW4tYmFja2dyb3VuZC1jb2xvcjogdmFyKC0tY29sb3ItZXJyb3ItaG92ZXIpO1xufVxuLmFjdGlvbi1pdGVtLmFjdGlvbi1pdGVtLS13YXJuaW5nW2RhdGEtdi1jZjJiZjE1NV0ge1xuICAtLW9wZW4tYmFja2dyb3VuZC1jb2xvcjogdmFyKC0tY29sb3Itd2FybmluZy1ob3Zlcik7XG59XG4uYWN0aW9uLWl0ZW0uYWN0aW9uLWl0ZW0tLXN1Y2Nlc3NbZGF0YS12LWNmMmJmMTU1XSB7XG4gIC0tb3Blbi1iYWNrZ3JvdW5kLWNvbG9yOiB2YXIoLS1jb2xvci1zdWNjZXNzLWhvdmVyKTtcbn1cbi5hY3Rpb24taXRlbS5hY3Rpb24taXRlbS0tdGVydGlhcnktbm8tYmFja2dyb3VuZFtkYXRhLXYtY2YyYmYxNTVdIHtcbiAgLS1vcGVuLWJhY2tncm91bmQtY29sb3I6IHRyYW5zcGFyZW50O1xufVxuLmFjdGlvbi1pdGVtLmFjdGlvbi1pdGVtLS1vcGVuIC5hY3Rpb24taXRlbV9fbWVudXRvZ2dsZVtkYXRhLXYtY2YyYmYxNTVdIHtcbiAgYmFja2dyb3VuZC1jb2xvcjogdmFyKC0tb3Blbi1iYWNrZ3JvdW5kLWNvbG9yKTtcbn1cbi5hY3Rpb24taXRlbV9fbWVudXRvZ2dsZV9faWNvbltkYXRhLXYtY2YyYmYxNTVdIHtcbiAgd2lkdGg6IDIwcHg7XG4gIGhlaWdodDogMjBweDtcbiAgb2JqZWN0LWZpdDogY29udGFpbjtcbn0vKipcbiAqIFNQRFgtRmlsZUNvcHlyaWdodFRleHQ6IDIwMTkgTmV4dGNsb3VkIEdtYkggYW5kIE5leHRjbG91ZCBjb250cmlidXRvcnNcbiAqIFNQRFgtTGljZW5zZS1JZGVudGlmaWVyOiBBR1BMLTMuMC1vci1sYXRlclxuICovXG4vKipcbiAqIFNQRFgtRmlsZUNvcHlyaWdodFRleHQ6IDIwMjEgTmV4dGNsb3VkIEdtYkggYW5kIE5leHRjbG91ZCBjb250cmlidXRvcnNcbiAqIFNQRFgtTGljZW5zZS1JZGVudGlmaWVyOiBBR1BMLTMuMC1vci1sYXRlclxuICovXG4vKlxuKiBFbnN1cmUgcHJvcGVyIGFsaWdubWVudCBvZiB0aGUgdnVlIG1hdGVyaWFsIGljb25zXG4qL1xuLm1hdGVyaWFsLWRlc2lnbi1pY29uIHtcbiAgZGlzcGxheTogZmxleDtcbiAgYWxpZ24tc2VsZjogY2VudGVyO1xuICBqdXN0aWZ5LXNlbGY6IGNlbnRlcjtcbiAgYWxpZ24taXRlbXM6IGNlbnRlcjtcbiAganVzdGlmeS1jb250ZW50OiBjZW50ZXI7XG59XG4udi1wb3BwZXItLXRoZW1lLW5jLXBvcG92ZXItOC52LXBvcHBlcl9fcG9wcGVyLmFjdGlvbi1pdGVtX19wb3BwZXIgLnYtcG9wcGVyX193cmFwcGVyIHtcbiAgYm9yZGVyLXJhZGl1czogdmFyKC0tYm9yZGVyLXJhZGl1cy1sYXJnZSk7XG59XG4udi1wb3BwZXItLXRoZW1lLW5jLXBvcG92ZXItOC52LXBvcHBlcl9fcG9wcGVyLmFjdGlvbi1pdGVtX19wb3BwZXIgLnYtcG9wcGVyX193cmFwcGVyIC52LXBvcHBlcl9faW5uZXIge1xuICBib3JkZXItcmFkaXVzOiB2YXIoLS1ib3JkZXItcmFkaXVzLWxhcmdlKTtcbiAgcGFkZGluZzogNHB4O1xuICBtYXgtaGVpZ2h0OiBjYWxjKDEwMHZoIC0gdmFyKC0taGVhZGVyLWhlaWdodCkpO1xuICBvdmVyZmxvdzogYXV0bztcbn0iXSwic291cmNlUm9vdCI6IiJ9 */</style><style>/**
* SPDX-FileCopyrightText: 2019 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/**
* SPDX-FileCopyrightText: 2021 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/*
* Ensure proper alignment of the vue material icons
*/
._material-design-icon_hdy45_12 {
display: flex;
align-self: center;
justify-self: center;
align-items: center;
justify-content: center;
}
._ncPopover_hdy45_20.v-popper--theme-nc-popover-8 .resize-observer {
position: absolute;
top: 0;
/* stylelint-disable-next-line csstools/use-logical */ /* upstream logic */
left: 0;
z-index: -1;
width: 100%;
height: 100%;
border: none;
background-color: transparent;
pointer-events: none;
display: block;
overflow: hidden;
opacity: 0;
}
._ncPopover_hdy45_20.v-popper--theme-nc-popover-8 .resize-observer object {
display: block;
position: absolute;
top: 0;
/* stylelint-disable-next-line csstools/use-logical */ /* upstream logic */
left: 0;
height: 100%;
width: 100%;
overflow: hidden;
pointer-events: none;
z-index: -1;
}
._ncPopover_hdy45_20.v-popper--theme-nc-popover-8.v-popper__popper {
z-index: 100000;
top: 0;
/* stylelint-disable-next-line csstools/use-logical */ /* upstream logic */
left: 0;
display: block !important;
}
._ncPopover_hdy45_20.v-popper--theme-nc-popover-8.v-popper__popper .v-popper__wrapper {
/*
* In theory, "filter: drop-shadow" would look better here with arrow shadow.
* In fact, in results in a blurry popover in Chromium on scaling.
* The hypothesis is that "filter" creates a new composition layer,
* and with GPU acceleration requires the previous layers content to be rasterized.
* In combination with translate3d from floating-vue, it makes Chromium to first render and rasterize the popover
* and then apply scaling, which results in a blurry popover.
*/
box-shadow: 0 1px 10px var(--color-box-shadow);
border-radius: var(--border-radius-large);
}
._ncPopover_hdy45_20.v-popper--theme-nc-popover-8.v-popper__popper .v-popper__inner {
padding: 0;
color: var(--color-main-text);
border-radius: var(--border-radius-large);
overflow: hidden;
background: var(--color-main-background);
}
._ncPopover_hdy45_20.v-popper--theme-nc-popover-8.v-popper__popper .v-popper__arrow-container {
position: absolute;
z-index: 1;
width: 0;
height: 0;
border-style: solid;
border-color: transparent;
border-width: 10px;
}
._ncPopover_hdy45_20.v-popper--theme-nc-popover-8.v-popper__popper[data-popper-placement^=top] .v-popper__arrow-container {
bottom: -9px;
/* stylelint-disable-next-line csstools/use-logical */ /* upstream logic */
border-bottom-width: 0;
/* stylelint-disable-next-line csstools/use-logical */ /* upstream logic */
border-top-color: var(--color-main-background);
}
._ncPopover_hdy45_20.v-popper--theme-nc-popover-8.v-popper__popper[data-popper-placement^=bottom] .v-popper__arrow-container {
top: -9px;
/* stylelint-disable-next-line csstools/use-logical */ /* upstream logic */
border-top-width: 0;
/* stylelint-disable-next-line csstools/use-logical */ /* upstream logic */
border-bottom-color: var(--color-main-background);
}
._ncPopover_hdy45_20.v-popper--theme-nc-popover-8.v-popper__popper[data-popper-placement^=right] .v-popper__arrow-container {
/* stylelint-disable-next-line csstools/use-logical */ /* upstream logic */
left: -9px;
/* stylelint-disable-next-line csstools/use-logical */ /* upstream logic */
border-left-width: 0;
/* stylelint-disable-next-line csstools/use-logical */ /* upstream logic */
border-right-color: var(--color-main-background);
}
._ncPopover_hdy45_20.v-popper--theme-nc-popover-8.v-popper__popper[data-popper-placement^=left] .v-popper__arrow-container {
/* stylelint-disable-next-line csstools/use-logical */ /* upstream logic */
right: -9px;
/* stylelint-disable-next-line csstools/use-logical */ /* upstream logic */
border-right-width: 0;
/* stylelint-disable-next-line csstools/use-logical */ /* upstream logic */
border-left-color: var(--color-main-background);
}
._ncPopover_hdy45_20.v-popper--theme-nc-popover-8.v-popper__popper[aria-hidden=true] {
visibility: hidden;
transition: opacity var(--animation-quick), visibility var(--animation-quick);
opacity: 0;
}
._ncPopover_hdy45_20.v-popper--theme-nc-popover-8.v-popper__popper[aria-hidden=false] {
visibility: visible;
transition: opacity var(--animation-quick);
opacity: 1;
}
/*# sourceMappingURL=data:application/json;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIndlYnBhY2s6Ly8uL25vZGVfbW9kdWxlcy9AbmV4dGNsb3VkL3Z1ZS9kaXN0L2Fzc2V0cy9OY1BvcG92ZXItLVhvWEloTHguY3NzIl0sIm5hbWVzIjpbXSwibWFwcGluZ3MiOiJBQUFBOzs7RUFHRTtBQUNGOzs7RUFHRTtBQUNGOztDQUVDO0FBQ0Q7RUFDRSxhQUFhO0VBQ2Isa0JBQWtCO0VBQ2xCLG9CQUFvQjtFQUNwQixtQkFBbUI7RUFDbkIsdUJBQXVCO0FBQ3pCO0FBQ0E7RUFDRSxrQkFBa0I7RUFDbEIsTUFBTTtFQUNOLHFEQUFxRCxFQUFFLG1CQUFtQjtFQUMxRSxPQUFPO0VBQ1AsV0FBVztFQUNYLFdBQVc7RUFDWCxZQUFZO0VBQ1osWUFBWTtFQUNaLDZCQUE2QjtFQUM3QixvQkFBb0I7RUFDcEIsY0FBYztFQUNkLGdCQUFnQjtFQUNoQixVQUFVO0FBQ1o7QUFDQTtFQUNFLGNBQWM7RUFDZCxrQkFBa0I7RUFDbEIsTUFBTTtFQUNOLHFEQUFxRCxFQUFFLG1CQUFtQjtFQUMxRSxPQUFPO0VBQ1AsWUFBWTtFQUNaLFdBQVc7RUFDWCxnQkFBZ0I7RUFDaEIsb0JBQW9CO0VBQ3BCLFdBQVc7QUFDYjtBQUNBO0VBQ0UsZUFBZTtFQUNmLE1BQU07RUFDTixxREFBcUQsRUFBRSxtQkFBbUI7RUFDMUUsT0FBTztFQUNQLHlCQUF5QjtBQUMzQjtBQUNBO0VBQ0U7Ozs7Ozs7SUFPRTtFQUNGLDhDQUE4QztFQUM5Qyx5Q0FBeUM7QUFDM0M7QUFDQTtFQUNFLFVBQVU7RUFDViw2QkFBNkI7RUFDN0IseUNBQXlDO0VBQ3pDLGdCQUFnQjtFQUNoQix3Q0FBd0M7QUFDMUM7QUFDQTtFQUNFLGtCQUFrQjtFQUNsQixVQUFVO0VBQ1YsUUFBUTtFQUNSLFNBQVM7RUFDVCxtQkFBbUI7RUFDbkIseUJBQXlCO0VBQ3pCLGtCQUFrQjtBQUNwQjtBQUNBO0VBQ0UsWUFBWTtFQUNaLHFEQUFxRCxFQUFFLG1CQUFtQjtFQUMxRSxzQkFBc0I7RUFDdEIscURBQXFELEVBQUUsbUJBQW1CO0VBQzFFLDhDQUE4QztBQUNoRDtBQUNBO0VBQ0UsU0FBUztFQUNULHFEQUFxRCxFQUFFLG1CQUFtQjtFQUMxRSxtQkFBbUI7RUFDbkIscURBQXFELEVBQUUsbUJBQW1CO0VBQzFFLGlEQUFpRDtBQUNuRDtBQUNBO0VBQ0UscURBQXFELEVBQUUsbUJBQW1CO0VBQzFFLFVBQVU7RUFDVixxREFBcUQsRUFBRSxtQkFBbUI7RUFDMUUsb0JBQW9CO0VBQ3BCLHFEQUFxRCxFQUFFLG1CQUFtQjtFQUMxRSxnREFBZ0Q7QUFDbEQ7QUFDQTtFQUNFLHFEQUFxRCxFQUFFLG1CQUFtQjtFQUMxRSxXQUFXO0VBQ1gscURBQXFELEVBQUUsbUJBQW1CO0VBQzFFLHFCQUFxQjtFQUNyQixxREFBcUQsRUFBRSxtQkFBbUI7RUFDMUUsK0NBQStDO0FBQ2pEO0FBQ0E7RUFDRSxrQkFBa0I7RUFDbEIsNkVBQTZFO0VBQzdFLFVBQVU7QUFDWjtBQUNBO0VBQ0UsbUJBQW1CO0VBQ25CLDBDQUEwQztFQUMxQyxVQUFVO0FBQ1oiLCJzb3VyY2VzQ29udGVudCI6WyIvKipcbiAqIFNQRFgtRmlsZUNvcHlyaWdodFRleHQ6IDIwMTkgTmV4dGNsb3VkIEdtYkggYW5kIE5leHRjbG91ZCBjb250cmlidXRvcnNcbiAqIFNQRFgtTGljZW5zZS1JZGVudGlmaWVyOiBBR1BMLTMuMC1vci1sYXRlclxuICovXG4vKipcbiAqIFNQRFgtRmlsZUNvcHlyaWdodFRleHQ6IDIwMjEgTmV4dGNsb3VkIEdtYkggYW5kIE5leHRjbG91ZCBjb250cmlidXRvcnNcbiAqIFNQRFgtTGljZW5zZS1JZGVudGlmaWVyOiBBR1BMLTMuMC1vci1sYXRlclxuICovXG4vKlxuKiBFbnN1cmUgcHJvcGVyIGFsaWdubWVudCBvZiB0aGUgdnVlIG1hdGVyaWFsIGljb25zXG4qL1xuLl9tYXRlcmlhbC1kZXNpZ24taWNvbl9oZHk0NV8xMiB7XG4gIGRpc3BsYXk6IGZsZXg7XG4gIGFsaWduLXNlbGY6IGNlbnRlcjtcbiAganVzdGlmeS1zZWxmOiBjZW50ZXI7XG4gIGFsaWduLWl0ZW1zOiBjZW50ZXI7XG4gIGp1c3RpZnktY29udGVudDogY2VudGVyO1xufVxuLl9uY1BvcG92ZXJfaGR5NDVfMjAudi1wb3BwZXItLXRoZW1lLW5jLXBvcG92ZXItOCAucmVzaXplLW9ic2VydmVyIHtcbiAgcG9zaXRpb246IGFic29sdXRlO1xuICB0b3A6IDA7XG4gIC8qIHN0eWxlbGludC1kaXNhYmxlLW5leHQtbGluZSBjc3N0b29scy91c2UtbG9naWNhbCAqLyAvKiB1cHN0cmVhbSBsb2dpYyAqL1xuICBsZWZ0OiAwO1xuICB6LWluZGV4OiAtMTtcbiAgd2lkdGg6IDEwMCU7XG4gIGhlaWdodDogMTAwJTtcbiAgYm9yZGVyOiBub25lO1xuICBiYWNrZ3JvdW5kLWNvbG9yOiB0cmFuc3BhcmVudDtcbiAgcG9pbnRlci1ldmVudHM6IG5vbmU7XG4gIGRpc3BsYXk6IGJsb2NrO1xuICBvdmVyZmxvdzogaGlkZGVuO1xuICBvcGFjaXR5OiAwO1xufVxuLl9uY1BvcG92ZXJfaGR5NDVfMjAudi1wb3BwZXItLXRoZW1lLW5jLXBvcG92ZXItOCAucmVzaXplLW9ic2VydmVyIG9iamVjdCB7XG4gIGRpc3BsYXk6IGJsb2NrO1xuICBwb3NpdGlvbjogYWJzb2x1dGU7XG4gIHRvcDogMDtcbiAgLyogc3R5bGVsaW50LWRpc2FibGUtbmV4dC1saW5lIGNzc3Rvb2xzL3VzZS1sb2dpY2FsICovIC8qIHVwc3RyZWFtIGxvZ2ljICovXG4gIGxlZnQ6IDA7XG4gIGhlaWdodDogMTAwJTtcbiAgd2lkdGg6IDEwMCU7XG4gIG92ZXJmbG93OiBoaWRkZW47XG4gIHBvaW50ZXItZXZlbnRzOiBub25lO1xuICB6LWluZGV4OiAtMTtcbn1cbi5fbmNQb3BvdmVyX2hkeTQ1XzIwLnYtcG9wcGVyLS10aGVtZS1uYy1wb3BvdmVyLTgudi1wb3BwZXJfX3BvcHBlciB7XG4gIHotaW5kZXg6IDEwMDAwMDtcbiAgdG9wOiAwO1xuICAvKiBzdHlsZWxpbnQtZGlzYWJsZS1uZXh0LWxpbmUgY3NzdG9vbHMvdXNlLWxvZ2ljYWwgKi8gLyogdXBzdHJlYW0gbG9naWMgKi9cbiAgbGVmdDogMDtcbiAgZGlzcGxheTogYmxvY2sgIWltcG9ydGFudDtcbn1cbi5fbmNQb3BvdmVyX2hkeTQ1XzIwLnYtcG9wcGVyLS10aGVtZS1uYy1wb3BvdmVyLTgudi1wb3BwZXJfX3BvcHBlciAudi1wb3BwZXJfX3dyYXBwZXIge1xuICAvKlxuICAgKiBJbiB0aGVvcnksIFwiZmlsdGVyOiBkcm9wLXNoYWRvd1wiIHdvdWxkIGxvb2sgYmV0dGVyIGhlcmUgd2l0aCBhcnJvdyBzaGFkb3cuXG4gICAqIEluIGZhY3QsIGluIHJlc3VsdHMgaW4gYSBibHVycnkgcG9wb3ZlciBpbiBDaHJvbWl1bSBvbiBzY2FsaW5nLlxuICAgKiBUaGUgaHlwb3RoZXNpcyBpcyB0aGF0IFwiZmlsdGVyXCIgY3JlYXRlcyBhIG5ldyBjb21wb3NpdGlvbiBsYXllcixcbiAgICogYW5kIHdpdGggR1BVIGFjY2VsZXJhdGlvbiByZXF1aXJlcyB0aGUgcHJldmlvdXMgbGF5ZXJzIGNvbnRlbnQgdG8gYmUgcmFzdGVyaXplZC5cbiAgICogSW4gY29tYmluYXRpb24gd2l0aCB0cmFuc2xhdGUzZCBmcm9tIGZsb2F0aW5nLXZ1ZSwgaXQgbWFrZXMgQ2hyb21pdW0gdG8gZmlyc3QgcmVuZGVyIGFuZCByYXN0ZXJpemUgdGhlIHBvcG92ZXJcbiAgICogYW5kIHRoZW4gYXBwbHkgc2NhbGluZywgd2hpY2ggcmVzdWx0cyBpbiBhIGJsdXJyeSBwb3BvdmVyLlxuICAgKi9cbiAgYm94LXNoYWRvdzogMCAxcHggMTBweCB2YXIoLS1jb2xvci1ib3gtc2hhZG93KTtcbiAgYm9yZGVyLXJhZGl1czogdmFyKC0tYm9yZGVyLXJhZGl1cy1sYXJnZSk7XG59XG4uX25jUG9wb3Zlcl9oZHk0NV8yMC52LXBvcHBlci0tdGhlbWUtbmMtcG9wb3Zlci04LnYtcG9wcGVyX19wb3BwZXIgLnYtcG9wcGVyX19pbm5lciB7XG4gIHBhZGRpbmc6IDA7XG4gIGNvbG9yOiB2YXIoLS1jb2xvci1tYWluLXRleHQpO1xuICBib3JkZXItcmFkaXVzOiB2YXIoLS1ib3JkZXItcmFkaXVzLWxhcmdlKTtcbiAgb3ZlcmZsb3c6IGhpZGRlbjtcbiAgYmFja2dyb3VuZDogdmFyKC0tY29sb3ItbWFpbi1iYWNrZ3JvdW5kKTtcbn1cbi5fbmNQb3BvdmVyX2hkeTQ1XzIwLnYtcG9wcGVyLS10aGVtZS1uYy1wb3BvdmVyLTgudi1wb3BwZXJfX3BvcHBlciAudi1wb3BwZXJfX2Fycm93LWNvbnRhaW5lciB7XG4gIHBvc2l0aW9uOiBhYnNvbHV0ZTtcbiAgei1pbmRleDogMTtcbiAgd2lkdGg6IDA7XG4gIGhlaWdodDogMDtcbiAgYm9yZGVyLXN0eWxlOiBzb2xpZDtcbiAgYm9yZGVyLWNvbG9yOiB0cmFuc3BhcmVudDtcbiAgYm9yZGVyLXdpZHRoOiAxMHB4O1xufVxuLl9uY1BvcG92ZXJfaGR5NDVfMjAudi1wb3BwZXItLXRoZW1lLW5jLXBvcG92ZXItOC52LXBvcHBlcl9fcG9wcGVyW2RhdGEtcG9wcGVyLXBsYWNlbWVudF49dG9wXSAudi1wb3BwZXJfX2Fycm93LWNvbnRhaW5lciB7XG4gIGJvdHRvbTogLTlweDtcbiAgLyogc3R5bGVsaW50LWRpc2FibGUtbmV4dC1saW5lIGNzc3Rvb2xzL3VzZS1sb2dpY2FsICovIC8qIHVwc3RyZWFtIGxvZ2ljICovXG4gIGJvcmRlci1ib3R0b20td2lkdGg6IDA7XG4gIC8qIHN0eWxlbGludC1kaXNhYmxlLW5leHQtbGluZSBjc3N0b29scy91c2UtbG9naWNhbCAqLyAvKiB1cHN0cmVhbSBsb2dpYyAqL1xuICBib3JkZXItdG9wLWNvbG9yOiB2YXIoLS1jb2xvci1tYWluLWJhY2tncm91bmQpO1xufVxuLl9uY1BvcG92ZXJfaGR5NDVfMjAudi1wb3BwZXItLXRoZW1lLW5jLXBvcG92ZXItOC52LXBvcHBlcl9fcG9wcGVyW2RhdGEtcG9wcGVyLXBsYWNlbWVudF49Ym90dG9tXSAudi1wb3BwZXJfX2Fycm93LWNvbnRhaW5lciB7XG4gIHRvcDogLTlweDtcbiAgLyogc3R5bGVsaW50LWRpc2FibGUtbmV4dC1saW5lIGNzc3Rvb2xzL3VzZS1sb2dpY2FsICovIC8qIHVwc3RyZWFtIGxvZ2ljICovXG4gIGJvcmRlci10b3Atd2lkdGg6IDA7XG4gIC8qIHN0eWxlbGludC1kaXNhYmxlLW5leHQtbGluZSBjc3N0b29scy91c2UtbG9naWNhbCAqLyAvKiB1cHN0cmVhbSBsb2dpYyAqL1xuICBib3JkZXItYm90dG9tLWNvbG9yOiB2YXIoLS1jb2xvci1tYWluLWJhY2tncm91bmQpO1xufVxuLl9uY1BvcG92ZXJfaGR5NDVfMjAudi1wb3BwZXItLXRoZW1lLW5jLXBvcG92ZXItOC52LXBvcHBlcl9fcG9wcGVyW2RhdGEtcG9wcGVyLXBsYWNlbWVudF49cmlnaHRdIC52LXBvcHBlcl9fYXJyb3ctY29udGFpbmVyIHtcbiAgLyogc3R5bGVsaW50LWRpc2FibGUtbmV4dC1saW5lIGNzc3Rvb2xzL3VzZS1sb2dpY2FsICovIC8qIHVwc3RyZWFtIGxvZ2ljICovXG4gIGxlZnQ6IC05cHg7XG4gIC8qIHN0eWxlbGludC1kaXNhYmxlLW5leHQtbGluZSBjc3N0b29scy91c2UtbG9naWNhbCAqLyAvKiB1cHN0cmVhbSBsb2dpYyAqL1xuICBib3JkZXItbGVmdC13aWR0aDogMDtcbiAgLyogc3R5bGVsaW50LWRpc2FibGUtbmV4dC1saW5lIGNzc3Rvb2xzL3VzZS1sb2dpY2FsICovIC8qIHVwc3RyZWFtIGxvZ2ljICovXG4gIGJvcmRlci1yaWdodC1jb2xvcjogdmFyKC0tY29sb3ItbWFpbi1iYWNrZ3JvdW5kKTtcbn1cbi5fbmNQb3BvdmVyX2hkeTQ1XzIwLnYtcG9wcGVyLS10aGVtZS1uYy1wb3BvdmVyLTgudi1wb3BwZXJfX3BvcHBlcltkYXRhLXBvcHBlci1wbGFjZW1lbnRePWxlZnRdIC52LXBvcHBlcl9fYXJyb3ctY29udGFpbmVyIHtcbiAgLyogc3R5bGVsaW50LWRpc2FibGUtbmV4dC1saW5lIGNzc3Rvb2xzL3VzZS1sb2dpY2FsICovIC8qIHVwc3RyZWFtIGxvZ2ljICovXG4gIHJpZ2h0OiAtOXB4O1xuICAvKiBzdHlsZWxpbnQtZGlzYWJsZS1uZXh0LWxpbmUgY3NzdG9vbHMvdXNlLWxvZ2ljYWwgKi8gLyogdXBzdHJlYW0gbG9naWMgKi9cbiAgYm9yZGVyLXJpZ2h0LXdpZHRoOiAwO1xuICAvKiBzdHlsZWxpbnQtZGlzYWJsZS1uZXh0LWxpbmUgY3NzdG9vbHMvdXNlLWxvZ2ljYWwgKi8gLyogdXBzdHJlYW0gbG9naWMgKi9cbiAgYm9yZGVyLWxlZnQtY29sb3I6IHZhcigtLWNvbG9yLW1haW4tYmFja2dyb3VuZCk7XG59XG4uX25jUG9wb3Zlcl9oZHk0NV8yMC52LXBvcHBlci0tdGhlbWUtbmMtcG9wb3Zlci04LnYtcG9wcGVyX19wb3BwZXJbYXJpYS1oaWRkZW49dHJ1ZV0ge1xuICB2aXNpYmlsaXR5OiBoaWRkZW47XG4gIHRyYW5zaXRpb246IG9wYWNpdHkgdmFyKC0tYW5pbWF0aW9uLXF1aWNrKSwgdmlzaWJpbGl0eSB2YXIoLS1hbmltYXRpb24tcXVpY2spO1xuICBvcGFjaXR5OiAwO1xufVxuLl9uY1BvcG92ZXJfaGR5NDVfMjAudi1wb3BwZXItLXRoZW1lLW5jLXBvcG92ZXItOC52LXBvcHBlcl9fcG9wcGVyW2FyaWEtaGlkZGVuPWZhbHNlXSB7XG4gIHZpc2liaWxpdHk6IHZpc2libGU7XG4gIHRyYW5zaXRpb246IG9wYWNpdHkgdmFyKC0tYW5pbWF0aW9uLXF1aWNrKTtcbiAgb3BhY2l0eTogMTtcbn0iXSwic291cmNlUm9vdCI6IiJ9 */</style><style>/**
* SPDX-FileCopyrightText: 2019 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/**
* SPDX-FileCopyrightText: 2021 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/*
* Ensure proper alignment of the vue material icons
*/
.material-design-icon[data-v-f656e861] {
display: flex;
align-self: center;
justify-self: center;
align-items: center;
justify-content: center;
}
.notecard[data-v-f656e861] {
--note-card-icon-size: 20px;
--note-card-padding: calc(2 * var(--default-grid-baseline));
color: var(--color-main-text) !important;
background-color: var(--note-background) !important;
border-inline-start: var(--default-grid-baseline) solid var(--note-theme);
border-radius: var(--border-radius);
margin: 1rem 0;
padding: var(--note-card-padding);
display: flex;
flex-direction: row;
gap: var(--note-card-padding);
}
.notecard__heading[data-v-f656e861] {
font-size: var(--note-card-icon-size);
font-weight: 600;
}
.notecard__icon--heading[data-v-f656e861] {
font-size: var(--note-card-icon-size);
margin-block: calc((1lh - 1em) / 2) auto;
}
.notecard--success[data-v-f656e861] {
--note-background: var(--color-success);
--note-theme: var(--color-success-text, var(--color-success));
}
.notecard--info[data-v-f656e861] {
--note-background: var(--color-info);
--note-theme: var(--color-info-text, var(--color-info));
}
.notecard--error[data-v-f656e861] {
--note-background: var(--color-error);
--note-theme: var(--color-error-text, var(--color-error));
}
.notecard--warning[data-v-f656e861] {
--note-background: var(--color-warning);
--note-theme: var(--color-warning-text, var(--color-warning));
}
.notecard--legacy.notecard--error[data-v-f656e861] {
--note-background: rgba(var(--color-error-rgb), 0.1);
}
.notecard--legacy.notecard--info[data-v-f656e861] {
--note-background: rgba(var(--color-info-rgb), 0.1);
}
.notecard--legacy.notecard--success[data-v-f656e861] {
--note-background: rgba(var(--color-success-rgb), 0.1);
}
.notecard--legacy.notecard--warning[data-v-f656e861] {
--note-background: rgba(var(--color-warning-rgb), 0.1);
}
/*# sourceMappingURL=data:application/json;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIndlYnBhY2s6Ly8uL25vZGVfbW9kdWxlcy9AbmV4dGNsb3VkL3Z1ZS9kaXN0L2Fzc2V0cy9OY05vdGVDYXJkLUN3TlhaNHZWLmNzcyJdLCJuYW1lcyI6W10sIm1hcHBpbmdzIjoiQUFBQTs7O0VBR0U7QUFDRjs7O0VBR0U7QUFDRjs7Q0FFQztBQUNEO0VBQ0UsYUFBYTtFQUNiLGtCQUFrQjtFQUNsQixvQkFBb0I7RUFDcEIsbUJBQW1CO0VBQ25CLHVCQUF1QjtBQUN6QjtBQUNBO0VBQ0UsMkJBQTJCO0VBQzNCLDJEQUEyRDtFQUMzRCx3Q0FBd0M7RUFDeEMsbURBQW1EO0VBQ25ELHlFQUF5RTtFQUN6RSxtQ0FBbUM7RUFDbkMsY0FBYztFQUNkLGlDQUFpQztFQUNqQyxhQUFhO0VBQ2IsbUJBQW1CO0VBQ25CLDZCQUE2QjtBQUMvQjtBQUNBO0VBQ0UscUNBQXFDO0VBQ3JDLGdCQUFnQjtBQUNsQjtBQUNBO0VBQ0UscUNBQXFDO0VBQ3JDLHdDQUF3QztBQUMxQztBQUNBO0VBQ0UsdUNBQXVDO0VBQ3ZDLDZEQUE2RDtBQUMvRDtBQUNBO0VBQ0Usb0NBQW9DO0VBQ3BDLHVEQUF1RDtBQUN6RDtBQUNBO0VBQ0UscUNBQXFDO0VBQ3JDLHlEQUF5RDtBQUMzRDtBQUNBO0VBQ0UsdUNBQXVDO0VBQ3ZDLDZEQUE2RDtBQUMvRDtBQUNBO0VBQ0Usb0RBQW9EO0FBQ3REO0FBQ0E7RUFDRSxtREFBbUQ7QUFDckQ7QUFDQTtFQUNFLHNEQUFzRDtBQUN4RDtBQUNBO0VBQ0Usc0RBQXNEO0FBQ3hEIiwic291cmNlc0NvbnRlbnQiOlsiLyoqXG4gKiBTUERYLUZpbGVDb3B5cmlnaHRUZXh0OiAyMDE5IE5leHRjbG91ZCBHbWJIIGFuZCBOZXh0Y2xvdWQgY29udHJpYnV0b3JzXG4gKiBTUERYLUxpY2Vuc2UtSWRlbnRpZmllcjogQUdQTC0zLjAtb3ItbGF0ZXJcbiAqL1xuLyoqXG4gKiBTUERYLUZpbGVDb3B5cmlnaHRUZXh0OiAyMDIxIE5leHRjbG91ZCBHbWJIIGFuZCBOZXh0Y2xvdWQgY29udHJpYnV0b3JzXG4gKiBTUERYLUxpY2Vuc2UtSWRlbnRpZmllcjogQUdQTC0zLjAtb3ItbGF0ZXJcbiAqL1xuLypcbiogRW5zdXJlIHByb3BlciBhbGlnbm1lbnQgb2YgdGhlIHZ1ZSBtYXRlcmlhbCBpY29uc1xuKi9cbi5tYXRlcmlhbC1kZXNpZ24taWNvbltkYXRhLXYtZjY1NmU4NjFdIHtcbiAgZGlzcGxheTogZmxleDtcbiAgYWxpZ24tc2VsZjogY2VudGVyO1xuICBqdXN0aWZ5LXNlbGY6IGNlbnRlcjtcbiAgYWxpZ24taXRlbXM6IGNlbnRlcjtcbiAganVzdGlmeS1jb250ZW50OiBjZW50ZXI7XG59XG4ubm90ZWNhcmRbZGF0YS12LWY2NTZlODYxXSB7XG4gIC0tbm90ZS1jYXJkLWljb24tc2l6ZTogMjBweDtcbiAgLS1ub3RlLWNhcmQtcGFkZGluZzogY2FsYygyICogdmFyKC0tZGVmYXVsdC1ncmlkLWJhc2VsaW5lKSk7XG4gIGNvbG9yOiB2YXIoLS1jb2xvci1tYWluLXRleHQpICFpbXBvcnRhbnQ7XG4gIGJhY2tncm91bmQtY29sb3I6IHZhcigtLW5vdGUtYmFja2dyb3VuZCkgIWltcG9ydGFudDtcbiAgYm9yZGVyLWlubGluZS1zdGFydDogdmFyKC0tZGVmYXVsdC1ncmlkLWJhc2VsaW5lKSBzb2xpZCB2YXIoLS1ub3RlLXRoZW1lKTtcbiAgYm9yZGVyLXJhZGl1czogdmFyKC0tYm9yZGVyLXJhZGl1cyk7XG4gIG1hcmdpbjogMXJlbSAwO1xuICBwYWRkaW5nOiB2YXIoLS1ub3RlLWNhcmQtcGFkZGluZyk7XG4gIGRpc3BsYXk6IGZsZXg7XG4gIGZsZXgtZGlyZWN0aW9uOiByb3c7XG4gIGdhcDogdmFyKC0tbm90ZS1jYXJkLXBhZGRpbmcpO1xufVxuLm5vdGVjYXJkX19oZWFkaW5nW2RhdGEtdi1mNjU2ZTg2MV0ge1xuICBmb250LXNpemU6IHZhcigtLW5vdGUtY2FyZC1pY29uLXNpemUpO1xuICBmb250LXdlaWdodDogNjAwO1xufVxuLm5vdGVjYXJkX19pY29uLS1oZWFkaW5nW2RhdGEtdi1mNjU2ZTg2MV0ge1xuICBmb250LXNpemU6IHZhcigtLW5vdGUtY2FyZC1pY29uLXNpemUpO1xuICBtYXJnaW4tYmxvY2s6IGNhbGMoKDFsaCAtIDFlbSkgLyAyKSBhdXRvO1xufVxuLm5vdGVjYXJkLS1zdWNjZXNzW2RhdGEtdi1mNjU2ZTg2MV0ge1xuICAtLW5vdGUtYmFja2dyb3VuZDogdmFyKC0tY29sb3Itc3VjY2Vzcyk7XG4gIC0tbm90ZS10aGVtZTogdmFyKC0tY29sb3Itc3VjY2Vzcy10ZXh0LCB2YXIoLS1jb2xvci1zdWNjZXNzKSk7XG59XG4ubm90ZWNhcmQtLWluZm9bZGF0YS12LWY2NTZlODYxXSB7XG4gIC0tbm90ZS1iYWNrZ3JvdW5kOiB2YXIoLS1jb2xvci1pbmZvKTtcbiAgLS1ub3RlLXRoZW1lOiB2YXIoLS1jb2xvci1pbmZvLXRleHQsIHZhcigtLWNvbG9yLWluZm8pKTtcbn1cbi5ub3RlY2FyZC0tZXJyb3JbZGF0YS12LWY2NTZlODYxXSB7XG4gIC0tbm90ZS1iYWNrZ3JvdW5kOiB2YXIoLS1jb2xvci1lcnJvcik7XG4gIC0tbm90ZS10aGVtZTogdmFyKC0tY29sb3ItZXJyb3ItdGV4dCwgdmFyKC0tY29sb3ItZXJyb3IpKTtcbn1cbi5ub3RlY2FyZC0td2FybmluZ1tkYXRhLXYtZjY1NmU4NjFdIHtcbiAgLS1ub3RlLWJhY2tncm91bmQ6IHZhcigtLWNvbG9yLXdhcm5pbmcpO1xuICAtLW5vdGUtdGhlbWU6IHZhcigtLWNvbG9yLXdhcm5pbmctdGV4dCwgdmFyKC0tY29sb3Itd2FybmluZykpO1xufVxuLm5vdGVjYXJkLS1sZWdhY3kubm90ZWNhcmQtLWVycm9yW2RhdGEtdi1mNjU2ZTg2MV0ge1xuICAtLW5vdGUtYmFja2dyb3VuZDogcmdiYSh2YXIoLS1jb2xvci1lcnJvci1yZ2IpLCAwLjEpO1xufVxuLm5vdGVjYXJkLS1sZWdhY3kubm90ZWNhcmQtLWluZm9bZGF0YS12LWY2NTZlODYxXSB7XG4gIC0tbm90ZS1iYWNrZ3JvdW5kOiByZ2JhKHZhcigtLWNvbG9yLWluZm8tcmdiKSwgMC4xKTtcbn1cbi5ub3RlY2FyZC0tbGVnYWN5Lm5vdGVjYXJkLS1zdWNjZXNzW2RhdGEtdi1mNjU2ZTg2MV0ge1xuICAtLW5vdGUtYmFja2dyb3VuZDogcmdiYSh2YXIoLS1jb2xvci1zdWNjZXNzLXJnYiksIDAuMSk7XG59XG4ubm90ZWNhcmQtLWxlZ2FjeS5ub3RlY2FyZC0td2FybmluZ1tkYXRhLXYtZjY1NmU4NjFdIHtcbiAgLS1ub3RlLWJhY2tncm91bmQ6IHJnYmEodmFyKC0tY29sb3Itd2FybmluZy1yZ2IpLCAwLjEpO1xufSJdLCJzb3VyY2VSb290IjoiIn0= */</style><style>/**
* SPDX-FileCopyrightText: 2019 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/**
* SPDX-FileCopyrightText: 2021 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/*
* Ensure proper alignment of the vue material icons
*/
.material-design-icon[data-v-5acba4dc] {
display: flex;
align-self: center;
justify-self: center;
align-items: center;
justify-content: center;
}
[data-v-5acba4dc] .password-field__input--secure-text {
-webkit-text-security: disc;
}
/*# sourceMappingURL=data:application/json;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIndlYnBhY2s6Ly8uL25vZGVfbW9kdWxlcy9AbmV4dGNsb3VkL3Z1ZS9kaXN0L2Fzc2V0cy9OY1Bhc3N3b3JkRmllbGQtQ2lOX3BoQVEuY3NzIl0sIm5hbWVzIjpbXSwibWFwcGluZ3MiOiJBQUFBOzs7RUFHRTtBQUNGOzs7RUFHRTtBQUNGOztDQUVDO0FBQ0Q7RUFDRSxhQUFhO0VBQ2Isa0JBQWtCO0VBQ2xCLG9CQUFvQjtFQUNwQixtQkFBbUI7RUFDbkIsdUJBQXVCO0FBQ3pCO0FBQ0E7RUFDRSwyQkFBMkI7QUFDN0IiLCJzb3VyY2VzQ29udGVudCI6WyIvKipcbiAqIFNQRFgtRmlsZUNvcHlyaWdodFRleHQ6IDIwMTkgTmV4dGNsb3VkIEdtYkggYW5kIE5leHRjbG91ZCBjb250cmlidXRvcnNcbiAqIFNQRFgtTGljZW5zZS1JZGVudGlmaWVyOiBBR1BMLTMuMC1vci1sYXRlclxuICovXG4vKipcbiAqIFNQRFgtRmlsZUNvcHlyaWdodFRleHQ6IDIwMjEgTmV4dGNsb3VkIEdtYkggYW5kIE5leHRjbG91ZCBjb250cmlidXRvcnNcbiAqIFNQRFgtTGljZW5zZS1JZGVudGlmaWVyOiBBR1BMLTMuMC1vci1sYXRlclxuICovXG4vKlxuKiBFbnN1cmUgcHJvcGVyIGFsaWdubWVudCBvZiB0aGUgdnVlIG1hdGVyaWFsIGljb25zXG4qL1xuLm1hdGVyaWFsLWRlc2lnbi1pY29uW2RhdGEtdi01YWNiYTRkY10ge1xuICBkaXNwbGF5OiBmbGV4O1xuICBhbGlnbi1zZWxmOiBjZW50ZXI7XG4gIGp1c3RpZnktc2VsZjogY2VudGVyO1xuICBhbGlnbi1pdGVtczogY2VudGVyO1xuICBqdXN0aWZ5LWNvbnRlbnQ6IGNlbnRlcjtcbn1cbltkYXRhLXYtNWFjYmE0ZGNdIC5wYXNzd29yZC1maWVsZF9faW5wdXQtLXNlY3VyZS10ZXh0IHtcbiAgLXdlYmtpdC10ZXh0LXNlY3VyaXR5OiBkaXNjO1xufSJdLCJzb3VyY2VSb290IjoiIn0= */</style><style>/**
* SPDX-FileCopyrightText: 2019 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/**
* SPDX-FileCopyrightText: 2021 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/*
* Ensure proper alignment of the vue material icons
*/
.material-design-icon[data-v-ab8d7671] {
display: flex;
align-self: center;
justify-self: center;
align-items: center;
justify-content: center;
}

/*!
* SPDX-FileCopyrightText: 2025 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/**
* Similar as inputBorder but without active styles.
*/
/**
* Create a consistent border for an input element.
* With Nextcloud 32+ there is no real border anymore but we use a box-shadow.
*/
.input-field[data-v-ab8d7671] {
--input-border-color: var(--color-border-maxcontrast);
--input-border-radius: var(--border-radius-element);
--input-padding-start: var(--border-radius-large);
--input-padding-end: var(--border-radius-large);
position: relative;
width: 100%;
margin-block-start: 6px;
}
.input-field--disabled[data-v-ab8d7671] {
opacity: 0.4;
filter: saturate(0.4);
}
.input-field--label-outside[data-v-ab8d7671] {
margin-block-start: 0;
}
.input-field--leading-icon[data-v-ab8d7671] {
--input-padding-start: calc(var(--default-clickable-area) - var(--default-grid-baseline));
}
.input-field--trailing-icon[data-v-ab8d7671] {
--input-padding-end: calc(var(--default-clickable-area) - var(--default-grid-baseline));
}
.input-field--pill[data-v-ab8d7671] {
--input-border-radius: var(--border-radius-pill);
}
.input-field__main-wrapper[data-v-ab8d7671] {
height: var(--default-clickable-area);
padding: var(--border-width-input-focused, 2px);
position: relative;
}
.input-field__input[data-v-ab8d7671] {
--input-border-box-shadow-light: 0 -1px var(--input-border-color),
  0 0 0 1px color-mix(in srgb, var(--input-border-color), 65% transparent);
--input-border-box-shadow-dark: 0 1px var(--input-border-color),
  0 0 0 1px color-mix(in srgb, var(--input-border-color), 65% transparent);
--input-border-box-shadow: var(--input-border-box-shadow-light);
border: none;
border-radius: var(--border-radius-element);
box-shadow: var(--input-border-box-shadow);
}
.input-field__input[data-v-ab8d7671]:hover:not([disabled]) {
box-shadow: 0 0 0 1px var(--input-border-color);
}
@media (prefers-color-scheme: dark) {
.input-field__input[data-v-ab8d7671] {
--input-border-box-shadow: var(--input-border-box-shadow-dark);
}
}
[data-theme-dark] .input-field__input[data-v-ab8d7671] {
--input-border-box-shadow: var(--input-border-box-shadow-dark);
}
[data-theme-light] .input-field__input[data-v-ab8d7671] {
--input-border-box-shadow: var(--input-border-box-shadow-light);
}
.input-field--legacy .input-field__input[data-v-ab8d7671] {
box-shadow: 0 0 0 1px var(--input-border-color);
}
.input-field--legacy .input-field__input[data-v-ab8d7671]:hover:not([disabled]) {
box-shadow: 0 0 0 2px var(--input-border-color);
}
.input-field__input[data-v-ab8d7671]:focus-within:not([disabled]), .input-field__input[data-v-ab8d7671]:active:not([disabled]) {
box-shadow: 0 0 0 2px var(--input-border-color), 0 0 0 4px var(--color-main-background) !important;
}
.input-field__input[data-v-ab8d7671] {
background-color: var(--color-main-background);
color: var(--color-main-text);
border-radius: var(--input-border-radius);
cursor: pointer;
-webkit-appearance: textfield !important;
-moz-appearance: textfield !important;
appearance: textfield !important;
font-size: var(--default-font-size);
text-overflow: ellipsis;
padding-block: 0;
padding-inline: var(--input-padding-start) var(--input-padding-end);
height: 100% !important;
min-height: unset;
width: 100%;
}
.input-field__input[data-v-ab8d7671]::placeholder {
color: var(--color-text-maxcontrast);
}
.input-field__input[data-v-ab8d7671]::-webkit-search-cancel-button {
display: none;
}
.input-field__input[data-v-ab8d7671]::-webkit-search-decoration, .input-field__input[data-v-ab8d7671]::-webkit-search-results-button, .input-field__input[data-v-ab8d7671]::-webkit-search-results-decoration, .input-field__input[data-v-ab8d7671]::-ms-clear {
display: none;
}
.input-field__input[data-v-ab8d7671]:active:not([disabled]), .input-field__input[data-v-ab8d7671]:focus:not([disabled]) {
--input-border-color: var(--color-main-text);
}
.input-field__input:focus + .input-field__label[data-v-ab8d7671], .input-field__input:hover:not(:placeholder-shown) + .input-field__label[data-v-ab8d7671] {
color: var(--color-main-text);
}
.input-field__input[data-v-ab8d7671]:focus {
cursor: text;
}
.input-field__input[data-v-ab8d7671]:disabled {
cursor: default;
}
.input-field__input[data-v-ab8d7671]:focus-visible {
box-shadow: unset !important;
}
.input-field__input--success[data-v-ab8d7671] {
border-color: var(--color-border-success, var(--color-success)) !important;
}
.input-field__input--success[data-v-ab8d7671]:focus-visible {
box-shadow: rgb(248, 250, 252) 0px 0px 0px 2px, var(--color-primary-element) 0px 0px 0px 4px, rgba(0, 0, 0, 0.05) 0px 1px 2px 0px;
}
.input-field__input--error[data-v-ab8d7671], .input-field__input[data-v-ab8d7671]:user-invalid {
border-color: var(--color-border-error, var(--color-error)) !important;
}
.input-field__input--error[data-v-ab8d7671]:focus-visible, .input-field__input[data-v-ab8d7671]:user-invalid:focus-visible {
box-shadow: rgb(248, 250, 252) 0px 0px 0px 2px, var(--color-primary-element) 0px 0px 0px 4px, rgba(0, 0, 0, 0.05) 0px 1px 2px 0px;
}
.input-field:not(.input-field--label-outside) .input-field__input[data-v-ab8d7671]:not(:focus)::placeholder {
opacity: 0;
}
.input-field__label[data-v-ab8d7671] {
--input-label-font-size: var(--default-font-size);
position: absolute;
margin-inline: var(--input-padding-start) var(--input-padding-end);
max-width: fit-content;
font-size: var(--input-label-font-size);
inset-block-start: calc((var(--default-clickable-area) - 1lh) / 2);
inset-inline: var(--border-width-input-focused, 2px);
color: var(--color-text-maxcontrast);
white-space: nowrap;
overflow: hidden;
text-overflow: ellipsis;
pointer-events: none;
transition: height var(--animation-quick), inset-block-start var(--animation-quick), font-size var(--animation-quick), color var(--animation-quick), background-color var(--animation-quick) var(--animation-slow);
}
.input-field__input:focus + .input-field__label[data-v-ab8d7671], .input-field__input:not(:placeholder-shown) + .input-field__label[data-v-ab8d7671] {
--input-label-font-size: 13px;
line-height: 1.5;
inset-block-start: calc(-1.5 * var(--input-label-font-size) / 2);
font-weight: 500;
border-radius: var(--default-grid-baseline) var(--default-grid-baseline) 0 0;
background-color: var(--color-main-background);
padding-inline: var(--default-grid-baseline);
margin-inline: calc(var(--input-padding-start) - var(--default-grid-baseline)) calc(var(--input-padding-end) - var(--default-grid-baseline));
transition: height var(--animation-quick), inset-block-start var(--animation-quick), font-size var(--animation-quick), color var(--animation-quick);
}
.input-field__icon[data-v-ab8d7671] {
position: absolute;
height: var(--default-clickable-area);
width: var(--default-clickable-area);
display: flex;
align-items: center;
justify-content: center;
opacity: 0.7;
inset-block-end: 0;
}
.input-field__icon--leading[data-v-ab8d7671] {
inset-inline-start: 0px;
}
.input-field__icon--trailing[data-v-ab8d7671] {
inset-inline-end: 0px;
}
.input-field__trailing-button[data-v-ab8d7671] {
--button-size: calc(var(--default-clickable-area) - 2 * var(--border-width-input-focused, 2px)) !important;
--button-radius: calc(var(--input-border-radius) - var(--border-width-input-focused, 2px));
}
.input-field__trailing-button.button-vue[data-v-ab8d7671] {
position: absolute;
top: var(--border-width-input-focused, 2px);
inset-inline-end: var(--border-width-input-focused, 2px);
}
.input-field__trailing-button.button-vue[data-v-ab8d7671]:focus-visible {
box-shadow: none !important;
}
.input-field__helper-text-message[data-v-ab8d7671] {
padding-block: 4px;
padding-inline: var(--border-radius-large);
display: flex;
align-items: center;
color: var(--color-text-maxcontrast);
}
.input-field__helper-text-message__icon[data-v-ab8d7671] {
margin-inline-end: 8px;
}
.input-field__helper-text-message--error[data-v-ab8d7671] {
color: var(--color-text-error, var(--color-error));
}
.input-field--error .input-field__input[data-v-ab8d7671], .input-field__input[data-v-ab8d7671]:user-invalid {
--input-border-color: var(--color-border-error, var(--color-error)) !important;
}
.input-field--error .input-field__input[data-v-ab8d7671]:focus-visible, .input-field__input[data-v-ab8d7671]:user-invalid:focus-visible {
box-shadow: rgb(248, 250, 252) 0px 0px 0px 2px, var(--color-primary-element) 0px 0px 0px 4px, rgba(0, 0, 0, 0.05) 0px 1px 2px 0px;
}
.input-field--success .input-field__input[data-v-ab8d7671] {
--input-border-color: var(--color-border-success, var(--color-success)) !important;
}
.input-field--success .input-field__input[data-v-ab8d7671]:focus-visible {
box-shadow: rgb(248, 250, 252) 0px 0px 0px 2px, var(--color-primary-element) 0px 0px 0px 4px, rgba(0, 0, 0, 0.05) 0px 1px 2px 0px;
}
/*# sourceMappingURL=data:application/json;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIndlYnBhY2s6Ly8uL25vZGVfbW9kdWxlcy9AbmV4dGNsb3VkL3Z1ZS9kaXN0L2Fzc2V0cy9OY0lucHV0RmllbGQtRERKNldfMW8uY3NzIl0sIm5hbWVzIjpbXSwibWFwcGluZ3MiOiJBQUFBOzs7RUFHRTtBQUNGOzs7RUFHRTtBQUNGOztDQUVDO0FBQ0Q7RUFDRSxhQUFhO0VBQ2Isa0JBQWtCO0VBQ2xCLG9CQUFvQjtFQUNwQixtQkFBbUI7RUFDbkIsdUJBQXVCO0FBQ3pCOztBQUVBOzs7RUFHRTtBQUNGOztFQUVFO0FBQ0Y7OztFQUdFO0FBQ0Y7RUFDRSxxREFBcUQ7RUFDckQsbURBQW1EO0VBQ25ELGlEQUFpRDtFQUNqRCwrQ0FBK0M7RUFDL0Msa0JBQWtCO0VBQ2xCLFdBQVc7RUFDWCx1QkFBdUI7QUFDekI7QUFDQTtFQUNFLFlBQVk7RUFDWixxQkFBcUI7QUFDdkI7QUFDQTtFQUNFLHFCQUFxQjtBQUN2QjtBQUNBO0VBQ0UseUZBQXlGO0FBQzNGO0FBQ0E7RUFDRSx1RkFBdUY7QUFDekY7QUFDQTtFQUNFLGdEQUFnRDtBQUNsRDtBQUNBO0VBQ0UscUNBQXFDO0VBQ3JDLCtDQUErQztFQUMvQyxrQkFBa0I7QUFDcEI7QUFDQTtFQUNFOzJFQUN5RTtFQUN6RTsyRUFDeUU7RUFDekUsK0RBQStEO0VBQy9ELFlBQVk7RUFDWiwyQ0FBMkM7RUFDM0MsMENBQTBDO0FBQzVDO0FBQ0E7RUFDRSwrQ0FBK0M7QUFDakQ7QUFDQTtBQUNBO0lBQ0ksOERBQThEO0FBQ2xFO0FBQ0E7QUFDQTtFQUNFLDhEQUE4RDtBQUNoRTtBQUNBO0VBQ0UsK0RBQStEO0FBQ2pFO0FBQ0E7RUFDRSwrQ0FBK0M7QUFDakQ7QUFDQTtFQUNFLCtDQUErQztBQUNqRDtBQUNBO0VBQ0Usa0dBQWtHO0FBQ3BHO0FBQ0E7RUFDRSw4Q0FBOEM7RUFDOUMsNkJBQTZCO0VBQzdCLHlDQUF5QztFQUN6QyxlQUFlO0VBQ2Ysd0NBQXdDO0VBQ3hDLHFDQUFxQztFQUNyQyxnQ0FBZ0M7RUFDaEMsbUNBQW1DO0VBQ25DLHVCQUF1QjtFQUN2QixnQkFBZ0I7RUFDaEIsbUVBQW1FO0VBQ25FLHVCQUF1QjtFQUN2QixpQkFBaUI7RUFDakIsV0FBVztBQUNiO0FBQ0E7RUFDRSxvQ0FBb0M7QUFDdEM7QUFDQTtFQUNFLGFBQWE7QUFDZjtBQUNBO0VBQ0UsYUFBYTtBQUNmO0FBQ0E7RUFDRSw0Q0FBNEM7QUFDOUM7QUFDQTtFQUNFLDZCQUE2QjtBQUMvQjtBQUNBO0VBQ0UsWUFBWTtBQUNkO0FBQ0E7RUFDRSxlQUFlO0FBQ2pCO0FBQ0E7RUFDRSw0QkFBNEI7QUFDOUI7QUFDQTtFQUNFLDBFQUEwRTtBQUM1RTtBQUNBO0VBQ0UsaUlBQWlJO0FBQ25JO0FBQ0E7RUFDRSxzRUFBc0U7QUFDeEU7QUFDQTtFQUNFLGlJQUFpSTtBQUNuSTtBQUNBO0VBQ0UsVUFBVTtBQUNaO0FBQ0E7RUFDRSxpREFBaUQ7RUFDakQsa0JBQWtCO0VBQ2xCLGtFQUFrRTtFQUNsRSxzQkFBc0I7RUFDdEIsdUNBQXVDO0VBQ3ZDLGtFQUFrRTtFQUNsRSxvREFBb0Q7RUFDcEQsb0NBQW9DO0VBQ3BDLG1CQUFtQjtFQUNuQixnQkFBZ0I7RUFDaEIsdUJBQXVCO0VBQ3ZCLG9CQUFvQjtFQUNwQixrTkFBa047QUFDcE47QUFDQTtFQUNFLDZCQUE2QjtFQUM3QixnQkFBZ0I7RUFDaEIsZ0VBQWdFO0VBQ2hFLGdCQUFnQjtFQUNoQiw0RUFBNEU7RUFDNUUsOENBQThDO0VBQzlDLDRDQUE0QztFQUM1Qyw0SUFBNEk7RUFDNUksbUpBQW1KO0FBQ3JKO0FBQ0E7RUFDRSxrQkFBa0I7RUFDbEIscUNBQXFDO0VBQ3JDLG9DQUFvQztFQUNwQyxhQUFhO0VBQ2IsbUJBQW1CO0VBQ25CLHVCQUF1QjtFQUN2QixZQUFZO0VBQ1osa0JBQWtCO0FBQ3BCO0FBQ0E7RUFDRSx1QkFBdUI7QUFDekI7QUFDQTtFQUNFLHFCQUFxQjtBQUN2QjtBQUNBO0VBQ0UsMEdBQTBHO0VBQzFHLDBGQUEwRjtBQUM1RjtBQUNBO0VBQ0Usa0JBQWtCO0VBQ2xCLDJDQUEyQztFQUMzQyx3REFBd0Q7QUFDMUQ7QUFDQTtFQUNFLDJCQUEyQjtBQUM3QjtBQUNBO0VBQ0Usa0JBQWtCO0VBQ2xCLDBDQUEwQztFQUMxQyxhQUFhO0VBQ2IsbUJBQW1CO0VBQ25CLG9DQUFvQztBQUN0QztBQUNBO0VBQ0Usc0JBQXNCO0FBQ3hCO0FBQ0E7RUFDRSxrREFBa0Q7QUFDcEQ7QUFDQTtFQUNFLDhFQUE4RTtBQUNoRjtBQUNBO0VBQ0UsaUlBQWlJO0FBQ25JO0FBQ0E7RUFDRSxrRkFBa0Y7QUFDcEY7QUFDQTtFQUNFLGlJQUFpSTtBQUNuSSIsInNvdXJjZXNDb250ZW50IjpbIi8qKlxuICogU1BEWC1GaWxlQ29weXJpZ2h0VGV4dDogMjAxOSBOZXh0Y2xvdWQgR21iSCBhbmQgTmV4dGNsb3VkIGNvbnRyaWJ1dG9yc1xuICogU1BEWC1MaWNlbnNlLUlkZW50aWZpZXI6IEFHUEwtMy4wLW9yLWxhdGVyXG4gKi9cbi8qKlxuICogU1BEWC1GaWxlQ29weXJpZ2h0VGV4dDogMjAyMSBOZXh0Y2xvdWQgR21iSCBhbmQgTmV4dGNsb3VkIGNvbnRyaWJ1dG9yc1xuICogU1BEWC1MaWNlbnNlLUlkZW50aWZpZXI6IEFHUEwtMy4wLW9yLWxhdGVyXG4gKi9cbi8qXG4qIEVuc3VyZSBwcm9wZXIgYWxpZ25tZW50IG9mIHRoZSB2dWUgbWF0ZXJpYWwgaWNvbnNcbiovXG4ubWF0ZXJpYWwtZGVzaWduLWljb25bZGF0YS12LWFiOGQ3NjcxXSB7XG4gIGRpc3BsYXk6IGZsZXg7XG4gIGFsaWduLXNlbGY6IGNlbnRlcjtcbiAganVzdGlmeS1zZWxmOiBjZW50ZXI7XG4gIGFsaWduLWl0ZW1zOiBjZW50ZXI7XG4gIGp1c3RpZnktY29udGVudDogY2VudGVyO1xufVxuXG4vKiFcbiAqIFNQRFgtRmlsZUNvcHlyaWdodFRleHQ6IDIwMjUgTmV4dGNsb3VkIEdtYkggYW5kIE5leHRjbG91ZCBjb250cmlidXRvcnNcbiAqIFNQRFgtTGljZW5zZS1JZGVudGlmaWVyOiBBR1BMLTMuMC1vci1sYXRlclxuICovXG4vKipcbiAqIFNpbWlsYXIgYXMgaW5wdXRCb3JkZXIgYnV0IHdpdGhvdXQgYWN0aXZlIHN0eWxlcy5cbiAqL1xuLyoqXG4gKiBDcmVhdGUgYSBjb25zaXN0ZW50IGJvcmRlciBmb3IgYW4gaW5wdXQgZWxlbWVudC5cbiAqIFdpdGggTmV4dGNsb3VkIDMyKyB0aGVyZSBpcyBubyByZWFsIGJvcmRlciBhbnltb3JlIGJ1dCB3ZSB1c2UgYSBib3gtc2hhZG93LlxuICovXG4uaW5wdXQtZmllbGRbZGF0YS12LWFiOGQ3NjcxXSB7XG4gIC0taW5wdXQtYm9yZGVyLWNvbG9yOiB2YXIoLS1jb2xvci1ib3JkZXItbWF4Y29udHJhc3QpO1xuICAtLWlucHV0LWJvcmRlci1yYWRpdXM6IHZhcigtLWJvcmRlci1yYWRpdXMtZWxlbWVudCk7XG4gIC0taW5wdXQtcGFkZGluZy1zdGFydDogdmFyKC0tYm9yZGVyLXJhZGl1cy1sYXJnZSk7XG4gIC0taW5wdXQtcGFkZGluZy1lbmQ6IHZhcigtLWJvcmRlci1yYWRpdXMtbGFyZ2UpO1xuICBwb3NpdGlvbjogcmVsYXRpdmU7XG4gIHdpZHRoOiAxMDAlO1xuICBtYXJnaW4tYmxvY2stc3RhcnQ6IDZweDtcbn1cbi5pbnB1dC1maWVsZC0tZGlzYWJsZWRbZGF0YS12LWFiOGQ3NjcxXSB7XG4gIG9wYWNpdHk6IDAuNDtcbiAgZmlsdGVyOiBzYXR1cmF0ZSgwLjQpO1xufVxuLmlucHV0LWZpZWxkLS1sYWJlbC1vdXRzaWRlW2RhdGEtdi1hYjhkNzY3MV0ge1xuICBtYXJnaW4tYmxvY2stc3RhcnQ6IDA7XG59XG4uaW5wdXQtZmllbGQtLWxlYWRpbmctaWNvbltkYXRhLXYtYWI4ZDc2NzFdIHtcbiAgLS1pbnB1dC1wYWRkaW5nLXN0YXJ0OiBjYWxjKHZhcigtLWRlZmF1bHQtY2xpY2thYmxlLWFyZWEpIC0gdmFyKC0tZGVmYXVsdC1ncmlkLWJhc2VsaW5lKSk7XG59XG4uaW5wdXQtZmllbGQtLXRyYWlsaW5nLWljb25bZGF0YS12LWFiOGQ3NjcxXSB7XG4gIC0taW5wdXQtcGFkZGluZy1lbmQ6IGNhbGModmFyKC0tZGVmYXVsdC1jbGlja2FibGUtYXJlYSkgLSB2YXIoLS1kZWZhdWx0LWdyaWQtYmFzZWxpbmUpKTtcbn1cbi5pbnB1dC1maWVsZC0tcGlsbFtkYXRhLXYtYWI4ZDc2NzFdIHtcbiAgLS1pbnB1dC1ib3JkZXItcmFkaXVzOiB2YXIoLS1ib3JkZXItcmFkaXVzLXBpbGwpO1xufVxuLmlucHV0LWZpZWxkX19tYWluLXdyYXBwZXJbZGF0YS12LWFiOGQ3NjcxXSB7XG4gIGhlaWdodDogdmFyKC0tZGVmYXVsdC1jbGlja2FibGUtYXJlYSk7XG4gIHBhZGRpbmc6IHZhcigtLWJvcmRlci13aWR0aC1pbnB1dC1mb2N1c2VkLCAycHgpO1xuICBwb3NpdGlvbjogcmVsYXRpdmU7XG59XG4uaW5wdXQtZmllbGRfX2lucHV0W2RhdGEtdi1hYjhkNzY3MV0ge1xuICAtLWlucHV0LWJvcmRlci1ib3gtc2hhZG93LWxpZ2h0OiAwIC0xcHggdmFyKC0taW5wdXQtYm9yZGVyLWNvbG9yKSxcbiAgXHQwIDAgMCAxcHggY29sb3ItbWl4KGluIHNyZ2IsIHZhcigtLWlucHV0LWJvcmRlci1jb2xvciksIDY1JSB0cmFuc3BhcmVudCk7XG4gIC0taW5wdXQtYm9yZGVyLWJveC1zaGFkb3ctZGFyazogMCAxcHggdmFyKC0taW5wdXQtYm9yZGVyLWNvbG9yKSxcbiAgXHQwIDAgMCAxcHggY29sb3ItbWl4KGluIHNyZ2IsIHZhcigtLWlucHV0LWJvcmRlci1jb2xvciksIDY1JSB0cmFuc3BhcmVudCk7XG4gIC0taW5wdXQtYm9yZGVyLWJveC1zaGFkb3c6IHZhcigtLWlucHV0LWJvcmRlci1ib3gtc2hhZG93LWxpZ2h0KTtcbiAgYm9yZGVyOiBub25lO1xuICBib3JkZXItcmFkaXVzOiB2YXIoLS1ib3JkZXItcmFkaXVzLWVsZW1lbnQpO1xuICBib3gtc2hhZG93OiB2YXIoLS1pbnB1dC1ib3JkZXItYm94LXNoYWRvdyk7XG59XG4uaW5wdXQtZmllbGRfX2lucHV0W2RhdGEtdi1hYjhkNzY3MV06aG92ZXI6bm90KFtkaXNhYmxlZF0pIHtcbiAgYm94LXNoYWRvdzogMCAwIDAgMXB4IHZhcigtLWlucHV0LWJvcmRlci1jb2xvcik7XG59XG5AbWVkaWEgKHByZWZlcnMtY29sb3Itc2NoZW1lOiBkYXJrKSB7XG4uaW5wdXQtZmllbGRfX2lucHV0W2RhdGEtdi1hYjhkNzY3MV0ge1xuICAgIC0taW5wdXQtYm9yZGVyLWJveC1zaGFkb3c6IHZhcigtLWlucHV0LWJvcmRlci1ib3gtc2hhZG93LWRhcmspO1xufVxufVxuW2RhdGEtdGhlbWUtZGFya10gLmlucHV0LWZpZWxkX19pbnB1dFtkYXRhLXYtYWI4ZDc2NzFdIHtcbiAgLS1pbnB1dC1ib3JkZXItYm94LXNoYWRvdzogdmFyKC0taW5wdXQtYm9yZGVyLWJveC1zaGFkb3ctZGFyayk7XG59XG5bZGF0YS10aGVtZS1saWdodF0gLmlucHV0LWZpZWxkX19pbnB1dFtkYXRhLXYtYWI4ZDc2NzFdIHtcbiAgLS1pbnB1dC1ib3JkZXItYm94LXNoYWRvdzogdmFyKC0taW5wdXQtYm9yZGVyLWJveC1zaGFkb3ctbGlnaHQpO1xufVxuLmlucHV0LWZpZWxkLS1sZWdhY3kgLmlucHV0LWZpZWxkX19pbnB1dFtkYXRhLXYtYWI4ZDc2NzFdIHtcbiAgYm94LXNoYWRvdzogMCAwIDAgMXB4IHZhcigtLWlucHV0LWJvcmRlci1jb2xvcik7XG59XG4uaW5wdXQtZmllbGQtLWxlZ2FjeSAuaW5wdXQtZmllbGRfX2lucHV0W2RhdGEtdi1hYjhkNzY3MV06aG92ZXI6bm90KFtkaXNhYmxlZF0pIHtcbiAgYm94LXNoYWRvdzogMCAwIDAgMnB4IHZhcigtLWlucHV0LWJvcmRlci1jb2xvcik7XG59XG4uaW5wdXQtZmllbGRfX2lucHV0W2RhdGEtdi1hYjhkNzY3MV06Zm9jdXMtd2l0aGluOm5vdChbZGlzYWJsZWRdKSwgLmlucHV0LWZpZWxkX19pbnB1dFtkYXRhLXYtYWI4ZDc2NzFdOmFjdGl2ZTpub3QoW2Rpc2FibGVkXSkge1xuICBib3gtc2hhZG93OiAwIDAgMCAycHggdmFyKC0taW5wdXQtYm9yZGVyLWNvbG9yKSwgMCAwIDAgNHB4IHZhcigtLWNvbG9yLW1haW4tYmFja2dyb3VuZCkgIWltcG9ydGFudDtcbn1cbi5pbnB1dC1maWVsZF9faW5wdXRbZGF0YS12LWFiOGQ3NjcxXSB7XG4gIGJhY2tncm91bmQtY29sb3I6IHZhcigtLWNvbG9yLW1haW4tYmFja2dyb3VuZCk7XG4gIGNvbG9yOiB2YXIoLS1jb2xvci1tYWluLXRleHQpO1xuICBib3JkZXItcmFkaXVzOiB2YXIoLS1pbnB1dC1ib3JkZXItcmFkaXVzKTtcbiAgY3Vyc29yOiBwb2ludGVyO1xuICAtd2Via2l0LWFwcGVhcmFuY2U6IHRleHRmaWVsZCAhaW1wb3J0YW50O1xuICAtbW96LWFwcGVhcmFuY2U6IHRleHRmaWVsZCAhaW1wb3J0YW50O1xuICBhcHBlYXJhbmNlOiB0ZXh0ZmllbGQgIWltcG9ydGFudDtcbiAgZm9udC1zaXplOiB2YXIoLS1kZWZhdWx0LWZvbnQtc2l6ZSk7XG4gIHRleHQtb3ZlcmZsb3c6IGVsbGlwc2lzO1xuICBwYWRkaW5nLWJsb2NrOiAwO1xuICBwYWRkaW5nLWlubGluZTogdmFyKC0taW5wdXQtcGFkZGluZy1zdGFydCkgdmFyKC0taW5wdXQtcGFkZGluZy1lbmQpO1xuICBoZWlnaHQ6IDEwMCUgIWltcG9ydGFudDtcbiAgbWluLWhlaWdodDogdW5zZXQ7XG4gIHdpZHRoOiAxMDAlO1xufVxuLmlucHV0LWZpZWxkX19pbnB1dFtkYXRhLXYtYWI4ZDc2NzFdOjpwbGFjZWhvbGRlciB7XG4gIGNvbG9yOiB2YXIoLS1jb2xvci10ZXh0LW1heGNvbnRyYXN0KTtcbn1cbi5pbnB1dC1maWVsZF9faW5wdXRbZGF0YS12LWFiOGQ3NjcxXTo6LXdlYmtpdC1zZWFyY2gtY2FuY2VsLWJ1dHRvbiB7XG4gIGRpc3BsYXk6IG5vbmU7XG59XG4uaW5wdXQtZmllbGRfX2lucHV0W2RhdGEtdi1hYjhkNzY3MV06Oi13ZWJraXQtc2VhcmNoLWRlY29yYXRpb24sIC5pbnB1dC1maWVsZF9faW5wdXRbZGF0YS12LWFiOGQ3NjcxXTo6LXdlYmtpdC1zZWFyY2gtcmVzdWx0cy1idXR0b24sIC5pbnB1dC1maWVsZF9faW5wdXRbZGF0YS12LWFiOGQ3NjcxXTo6LXdlYmtpdC1zZWFyY2gtcmVzdWx0cy1kZWNvcmF0aW9uLCAuaW5wdXQtZmllbGRfX2lucHV0W2RhdGEtdi1hYjhkNzY3MV06Oi1tcy1jbGVhciB7XG4gIGRpc3BsYXk6IG5vbmU7XG59XG4uaW5wdXQtZmllbGRfX2lucHV0W2RhdGEtdi1hYjhkNzY3MV06YWN0aXZlOm5vdChbZGlzYWJsZWRdKSwgLmlucHV0LWZpZWxkX19pbnB1dFtkYXRhLXYtYWI4ZDc2NzFdOmZvY3VzOm5vdChbZGlzYWJsZWRdKSB7XG4gIC0taW5wdXQtYm9yZGVyLWNvbG9yOiB2YXIoLS1jb2xvci1tYWluLXRleHQpO1xufVxuLmlucHV0LWZpZWxkX19pbnB1dDpmb2N1cyArIC5pbnB1dC1maWVsZF9fbGFiZWxbZGF0YS12LWFiOGQ3NjcxXSwgLmlucHV0LWZpZWxkX19pbnB1dDpob3Zlcjpub3QoOnBsYWNlaG9sZGVyLXNob3duKSArIC5pbnB1dC1maWVsZF9fbGFiZWxbZGF0YS12LWFiOGQ3NjcxXSB7XG4gIGNvbG9yOiB2YXIoLS1jb2xvci1tYWluLXRleHQpO1xufVxuLmlucHV0LWZpZWxkX19pbnB1dFtkYXRhLXYtYWI4ZDc2NzFdOmZvY3VzIHtcbiAgY3Vyc29yOiB0ZXh0O1xufVxuLmlucHV0LWZpZWxkX19pbnB1dFtkYXRhLXYtYWI4ZDc2NzFdOmRpc2FibGVkIHtcbiAgY3Vyc29yOiBkZWZhdWx0O1xufVxuLmlucHV0LWZpZWxkX19pbnB1dFtkYXRhLXYtYWI4ZDc2NzFdOmZvY3VzLXZpc2libGUge1xuICBib3gtc2hhZG93OiB1bnNldCAhaW1wb3J0YW50O1xufVxuLmlucHV0LWZpZWxkX19pbnB1dC0tc3VjY2Vzc1tkYXRhLXYtYWI4ZDc2NzFdIHtcbiAgYm9yZGVyLWNvbG9yOiB2YXIoLS1jb2xvci1ib3JkZXItc3VjY2VzcywgdmFyKC0tY29sb3Itc3VjY2VzcykpICFpbXBvcnRhbnQ7XG59XG4uaW5wdXQtZmllbGRfX2lucHV0LS1zdWNjZXNzW2RhdGEtdi1hYjhkNzY3MV06Zm9jdXMtdmlzaWJsZSB7XG4gIGJveC1zaGFkb3c6IHJnYigyNDgsIDI1MCwgMjUyKSAwcHggMHB4IDBweCAycHgsIHZhcigtLWNvbG9yLXByaW1hcnktZWxlbWVudCkgMHB4IDBweCAwcHggNHB4LCByZ2JhKDAsIDAsIDAsIDAuMDUpIDBweCAxcHggMnB4IDBweDtcbn1cbi5pbnB1dC1maWVsZF9faW5wdXQtLWVycm9yW2RhdGEtdi1hYjhkNzY3MV0sIC5pbnB1dC1maWVsZF9faW5wdXRbZGF0YS12LWFiOGQ3NjcxXTp1c2VyLWludmFsaWQge1xuICBib3JkZXItY29sb3I6IHZhcigtLWNvbG9yLWJvcmRlci1lcnJvciwgdmFyKC0tY29sb3ItZXJyb3IpKSAhaW1wb3J0YW50O1xufVxuLmlucHV0LWZpZWxkX19pbnB1dC0tZXJyb3JbZGF0YS12LWFiOGQ3NjcxXTpmb2N1cy12aXNpYmxlLCAuaW5wdXQtZmllbGRfX2lucHV0W2RhdGEtdi1hYjhkNzY3MV06dXNlci1pbnZhbGlkOmZvY3VzLXZpc2libGUge1xuICBib3gtc2hhZG93OiByZ2IoMjQ4LCAyNTAsIDI1MikgMHB4IDBweCAwcHggMnB4LCB2YXIoLS1jb2xvci1wcmltYXJ5LWVsZW1lbnQpIDBweCAwcHggMHB4IDRweCwgcmdiYSgwLCAwLCAwLCAwLjA1KSAwcHggMXB4IDJweCAwcHg7XG59XG4uaW5wdXQtZmllbGQ6bm90KC5pbnB1dC1maWVsZC0tbGFiZWwtb3V0c2lkZSkgLmlucHV0LWZpZWxkX19pbnB1dFtkYXRhLXYtYWI4ZDc2NzFdOm5vdCg6Zm9jdXMpOjpwbGFjZWhvbGRlciB7XG4gIG9wYWNpdHk6IDA7XG59XG4uaW5wdXQtZmllbGRfX2xhYmVsW2RhdGEtdi1hYjhkNzY3MV0ge1xuICAtLWlucHV0LWxhYmVsLWZvbnQtc2l6ZTogdmFyKC0tZGVmYXVsdC1mb250LXNpemUpO1xuICBwb3NpdGlvbjogYWJzb2x1dGU7XG4gIG1hcmdpbi1pbmxpbmU6IHZhcigtLWlucHV0LXBhZGRpbmctc3RhcnQpIHZhcigtLWlucHV0LXBhZGRpbmctZW5kKTtcbiAgbWF4LXdpZHRoOiBmaXQtY29udGVudDtcbiAgZm9udC1zaXplOiB2YXIoLS1pbnB1dC1sYWJlbC1mb250LXNpemUpO1xuICBpbnNldC1ibG9jay1zdGFydDogY2FsYygodmFyKC0tZGVmYXVsdC1jbGlja2FibGUtYXJlYSkgLSAxbGgpIC8gMik7XG4gIGluc2V0LWlubGluZTogdmFyKC0tYm9yZGVyLXdpZHRoLWlucHV0LWZvY3VzZWQsIDJweCk7XG4gIGNvbG9yOiB2YXIoLS1jb2xvci10ZXh0LW1heGNvbnRyYXN0KTtcbiAgd2hpdGUtc3BhY2U6IG5vd3JhcDtcbiAgb3ZlcmZsb3c6IGhpZGRlbjtcbiAgdGV4dC1vdmVyZmxvdzogZWxsaXBzaXM7XG4gIHBvaW50ZXItZXZlbnRzOiBub25lO1xuICB0cmFuc2l0aW9uOiBoZWlnaHQgdmFyKC0tYW5pbWF0aW9uLXF1aWNrKSwgaW5zZXQtYmxvY2stc3RhcnQgdmFyKC0tYW5pbWF0aW9uLXF1aWNrKSwgZm9udC1zaXplIHZhcigtLWFuaW1hdGlvbi1xdWljayksIGNvbG9yIHZhcigtLWFuaW1hdGlvbi1xdWljayksIGJhY2tncm91bmQtY29sb3IgdmFyKC0tYW5pbWF0aW9uLXF1aWNrKSB2YXIoLS1hbmltYXRpb24tc2xvdyk7XG59XG4uaW5wdXQtZmllbGRfX2lucHV0OmZvY3VzICsgLmlucHV0LWZpZWxkX19sYWJlbFtkYXRhLXYtYWI4ZDc2NzFdLCAuaW5wdXQtZmllbGRfX2lucHV0Om5vdCg6cGxhY2Vob2xkZXItc2hvd24pICsgLmlucHV0LWZpZWxkX19sYWJlbFtkYXRhLXYtYWI4ZDc2NzFdIHtcbiAgLS1pbnB1dC1sYWJlbC1mb250LXNpemU6IDEzcHg7XG4gIGxpbmUtaGVpZ2h0OiAxLjU7XG4gIGluc2V0LWJsb2NrLXN0YXJ0OiBjYWxjKC0xLjUgKiB2YXIoLS1pbnB1dC1sYWJlbC1mb250LXNpemUpIC8gMik7XG4gIGZvbnQtd2VpZ2h0OiA1MDA7XG4gIGJvcmRlci1yYWRpdXM6IHZhcigtLWRlZmF1bHQtZ3JpZC1iYXNlbGluZSkgdmFyKC0tZGVmYXVsdC1ncmlkLWJhc2VsaW5lKSAwIDA7XG4gIGJhY2tncm91bmQtY29sb3I6IHZhcigtLWNvbG9yLW1haW4tYmFja2dyb3VuZCk7XG4gIHBhZGRpbmctaW5saW5lOiB2YXIoLS1kZWZhdWx0LWdyaWQtYmFzZWxpbmUpO1xuICBtYXJnaW4taW5saW5lOiBjYWxjKHZhcigtLWlucHV0LXBhZGRpbmctc3RhcnQpIC0gdmFyKC0tZGVmYXVsdC1ncmlkLWJhc2VsaW5lKSkgY2FsYyh2YXIoLS1pbnB1dC1wYWRkaW5nLWVuZCkgLSB2YXIoLS1kZWZhdWx0LWdyaWQtYmFzZWxpbmUpKTtcbiAgdHJhbnNpdGlvbjogaGVpZ2h0IHZhcigtLWFuaW1hdGlvbi1xdWljayksIGluc2V0LWJsb2NrLXN0YXJ0IHZhcigtLWFuaW1hdGlvbi1xdWljayksIGZvbnQtc2l6ZSB2YXIoLS1hbmltYXRpb24tcXVpY2spLCBjb2xvciB2YXIoLS1hbmltYXRpb24tcXVpY2spO1xufVxuLmlucHV0LWZpZWxkX19pY29uW2RhdGEtdi1hYjhkNzY3MV0ge1xuICBwb3NpdGlvbjogYWJzb2x1dGU7XG4gIGhlaWdodDogdmFyKC0tZGVmYXVsdC1jbGlja2FibGUtYXJlYSk7XG4gIHdpZHRoOiB2YXIoLS1kZWZhdWx0LWNsaWNrYWJsZS1hcmVhKTtcbiAgZGlzcGxheTogZmxleDtcbiAgYWxpZ24taXRlbXM6IGNlbnRlcjtcbiAganVzdGlmeS1jb250ZW50OiBjZW50ZXI7XG4gIG9wYWNpdHk6IDAuNztcbiAgaW5zZXQtYmxvY2stZW5kOiAwO1xufVxuLmlucHV0LWZpZWxkX19pY29uLS1sZWFkaW5nW2RhdGEtdi1hYjhkNzY3MV0ge1xuICBpbnNldC1pbmxpbmUtc3RhcnQ6IDBweDtcbn1cbi5pbnB1dC1maWVsZF9faWNvbi0tdHJhaWxpbmdbZGF0YS12LWFiOGQ3NjcxXSB7XG4gIGluc2V0LWlubGluZS1lbmQ6IDBweDtcbn1cbi5pbnB1dC1maWVsZF9fdHJhaWxpbmctYnV0dG9uW2RhdGEtdi1hYjhkNzY3MV0ge1xuICAtLWJ1dHRvbi1zaXplOiBjYWxjKHZhcigtLWRlZmF1bHQtY2xpY2thYmxlLWFyZWEpIC0gMiAqIHZhcigtLWJvcmRlci13aWR0aC1pbnB1dC1mb2N1c2VkLCAycHgpKSAhaW1wb3J0YW50O1xuICAtLWJ1dHRvbi1yYWRpdXM6IGNhbGModmFyKC0taW5wdXQtYm9yZGVyLXJhZGl1cykgLSB2YXIoLS1ib3JkZXItd2lkdGgtaW5wdXQtZm9jdXNlZCwgMnB4KSk7XG59XG4uaW5wdXQtZmllbGRfX3RyYWlsaW5nLWJ1dHRvbi5idXR0b24tdnVlW2RhdGEtdi1hYjhkNzY3MV0ge1xuICBwb3NpdGlvbjogYWJzb2x1dGU7XG4gIHRvcDogdmFyKC0tYm9yZGVyLXdpZHRoLWlucHV0LWZvY3VzZWQsIDJweCk7XG4gIGluc2V0LWlubGluZS1lbmQ6IHZhcigtLWJvcmRlci13aWR0aC1pbnB1dC1mb2N1c2VkLCAycHgpO1xufVxuLmlucHV0LWZpZWxkX190cmFpbGluZy1idXR0b24uYnV0dG9uLXZ1ZVtkYXRhLXYtYWI4ZDc2NzFdOmZvY3VzLXZpc2libGUge1xuICBib3gtc2hhZG93OiBub25lICFpbXBvcnRhbnQ7XG59XG4uaW5wdXQtZmllbGRfX2hlbHBlci10ZXh0LW1lc3NhZ2VbZGF0YS12LWFiOGQ3NjcxXSB7XG4gIHBhZGRpbmctYmxvY2s6IDRweDtcbiAgcGFkZGluZy1pbmxpbmU6IHZhcigtLWJvcmRlci1yYWRpdXMtbGFyZ2UpO1xuICBkaXNwbGF5OiBmbGV4O1xuICBhbGlnbi1pdGVtczogY2VudGVyO1xuICBjb2xvcjogdmFyKC0tY29sb3ItdGV4dC1tYXhjb250cmFzdCk7XG59XG4uaW5wdXQtZmllbGRfX2hlbHBlci10ZXh0LW1lc3NhZ2VfX2ljb25bZGF0YS12LWFiOGQ3NjcxXSB7XG4gIG1hcmdpbi1pbmxpbmUtZW5kOiA4cHg7XG59XG4uaW5wdXQtZmllbGRfX2hlbHBlci10ZXh0LW1lc3NhZ2UtLWVycm9yW2RhdGEtdi1hYjhkNzY3MV0ge1xuICBjb2xvcjogdmFyKC0tY29sb3ItdGV4dC1lcnJvciwgdmFyKC0tY29sb3ItZXJyb3IpKTtcbn1cbi5pbnB1dC1maWVsZC0tZXJyb3IgLmlucHV0LWZpZWxkX19pbnB1dFtkYXRhLXYtYWI4ZDc2NzFdLCAuaW5wdXQtZmllbGRfX2lucHV0W2RhdGEtdi1hYjhkNzY3MV06dXNlci1pbnZhbGlkIHtcbiAgLS1pbnB1dC1ib3JkZXItY29sb3I6IHZhcigtLWNvbG9yLWJvcmRlci1lcnJvciwgdmFyKC0tY29sb3ItZXJyb3IpKSAhaW1wb3J0YW50O1xufVxuLmlucHV0LWZpZWxkLS1lcnJvciAuaW5wdXQtZmllbGRfX2lucHV0W2RhdGEtdi1hYjhkNzY3MV06Zm9jdXMtdmlzaWJsZSwgLmlucHV0LWZpZWxkX19pbnB1dFtkYXRhLXYtYWI4ZDc2NzFdOnVzZXItaW52YWxpZDpmb2N1cy12aXNpYmxlIHtcbiAgYm94LXNoYWRvdzogcmdiKDI0OCwgMjUwLCAyNTIpIDBweCAwcHggMHB4IDJweCwgdmFyKC0tY29sb3ItcHJpbWFyeS1lbGVtZW50KSAwcHggMHB4IDBweCA0cHgsIHJnYmEoMCwgMCwgMCwgMC4wNSkgMHB4IDFweCAycHggMHB4O1xufVxuLmlucHV0LWZpZWxkLS1zdWNjZXNzIC5pbnB1dC1maWVsZF9faW5wdXRbZGF0YS12LWFiOGQ3NjcxXSB7XG4gIC0taW5wdXQtYm9yZGVyLWNvbG9yOiB2YXIoLS1jb2xvci1ib3JkZXItc3VjY2VzcywgdmFyKC0tY29sb3Itc3VjY2VzcykpICFpbXBvcnRhbnQ7XG59XG4uaW5wdXQtZmllbGQtLXN1Y2Nlc3MgLmlucHV0LWZpZWxkX19pbnB1dFtkYXRhLXYtYWI4ZDc2NzFdOmZvY3VzLXZpc2libGUge1xuICBib3gtc2hhZG93OiByZ2IoMjQ4LCAyNTAsIDI1MikgMHB4IDBweCAwcHggMnB4LCB2YXIoLS1jb2xvci1wcmltYXJ5LWVsZW1lbnQpIDBweCAwcHggMHB4IDRweCwgcmdiYSgwLCAwLCAwLCAwLjA1KSAwcHggMXB4IDJweCAwcHg7XG59Il0sInNvdXJjZVJvb3QiOiIifQ== */</style><style>.vue-password-confirmation {
display: flex;
flex-direction: column;
margin-inline: 6px;
margin-block-end: 6px;
gap: 10px 0;
}
.vue-password-confirmation__form {
display: flex;
flex-direction: column;
gap: 8px 0;
padding: 2px;
}
.vue-password-confirmation__submit {
align-self: end;
}
/*# sourceMappingURL=data:application/json;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIndlYnBhY2s6Ly8uL25vZGVfbW9kdWxlcy9AbmV4dGNsb3VkL3Bhc3N3b3JkLWNvbmZpcm1hdGlvbi9kaXN0L3N0eWxlLmNzcyJdLCJuYW1lcyI6W10sIm1hcHBpbmdzIjoiQUFBQTtFQUNFLGFBQWE7RUFDYixzQkFBc0I7RUFDdEIsa0JBQWtCO0VBQ2xCLHFCQUFxQjtFQUNyQixXQUFXO0FBQ2I7QUFDQTtFQUNFLGFBQWE7RUFDYixzQkFBc0I7RUFDdEIsVUFBVTtFQUNWLFlBQVk7QUFDZDtBQUNBO0VBQ0UsZUFBZTtBQUNqQiIsInNvdXJjZXNDb250ZW50IjpbIi52dWUtcGFzc3dvcmQtY29uZmlybWF0aW9uIHtcbiAgZGlzcGxheTogZmxleDtcbiAgZmxleC1kaXJlY3Rpb246IGNvbHVtbjtcbiAgbWFyZ2luLWlubGluZTogNnB4O1xuICBtYXJnaW4tYmxvY2stZW5kOiA2cHg7XG4gIGdhcDogMTBweCAwO1xufVxuLnZ1ZS1wYXNzd29yZC1jb25maXJtYXRpb25fX2Zvcm0ge1xuICBkaXNwbGF5OiBmbGV4O1xuICBmbGV4LWRpcmVjdGlvbjogY29sdW1uO1xuICBnYXA6IDhweCAwO1xuICBwYWRkaW5nOiAycHg7XG59XG4udnVlLXBhc3N3b3JkLWNvbmZpcm1hdGlvbl9fc3VibWl0IHtcbiAgYWxpZ24tc2VsZjogZW5kO1xufSJdLCJzb3VyY2VSb290IjoiIn0= */</style><style>/**
* SPDX-FileCopyrightText: 2019 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/**
* SPDX-FileCopyrightText: 2021 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/*
* Ensure proper alignment of the vue material icons
*/
.material-design-icon[data-v-cfa76919] {
display: flex;
align-self: center;
justify-self: center;
align-items: center;
justify-content: center;
}
.checkbox-content[data-v-cfa76919] {
display: flex;
align-items: center;
flex-direction: row;
gap: var(--default-grid-baseline);
user-select: none;
min-height: var(--default-clickable-area);
border-radius: var(--checkbox-radio-switch--border-radius);
padding: var(--default-grid-baseline) calc((var(--default-clickable-area) - var(--icon-height)) / 2);
width: 100%;
max-width: fit-content;
}
.checkbox-content__wrapper[data-v-cfa76919] {
flex: 1 0;
}
.checkbox-content__text[data-v-cfa76919]:empty {
display: none;
}
.checkbox-content-checkbox:not(.checkbox-content--button-variant) .checkbox-content__icon[data-v-cfa76919], .checkbox-content-radio:not(.checkbox-content--button-variant) .checkbox-content__icon[data-v-cfa76919], .checkbox-content-switch:not(.checkbox-content--button-variant) .checkbox-content__icon[data-v-cfa76919] {
margin-block: calc((var(--default-clickable-area) - 2 * var(--default-grid-baseline) - var(--icon-height)) / 2) auto;
}
.checkbox-content-checkbox:not(.checkbox-content--button-variant) .checkbox-content__icon--has-description[data-v-cfa76919], .checkbox-content-radio:not(.checkbox-content--button-variant) .checkbox-content__icon--has-description[data-v-cfa76919], .checkbox-content-switch:not(.checkbox-content--button-variant) .checkbox-content__icon--has-description[data-v-cfa76919] {
display: flex;
align-items: center;
margin-block-end: 0;
align-self: start;
}
.checkbox-content__icon > *[data-v-cfa76919] {
width: var(--icon-size);
height: var(--icon-height);
color: var(--color-primary-element);
}
.checkbox-content__description[data-v-cfa76919] {
display: block;
color: var(--color-text-maxcontrast);
}
.checkbox-content--button-variant .checkbox-content__icon:not(.checkbox-content__icon--checked) > *[data-v-cfa76919] {
color: var(--color-primary-element);
}
.checkbox-content--button-variant .checkbox-content__icon--checked > *[data-v-cfa76919] {
color: var(--color-primary-element-text);
}
.checkbox-content--has-text[data-v-cfa76919] {
padding-right: calc((var(--default-clickable-area) - 16px) / 2);
}
.checkbox-content[data-v-cfa76919], .checkbox-content *[data-v-cfa76919] {
cursor: pointer;
flex-shrink: 0;
}/**
* SPDX-FileCopyrightText: 2019 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/**
* SPDX-FileCopyrightText: 2021 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/*
* Ensure proper alignment of the vue material icons
*/
.material-design-icon[data-v-24ed12a5] {
display: flex;
align-self: center;
justify-self: center;
align-items: center;
justify-content: center;
}
.checkbox-radio-switch[data-v-24ed12a5] {
--icon-size: var(--1f97b3de);
--icon-height: var(--be84d992);
display: flex;
align-items: center;
color: var(--color-main-text);
background-color: transparent;
box-sizing: border-box;
font-size: var(--default-font-size);
line-height: var(--default-line-height);
padding: 0;
position: relative;
}
.checkbox-radio-switch *[data-v-24ed12a5] {
box-sizing: border-box;
}
.checkbox-radio-switch__input[data-v-24ed12a5] {
position: absolute;
z-index: -1;
opacity: 0 !important;
width: var(--icon-size);
height: var(--icon-size);
margin: 4px calc((var(--default-clickable-area) - 16px) / 2);
}
.checkbox-radio-switch__input:focus-visible + .checkbox-radio-switch__content[data-v-24ed12a5], .checkbox-radio-switch__input[data-v-24ed12a5]:focus-visible {
outline: 2px solid var(--color-main-text);
border-color: var(--color-main-background);
outline-offset: -2px;
}
.checkbox-radio-switch--disabled .checkbox-radio-switch__content[data-v-24ed12a5] {
opacity: 0.5;
}
.checkbox-radio-switch--disabled .checkbox-radio-switch__content[data-v-24ed12a5] .checkbox-radio-switch__icon > * {
color: var(--color-main-text);
}
.checkbox-radio-switch--disabled .checkbox-radio-switch__content.checkbox-content[data-v-24ed12a5], .checkbox-radio-switch--disabled .checkbox-radio-switch__content.checkbox-content[data-v-24ed12a5] *:not(a) {
cursor: default !important;
}
.checkbox-radio-switch:not(.checkbox-radio-switch--disabled, .checkbox-radio-switch--checked):focus-within .checkbox-radio-switch__content[data-v-24ed12a5], .checkbox-radio-switch:not(.checkbox-radio-switch--disabled, .checkbox-radio-switch--checked) .checkbox-radio-switch__content[data-v-24ed12a5]:hover {
background-color: var(--color-background-hover);
}
.checkbox-radio-switch--checked:not(.checkbox-radio-switch--disabled):focus-within .checkbox-radio-switch__content[data-v-24ed12a5], .checkbox-radio-switch--checked:not(.checkbox-radio-switch--disabled) .checkbox-radio-switch__content[data-v-24ed12a5]:hover {
background-color: var(--color-primary-element-hover);
}
.checkbox-radio-switch--checked:not(.checkbox-radio-switch--button-variant):not(.checkbox-radio-switch--disabled):focus-within .checkbox-radio-switch__content[data-v-24ed12a5], .checkbox-radio-switch--checked:not(.checkbox-radio-switch--button-variant):not(.checkbox-radio-switch--disabled) .checkbox-radio-switch__content[data-v-24ed12a5]:hover {
background-color: var(--color-primary-element-light-hover);
}
.checkbox-radio-switch-switch[data-v-24ed12a5]:not(.checkbox-radio-switch--checked) .checkbox-radio-switch__icon > * {
color: var(--color-text-maxcontrast);
}
.checkbox-radio-switch-switch.checkbox-radio-switch--disabled.checkbox-radio-switch--checked[data-v-24ed12a5] .checkbox-radio-switch__icon > * {
color: var(--color-primary-element-light);
}
.checkbox-radio-switch[data-v-24ed12a5] {
--checkbox-radio-switch--border-radius: var(--border-radius-element, calc(var(--default-clickable-area) / 2));
--checkbox-radio-switch--border-radius-outer: calc(var(--checkbox-radio-switch--border-radius) + 2px);
}
.checkbox-radio-switch--button-variant.checkbox-radio-switch[data-v-24ed12a5] {
background-color: var(--color-main-background);
border: 2px solid var(--color-border-maxcontrast);
overflow: hidden;
}
.checkbox-radio-switch--button-variant.checkbox-radio-switch--checked[data-v-24ed12a5] {
font-weight: bold;
}
.checkbox-radio-switch--button-variant.checkbox-radio-switch--checked .checkbox-radio-switch__content[data-v-24ed12a5] {
background-color: var(--color-primary-element);
color: var(--color-primary-element-text);
}
.checkbox-radio-switch--button-variant[data-v-24ed12a5] .checkbox-radio-switch__text {
overflow: hidden;
text-overflow: ellipsis;
white-space: nowrap;
width: 100%;
}
.checkbox-radio-switch--button-variant[data-v-24ed12a5]:not(.checkbox-radio-switch--checked) .checkbox-radio-switch__icon > * {
color: var(--color-main-text);
}
.checkbox-radio-switch--button-variant[data-v-24ed12a5] .checkbox-radio-switch__icon:empty {
display: none;
}
.checkbox-radio-switch--button-variant[data-v-24ed12a5]:not(.checkbox-radio-switch--button-variant-v-grouped):not(.checkbox-radio-switch--button-variant-h-grouped), .checkbox-radio-switch--button-variant .checkbox-radio-switch__content[data-v-24ed12a5] {
border-radius: var(--checkbox-radio-switch--border-radius);
}
.checkbox-radio-switch[data-v-24ed12a5] {
/* Special rules for vertical button groups */
}
.checkbox-radio-switch--button-variant-v-grouped .checkbox-radio-switch__content[data-v-24ed12a5] {
flex-basis: 100%;
max-width: unset;
}
.checkbox-radio-switch--button-variant-v-grouped[data-v-24ed12a5]:first-of-type {
border-start-start-radius: var(--checkbox-radio-switch--border-radius-outer);
border-start-end-radius: var(--checkbox-radio-switch--border-radius-outer);
}
.checkbox-radio-switch--button-variant-v-grouped[data-v-24ed12a5]:last-of-type {
border-end-start-radius: var(--checkbox-radio-switch--border-radius-outer);
border-end-end-radius: var(--checkbox-radio-switch--border-radius-outer);
}
.checkbox-radio-switch--button-variant-v-grouped[data-v-24ed12a5]:not(:last-of-type) {
border-bottom: 0 !important;
}
.checkbox-radio-switch--button-variant-v-grouped:not(:last-of-type) .checkbox-radio-switch__content[data-v-24ed12a5] {
margin-bottom: 2px;
}
.checkbox-radio-switch--button-variant-v-grouped[data-v-24ed12a5]:not(:first-of-type) {
border-top: 0 !important;
}
.checkbox-radio-switch[data-v-24ed12a5] {
/* Special rules for horizontal button groups */
}
.checkbox-radio-switch--button-variant-h-grouped[data-v-24ed12a5]:first-of-type {
border-start-start-radius: var(--checkbox-radio-switch--border-radius-outer);
border-end-start-radius: var(--checkbox-radio-switch--border-radius-outer);
}
.checkbox-radio-switch--button-variant-h-grouped[data-v-24ed12a5]:last-of-type {
border-start-end-radius: var(--checkbox-radio-switch--border-radius-outer);
border-end-end-radius: var(--checkbox-radio-switch--border-radius-outer);
}
.checkbox-radio-switch--button-variant-h-grouped[data-v-24ed12a5]:not(:last-of-type) {
border-inline-end: 0 !important;
}
.checkbox-radio-switch--button-variant-h-grouped:not(:last-of-type) .checkbox-radio-switch__content[data-v-24ed12a5] {
margin-inline-end: 2px;
}
.checkbox-radio-switch--button-variant-h-grouped[data-v-24ed12a5]:not(:first-of-type) {
border-inline-start: 0 !important;
}
.checkbox-radio-switch--button-variant-h-grouped[data-v-24ed12a5] .checkbox-radio-switch__text {
text-align: center;
display: flex;
align-items: center;
}
.checkbox-radio-switch--button-variant-h-grouped .checkbox-radio-switch__content[data-v-24ed12a5] {
flex-direction: column;
justify-content: center;
width: 100%;
margin: 0;
gap: 0;
}
/*# sourceMappingURL=data:application/json;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIndlYnBhY2s6Ly8uL25vZGVfbW9kdWxlcy9AbmV4dGNsb3VkL3Z1ZS9kaXN0L2Fzc2V0cy9OY0NoZWNrYm94UmFkaW9Td2l0Y2gtQmNIS3QtbGYuY3NzIl0sIm5hbWVzIjpbXSwibWFwcGluZ3MiOiJBQUFBOzs7RUFHRTtBQUNGOzs7RUFHRTtBQUNGOztDQUVDO0FBQ0Q7RUFDRSxhQUFhO0VBQ2Isa0JBQWtCO0VBQ2xCLG9CQUFvQjtFQUNwQixtQkFBbUI7RUFDbkIsdUJBQXVCO0FBQ3pCO0FBQ0E7RUFDRSxhQUFhO0VBQ2IsbUJBQW1CO0VBQ25CLG1CQUFtQjtFQUNuQixpQ0FBaUM7RUFDakMsaUJBQWlCO0VBQ2pCLHlDQUF5QztFQUN6QywwREFBMEQ7RUFDMUQsb0dBQW9HO0VBQ3BHLFdBQVc7RUFDWCxzQkFBc0I7QUFDeEI7QUFDQTtFQUNFLFNBQVM7QUFDWDtBQUNBO0VBQ0UsYUFBYTtBQUNmO0FBQ0E7RUFDRSxvSEFBb0g7QUFDdEg7QUFDQTtFQUNFLGFBQWE7RUFDYixtQkFBbUI7RUFDbkIsbUJBQW1CO0VBQ25CLGlCQUFpQjtBQUNuQjtBQUNBO0VBQ0UsdUJBQXVCO0VBQ3ZCLDBCQUEwQjtFQUMxQixtQ0FBbUM7QUFDckM7QUFDQTtFQUNFLGNBQWM7RUFDZCxvQ0FBb0M7QUFDdEM7QUFDQTtFQUNFLG1DQUFtQztBQUNyQztBQUNBO0VBQ0Usd0NBQXdDO0FBQzFDO0FBQ0E7RUFDRSwrREFBK0Q7QUFDakU7QUFDQTtFQUNFLGVBQWU7RUFDZixjQUFjO0FBQ2hCLENBQUM7OztFQUdDO0FBQ0Y7OztFQUdFO0FBQ0Y7O0NBRUM7QUFDRDtFQUNFLGFBQWE7RUFDYixrQkFBa0I7RUFDbEIsb0JBQW9CO0VBQ3BCLG1CQUFtQjtFQUNuQix1QkFBdUI7QUFDekI7QUFDQTtFQUNFLDRCQUE0QjtFQUM1Qiw4QkFBOEI7RUFDOUIsYUFBYTtFQUNiLG1CQUFtQjtFQUNuQiw2QkFBNkI7RUFDN0IsNkJBQTZCO0VBQzdCLHNCQUFzQjtFQUN0QixtQ0FBbUM7RUFDbkMsdUNBQXVDO0VBQ3ZDLFVBQVU7RUFDVixrQkFBa0I7QUFDcEI7QUFDQTtFQUNFLHNCQUFzQjtBQUN4QjtBQUNBO0VBQ0Usa0JBQWtCO0VBQ2xCLFdBQVc7RUFDWCxxQkFBcUI7RUFDckIsdUJBQXVCO0VBQ3ZCLHdCQUF3QjtFQUN4Qiw0REFBNEQ7QUFDOUQ7QUFDQTtFQUNFLHlDQUF5QztFQUN6QywwQ0FBMEM7RUFDMUMsb0JBQW9CO0FBQ3RCO0FBQ0E7RUFDRSxZQUFZO0FBQ2Q7QUFDQTtFQUNFLDZCQUE2QjtBQUMvQjtBQUNBO0VBQ0UsMEJBQTBCO0FBQzVCO0FBQ0E7RUFDRSwrQ0FBK0M7QUFDakQ7QUFDQTtFQUNFLG9EQUFvRDtBQUN0RDtBQUNBO0VBQ0UsMERBQTBEO0FBQzVEO0FBQ0E7RUFDRSxvQ0FBb0M7QUFDdEM7QUFDQTtFQUNFLHlDQUF5QztBQUMzQztBQUNBO0VBQ0UsNkdBQTZHO0VBQzdHLHFHQUFxRztBQUN2RztBQUNBO0VBQ0UsOENBQThDO0VBQzlDLGlEQUFpRDtFQUNqRCxnQkFBZ0I7QUFDbEI7QUFDQTtFQUNFLGlCQUFpQjtBQUNuQjtBQUNBO0VBQ0UsOENBQThDO0VBQzlDLHdDQUF3QztBQUMxQztBQUNBO0VBQ0UsZ0JBQWdCO0VBQ2hCLHVCQUF1QjtFQUN2QixtQkFBbUI7RUFDbkIsV0FBVztBQUNiO0FBQ0E7RUFDRSw2QkFBNkI7QUFDL0I7QUFDQTtFQUNFLGFBQWE7QUFDZjtBQUNBO0VBQ0UsMERBQTBEO0FBQzVEO0FBQ0E7RUFDRSw2Q0FBNkM7QUFDL0M7QUFDQTtFQUNFLGdCQUFnQjtFQUNoQixnQkFBZ0I7QUFDbEI7QUFDQTtFQUNFLDRFQUE0RTtFQUM1RSwwRUFBMEU7QUFDNUU7QUFDQTtFQUNFLDBFQUEwRTtFQUMxRSx3RUFBd0U7QUFDMUU7QUFDQTtFQUNFLDJCQUEyQjtBQUM3QjtBQUNBO0VBQ0Usa0JBQWtCO0FBQ3BCO0FBQ0E7RUFDRSx3QkFBd0I7QUFDMUI7QUFDQTtFQUNFLCtDQUErQztBQUNqRDtBQUNBO0VBQ0UsNEVBQTRFO0VBQzVFLDBFQUEwRTtBQUM1RTtBQUNBO0VBQ0UsMEVBQTBFO0VBQzFFLHdFQUF3RTtBQUMxRTtBQUNBO0VBQ0UsK0JBQStCO0FBQ2pDO0FBQ0E7RUFDRSxzQkFBc0I7QUFDeEI7QUFDQTtFQUNFLGlDQUFpQztBQUNuQztBQUNBO0VBQ0Usa0JBQWtCO0VBQ2xCLGFBQWE7RUFDYixtQkFBbUI7QUFDckI7QUFDQTtFQUNFLHNCQUFzQjtFQUN0Qix1QkFBdUI7RUFDdkIsV0FBVztFQUNYLFNBQVM7RUFDVCxNQUFNO0FBQ1IiLCJzb3VyY2VzQ29udGVudCI6WyIvKipcbiAqIFNQRFgtRmlsZUNvcHlyaWdodFRleHQ6IDIwMTkgTmV4dGNsb3VkIEdtYkggYW5kIE5leHRjbG91ZCBjb250cmlidXRvcnNcbiAqIFNQRFgtTGljZW5zZS1JZGVudGlmaWVyOiBBR1BMLTMuMC1vci1sYXRlclxuICovXG4vKipcbiAqIFNQRFgtRmlsZUNvcHlyaWdodFRleHQ6IDIwMjEgTmV4dGNsb3VkIEdtYkggYW5kIE5leHRjbG91ZCBjb250cmlidXRvcnNcbiAqIFNQRFgtTGljZW5zZS1JZGVudGlmaWVyOiBBR1BMLTMuMC1vci1sYXRlclxuICovXG4vKlxuKiBFbnN1cmUgcHJvcGVyIGFsaWdubWVudCBvZiB0aGUgdnVlIG1hdGVyaWFsIGljb25zXG4qL1xuLm1hdGVyaWFsLWRlc2lnbi1pY29uW2RhdGEtdi1jZmE3NjkxOV0ge1xuICBkaXNwbGF5OiBmbGV4O1xuICBhbGlnbi1zZWxmOiBjZW50ZXI7XG4gIGp1c3RpZnktc2VsZjogY2VudGVyO1xuICBhbGlnbi1pdGVtczogY2VudGVyO1xuICBqdXN0aWZ5LWNvbnRlbnQ6IGNlbnRlcjtcbn1cbi5jaGVja2JveC1jb250ZW50W2RhdGEtdi1jZmE3NjkxOV0ge1xuICBkaXNwbGF5OiBmbGV4O1xuICBhbGlnbi1pdGVtczogY2VudGVyO1xuICBmbGV4LWRpcmVjdGlvbjogcm93O1xuICBnYXA6IHZhcigtLWRlZmF1bHQtZ3JpZC1iYXNlbGluZSk7XG4gIHVzZXItc2VsZWN0OiBub25lO1xuICBtaW4taGVpZ2h0OiB2YXIoLS1kZWZhdWx0LWNsaWNrYWJsZS1hcmVhKTtcbiAgYm9yZGVyLXJhZGl1czogdmFyKC0tY2hlY2tib3gtcmFkaW8tc3dpdGNoLS1ib3JkZXItcmFkaXVzKTtcbiAgcGFkZGluZzogdmFyKC0tZGVmYXVsdC1ncmlkLWJhc2VsaW5lKSBjYWxjKCh2YXIoLS1kZWZhdWx0LWNsaWNrYWJsZS1hcmVhKSAtIHZhcigtLWljb24taGVpZ2h0KSkgLyAyKTtcbiAgd2lkdGg6IDEwMCU7XG4gIG1heC13aWR0aDogZml0LWNvbnRlbnQ7XG59XG4uY2hlY2tib3gtY29udGVudF9fd3JhcHBlcltkYXRhLXYtY2ZhNzY5MTldIHtcbiAgZmxleDogMSAwO1xufVxuLmNoZWNrYm94LWNvbnRlbnRfX3RleHRbZGF0YS12LWNmYTc2OTE5XTplbXB0eSB7XG4gIGRpc3BsYXk6IG5vbmU7XG59XG4uY2hlY2tib3gtY29udGVudC1jaGVja2JveDpub3QoLmNoZWNrYm94LWNvbnRlbnQtLWJ1dHRvbi12YXJpYW50KSAuY2hlY2tib3gtY29udGVudF9faWNvbltkYXRhLXYtY2ZhNzY5MTldLCAuY2hlY2tib3gtY29udGVudC1yYWRpbzpub3QoLmNoZWNrYm94LWNvbnRlbnQtLWJ1dHRvbi12YXJpYW50KSAuY2hlY2tib3gtY29udGVudF9faWNvbltkYXRhLXYtY2ZhNzY5MTldLCAuY2hlY2tib3gtY29udGVudC1zd2l0Y2g6bm90KC5jaGVja2JveC1jb250ZW50LS1idXR0b24tdmFyaWFudCkgLmNoZWNrYm94LWNvbnRlbnRfX2ljb25bZGF0YS12LWNmYTc2OTE5XSB7XG4gIG1hcmdpbi1ibG9jazogY2FsYygodmFyKC0tZGVmYXVsdC1jbGlja2FibGUtYXJlYSkgLSAyICogdmFyKC0tZGVmYXVsdC1ncmlkLWJhc2VsaW5lKSAtIHZhcigtLWljb24taGVpZ2h0KSkgLyAyKSBhdXRvO1xufVxuLmNoZWNrYm94LWNvbnRlbnQtY2hlY2tib3g6bm90KC5jaGVja2JveC1jb250ZW50LS1idXR0b24tdmFyaWFudCkgLmNoZWNrYm94LWNvbnRlbnRfX2ljb24tLWhhcy1kZXNjcmlwdGlvbltkYXRhLXYtY2ZhNzY5MTldLCAuY2hlY2tib3gtY29udGVudC1yYWRpbzpub3QoLmNoZWNrYm94LWNvbnRlbnQtLWJ1dHRvbi12YXJpYW50KSAuY2hlY2tib3gtY29udGVudF9faWNvbi0taGFzLWRlc2NyaXB0aW9uW2RhdGEtdi1jZmE3NjkxOV0sIC5jaGVja2JveC1jb250ZW50LXN3aXRjaDpub3QoLmNoZWNrYm94LWNvbnRlbnQtLWJ1dHRvbi12YXJpYW50KSAuY2hlY2tib3gtY29udGVudF9faWNvbi0taGFzLWRlc2NyaXB0aW9uW2RhdGEtdi1jZmE3NjkxOV0ge1xuICBkaXNwbGF5OiBmbGV4O1xuICBhbGlnbi1pdGVtczogY2VudGVyO1xuICBtYXJnaW4tYmxvY2stZW5kOiAwO1xuICBhbGlnbi1zZWxmOiBzdGFydDtcbn1cbi5jaGVja2JveC1jb250ZW50X19pY29uID4gKltkYXRhLXYtY2ZhNzY5MTldIHtcbiAgd2lkdGg6IHZhcigtLWljb24tc2l6ZSk7XG4gIGhlaWdodDogdmFyKC0taWNvbi1oZWlnaHQpO1xuICBjb2xvcjogdmFyKC0tY29sb3ItcHJpbWFyeS1lbGVtZW50KTtcbn1cbi5jaGVja2JveC1jb250ZW50X19kZXNjcmlwdGlvbltkYXRhLXYtY2ZhNzY5MTldIHtcbiAgZGlzcGxheTogYmxvY2s7XG4gIGNvbG9yOiB2YXIoLS1jb2xvci10ZXh0LW1heGNvbnRyYXN0KTtcbn1cbi5jaGVja2JveC1jb250ZW50LS1idXR0b24tdmFyaWFudCAuY2hlY2tib3gtY29udGVudF9faWNvbjpub3QoLmNoZWNrYm94LWNvbnRlbnRfX2ljb24tLWNoZWNrZWQpID4gKltkYXRhLXYtY2ZhNzY5MTldIHtcbiAgY29sb3I6IHZhcigtLWNvbG9yLXByaW1hcnktZWxlbWVudCk7XG59XG4uY2hlY2tib3gtY29udGVudC0tYnV0dG9uLXZhcmlhbnQgLmNoZWNrYm94LWNvbnRlbnRfX2ljb24tLWNoZWNrZWQgPiAqW2RhdGEtdi1jZmE3NjkxOV0ge1xuICBjb2xvcjogdmFyKC0tY29sb3ItcHJpbWFyeS1lbGVtZW50LXRleHQpO1xufVxuLmNoZWNrYm94LWNvbnRlbnQtLWhhcy10ZXh0W2RhdGEtdi1jZmE3NjkxOV0ge1xuICBwYWRkaW5nLXJpZ2h0OiBjYWxjKCh2YXIoLS1kZWZhdWx0LWNsaWNrYWJsZS1hcmVhKSAtIDE2cHgpIC8gMik7XG59XG4uY2hlY2tib3gtY29udGVudFtkYXRhLXYtY2ZhNzY5MTldLCAuY2hlY2tib3gtY29udGVudCAqW2RhdGEtdi1jZmE3NjkxOV0ge1xuICBjdXJzb3I6IHBvaW50ZXI7XG4gIGZsZXgtc2hyaW5rOiAwO1xufS8qKlxuICogU1BEWC1GaWxlQ29weXJpZ2h0VGV4dDogMjAxOSBOZXh0Y2xvdWQgR21iSCBhbmQgTmV4dGNsb3VkIGNvbnRyaWJ1dG9yc1xuICogU1BEWC1MaWNlbnNlLUlkZW50aWZpZXI6IEFHUEwtMy4wLW9yLWxhdGVyXG4gKi9cbi8qKlxuICogU1BEWC1GaWxlQ29weXJpZ2h0VGV4dDogMjAyMSBOZXh0Y2xvdWQgR21iSCBhbmQgTmV4dGNsb3VkIGNvbnRyaWJ1dG9yc1xuICogU1BEWC1MaWNlbnNlLUlkZW50aWZpZXI6IEFHUEwtMy4wLW9yLWxhdGVyXG4gKi9cbi8qXG4qIEVuc3VyZSBwcm9wZXIgYWxpZ25tZW50IG9mIHRoZSB2dWUgbWF0ZXJpYWwgaWNvbnNcbiovXG4ubWF0ZXJpYWwtZGVzaWduLWljb25bZGF0YS12LTI0ZWQxMmE1XSB7XG4gIGRpc3BsYXk6IGZsZXg7XG4gIGFsaWduLXNlbGY6IGNlbnRlcjtcbiAganVzdGlmeS1zZWxmOiBjZW50ZXI7XG4gIGFsaWduLWl0ZW1zOiBjZW50ZXI7XG4gIGp1c3RpZnktY29udGVudDogY2VudGVyO1xufVxuLmNoZWNrYm94LXJhZGlvLXN3aXRjaFtkYXRhLXYtMjRlZDEyYTVdIHtcbiAgLS1pY29uLXNpemU6IHZhcigtLTFmOTdiM2RlKTtcbiAgLS1pY29uLWhlaWdodDogdmFyKC0tYmU4NGQ5OTIpO1xuICBkaXNwbGF5OiBmbGV4O1xuICBhbGlnbi1pdGVtczogY2VudGVyO1xuICBjb2xvcjogdmFyKC0tY29sb3ItbWFpbi10ZXh0KTtcbiAgYmFja2dyb3VuZC1jb2xvcjogdHJhbnNwYXJlbnQ7XG4gIGJveC1zaXppbmc6IGJvcmRlci1ib3g7XG4gIGZvbnQtc2l6ZTogdmFyKC0tZGVmYXVsdC1mb250LXNpemUpO1xuICBsaW5lLWhlaWdodDogdmFyKC0tZGVmYXVsdC1saW5lLWhlaWdodCk7XG4gIHBhZGRpbmc6IDA7XG4gIHBvc2l0aW9uOiByZWxhdGl2ZTtcbn1cbi5jaGVja2JveC1yYWRpby1zd2l0Y2ggKltkYXRhLXYtMjRlZDEyYTVdIHtcbiAgYm94LXNpemluZzogYm9yZGVyLWJveDtcbn1cbi5jaGVja2JveC1yYWRpby1zd2l0Y2hfX2lucHV0W2RhdGEtdi0yNGVkMTJhNV0ge1xuICBwb3NpdGlvbjogYWJzb2x1dGU7XG4gIHotaW5kZXg6IC0xO1xuICBvcGFjaXR5OiAwICFpbXBvcnRhbnQ7XG4gIHdpZHRoOiB2YXIoLS1pY29uLXNpemUpO1xuICBoZWlnaHQ6IHZhcigtLWljb24tc2l6ZSk7XG4gIG1hcmdpbjogNHB4IGNhbGMoKHZhcigtLWRlZmF1bHQtY2xpY2thYmxlLWFyZWEpIC0gMTZweCkgLyAyKTtcbn1cbi5jaGVja2JveC1yYWRpby1zd2l0Y2hfX2lucHV0OmZvY3VzLXZpc2libGUgKyAuY2hlY2tib3gtcmFkaW8tc3dpdGNoX19jb250ZW50W2RhdGEtdi0yNGVkMTJhNV0sIC5jaGVja2JveC1yYWRpby1zd2l0Y2hfX2lucHV0W2RhdGEtdi0yNGVkMTJhNV06Zm9jdXMtdmlzaWJsZSB7XG4gIG91dGxpbmU6IDJweCBzb2xpZCB2YXIoLS1jb2xvci1tYWluLXRleHQpO1xuICBib3JkZXItY29sb3I6IHZhcigtLWNvbG9yLW1haW4tYmFja2dyb3VuZCk7XG4gIG91dGxpbmUtb2Zmc2V0OiAtMnB4O1xufVxuLmNoZWNrYm94LXJhZGlvLXN3aXRjaC0tZGlzYWJsZWQgLmNoZWNrYm94LXJhZGlvLXN3aXRjaF9fY29udGVudFtkYXRhLXYtMjRlZDEyYTVdIHtcbiAgb3BhY2l0eTogMC41O1xufVxuLmNoZWNrYm94LXJhZGlvLXN3aXRjaC0tZGlzYWJsZWQgLmNoZWNrYm94LXJhZGlvLXN3aXRjaF9fY29udGVudFtkYXRhLXYtMjRlZDEyYTVdIC5jaGVja2JveC1yYWRpby1zd2l0Y2hfX2ljb24gPiAqIHtcbiAgY29sb3I6IHZhcigtLWNvbG9yLW1haW4tdGV4dCk7XG59XG4uY2hlY2tib3gtcmFkaW8tc3dpdGNoLS1kaXNhYmxlZCAuY2hlY2tib3gtcmFkaW8tc3dpdGNoX19jb250ZW50LmNoZWNrYm94LWNvbnRlbnRbZGF0YS12LTI0ZWQxMmE1XSwgLmNoZWNrYm94LXJhZGlvLXN3aXRjaC0tZGlzYWJsZWQgLmNoZWNrYm94LXJhZGlvLXN3aXRjaF9fY29udGVudC5jaGVja2JveC1jb250ZW50W2RhdGEtdi0yNGVkMTJhNV0gKjpub3QoYSkge1xuICBjdXJzb3I6IGRlZmF1bHQgIWltcG9ydGFudDtcbn1cbi5jaGVja2JveC1yYWRpby1zd2l0Y2g6bm90KC5jaGVja2JveC1yYWRpby1zd2l0Y2gtLWRpc2FibGVkLCAuY2hlY2tib3gtcmFkaW8tc3dpdGNoLS1jaGVja2VkKTpmb2N1cy13aXRoaW4gLmNoZWNrYm94LXJhZGlvLXN3aXRjaF9fY29udGVudFtkYXRhLXYtMjRlZDEyYTVdLCAuY2hlY2tib3gtcmFkaW8tc3dpdGNoOm5vdCguY2hlY2tib3gtcmFkaW8tc3dpdGNoLS1kaXNhYmxlZCwgLmNoZWNrYm94LXJhZGlvLXN3aXRjaC0tY2hlY2tlZCkgLmNoZWNrYm94LXJhZGlvLXN3aXRjaF9fY29udGVudFtkYXRhLXYtMjRlZDEyYTVdOmhvdmVyIHtcbiAgYmFja2dyb3VuZC1jb2xvcjogdmFyKC0tY29sb3ItYmFja2dyb3VuZC1ob3Zlcik7XG59XG4uY2hlY2tib3gtcmFkaW8tc3dpdGNoLS1jaGVja2VkOm5vdCguY2hlY2tib3gtcmFkaW8tc3dpdGNoLS1kaXNhYmxlZCk6Zm9jdXMtd2l0aGluIC5jaGVja2JveC1yYWRpby1zd2l0Y2hfX2NvbnRlbnRbZGF0YS12LTI0ZWQxMmE1XSwgLmNoZWNrYm94LXJhZGlvLXN3aXRjaC0tY2hlY2tlZDpub3QoLmNoZWNrYm94LXJhZGlvLXN3aXRjaC0tZGlzYWJsZWQpIC5jaGVja2JveC1yYWRpby1zd2l0Y2hfX2NvbnRlbnRbZGF0YS12LTI0ZWQxMmE1XTpob3ZlciB7XG4gIGJhY2tncm91bmQtY29sb3I6IHZhcigtLWNvbG9yLXByaW1hcnktZWxlbWVudC1ob3Zlcik7XG59XG4uY2hlY2tib3gtcmFkaW8tc3dpdGNoLS1jaGVja2VkOm5vdCguY2hlY2tib3gtcmFkaW8tc3dpdGNoLS1idXR0b24tdmFyaWFudCk6bm90KC5jaGVja2JveC1yYWRpby1zd2l0Y2gtLWRpc2FibGVkKTpmb2N1cy13aXRoaW4gLmNoZWNrYm94LXJhZGlvLXN3aXRjaF9fY29udGVudFtkYXRhLXYtMjRlZDEyYTVdLCAuY2hlY2tib3gtcmFkaW8tc3dpdGNoLS1jaGVja2VkOm5vdCguY2hlY2tib3gtcmFkaW8tc3dpdGNoLS1idXR0b24tdmFyaWFudCk6bm90KC5jaGVja2JveC1yYWRpby1zd2l0Y2gtLWRpc2FibGVkKSAuY2hlY2tib3gtcmFkaW8tc3dpdGNoX19jb250ZW50W2RhdGEtdi0yNGVkMTJhNV06aG92ZXIge1xuICBiYWNrZ3JvdW5kLWNvbG9yOiB2YXIoLS1jb2xvci1wcmltYXJ5LWVsZW1lbnQtbGlnaHQtaG92ZXIpO1xufVxuLmNoZWNrYm94LXJhZGlvLXN3aXRjaC1zd2l0Y2hbZGF0YS12LTI0ZWQxMmE1XTpub3QoLmNoZWNrYm94LXJhZGlvLXN3aXRjaC0tY2hlY2tlZCkgLmNoZWNrYm94LXJhZGlvLXN3aXRjaF9faWNvbiA+ICoge1xuICBjb2xvcjogdmFyKC0tY29sb3ItdGV4dC1tYXhjb250cmFzdCk7XG59XG4uY2hlY2tib3gtcmFkaW8tc3dpdGNoLXN3aXRjaC5jaGVja2JveC1yYWRpby1zd2l0Y2gtLWRpc2FibGVkLmNoZWNrYm94LXJhZGlvLXN3aXRjaC0tY2hlY2tlZFtkYXRhLXYtMjRlZDEyYTVdIC5jaGVja2JveC1yYWRpby1zd2l0Y2hfX2ljb24gPiAqIHtcbiAgY29sb3I6IHZhcigtLWNvbG9yLXByaW1hcnktZWxlbWVudC1saWdodCk7XG59XG4uY2hlY2tib3gtcmFkaW8tc3dpdGNoW2RhdGEtdi0yNGVkMTJhNV0ge1xuICAtLWNoZWNrYm94LXJhZGlvLXN3aXRjaC0tYm9yZGVyLXJhZGl1czogdmFyKC0tYm9yZGVyLXJhZGl1cy1lbGVtZW50LCBjYWxjKHZhcigtLWRlZmF1bHQtY2xpY2thYmxlLWFyZWEpIC8gMikpO1xuICAtLWNoZWNrYm94LXJhZGlvLXN3aXRjaC0tYm9yZGVyLXJhZGl1cy1vdXRlcjogY2FsYyh2YXIoLS1jaGVja2JveC1yYWRpby1zd2l0Y2gtLWJvcmRlci1yYWRpdXMpICsgMnB4KTtcbn1cbi5jaGVja2JveC1yYWRpby1zd2l0Y2gtLWJ1dHRvbi12YXJpYW50LmNoZWNrYm94LXJhZGlvLXN3aXRjaFtkYXRhLXYtMjRlZDEyYTVdIHtcbiAgYmFja2dyb3VuZC1jb2xvcjogdmFyKC0tY29sb3ItbWFpbi1iYWNrZ3JvdW5kKTtcbiAgYm9yZGVyOiAycHggc29saWQgdmFyKC0tY29sb3ItYm9yZGVyLW1heGNvbnRyYXN0KTtcbiAgb3ZlcmZsb3c6IGhpZGRlbjtcbn1cbi5jaGVja2JveC1yYWRpby1zd2l0Y2gtLWJ1dHRvbi12YXJpYW50LmNoZWNrYm94LXJhZGlvLXN3aXRjaC0tY2hlY2tlZFtkYXRhLXYtMjRlZDEyYTVdIHtcbiAgZm9udC13ZWlnaHQ6IGJvbGQ7XG59XG4uY2hlY2tib3gtcmFkaW8tc3dpdGNoLS1idXR0b24tdmFyaWFudC5jaGVja2JveC1yYWRpby1zd2l0Y2gtLWNoZWNrZWQgLmNoZWNrYm94LXJhZGlvLXN3aXRjaF9fY29udGVudFtkYXRhLXYtMjRlZDEyYTVdIHtcbiAgYmFja2dyb3VuZC1jb2xvcjogdmFyKC0tY29sb3ItcHJpbWFyeS1lbGVtZW50KTtcbiAgY29sb3I6IHZhcigtLWNvbG9yLXByaW1hcnktZWxlbWVudC10ZXh0KTtcbn1cbi5jaGVja2JveC1yYWRpby1zd2l0Y2gtLWJ1dHRvbi12YXJpYW50W2RhdGEtdi0yNGVkMTJhNV0gLmNoZWNrYm94LXJhZGlvLXN3aXRjaF9fdGV4dCB7XG4gIG92ZXJmbG93OiBoaWRkZW47XG4gIHRleHQtb3ZlcmZsb3c6IGVsbGlwc2lzO1xuICB3aGl0ZS1zcGFjZTogbm93cmFwO1xuICB3aWR0aDogMTAwJTtcbn1cbi5jaGVja2JveC1yYWRpby1zd2l0Y2gtLWJ1dHRvbi12YXJpYW50W2RhdGEtdi0yNGVkMTJhNV06bm90KC5jaGVja2JveC1yYWRpby1zd2l0Y2gtLWNoZWNrZWQpIC5jaGVja2JveC1yYWRpby1zd2l0Y2hfX2ljb24gPiAqIHtcbiAgY29sb3I6IHZhcigtLWNvbG9yLW1haW4tdGV4dCk7XG59XG4uY2hlY2tib3gtcmFkaW8tc3dpdGNoLS1idXR0b24tdmFyaWFudFtkYXRhLXYtMjRlZDEyYTVdIC5jaGVja2JveC1yYWRpby1zd2l0Y2hfX2ljb246ZW1wdHkge1xuICBkaXNwbGF5OiBub25lO1xufVxuLmNoZWNrYm94LXJhZGlvLXN3aXRjaC0tYnV0dG9uLXZhcmlhbnRbZGF0YS12LTI0ZWQxMmE1XTpub3QoLmNoZWNrYm94LXJhZGlvLXN3aXRjaC0tYnV0dG9uLXZhcmlhbnQtdi1ncm91cGVkKTpub3QoLmNoZWNrYm94LXJhZGlvLXN3aXRjaC0tYnV0dG9uLXZhcmlhbnQtaC1ncm91cGVkKSwgLmNoZWNrYm94LXJhZGlvLXN3aXRjaC0tYnV0dG9uLXZhcmlhbnQgLmNoZWNrYm94LXJhZGlvLXN3aXRjaF9fY29udGVudFtkYXRhLXYtMjRlZDEyYTVdIHtcbiAgYm9yZGVyLXJhZGl1czogdmFyKC0tY2hlY2tib3gtcmFkaW8tc3dpdGNoLS1ib3JkZXItcmFkaXVzKTtcbn1cbi5jaGVja2JveC1yYWRpby1zd2l0Y2hbZGF0YS12LTI0ZWQxMmE1XSB7XG4gIC8qIFNwZWNpYWwgcnVsZXMgZm9yIHZlcnRpY2FsIGJ1dHRvbiBncm91cHMgKi9cbn1cbi5jaGVja2JveC1yYWRpby1zd2l0Y2gtLWJ1dHRvbi12YXJpYW50LXYtZ3JvdXBlZCAuY2hlY2tib3gtcmFkaW8tc3dpdGNoX19jb250ZW50W2RhdGEtdi0yNGVkMTJhNV0ge1xuICBmbGV4LWJhc2lzOiAxMDAlO1xuICBtYXgtd2lkdGg6IHVuc2V0O1xufVxuLmNoZWNrYm94LXJhZGlvLXN3aXRjaC0tYnV0dG9uLXZhcmlhbnQtdi1ncm91cGVkW2RhdGEtdi0yNGVkMTJhNV06Zmlyc3Qtb2YtdHlwZSB7XG4gIGJvcmRlci1zdGFydC1zdGFydC1yYWRpdXM6IHZhcigtLWNoZWNrYm94LXJhZGlvLXN3aXRjaC0tYm9yZGVyLXJhZGl1cy1vdXRlcik7XG4gIGJvcmRlci1zdGFydC1lbmQtcmFkaXVzOiB2YXIoLS1jaGVja2JveC1yYWRpby1zd2l0Y2gtLWJvcmRlci1yYWRpdXMtb3V0ZXIpO1xufVxuLmNoZWNrYm94LXJhZGlvLXN3aXRjaC0tYnV0dG9uLXZhcmlhbnQtdi1ncm91cGVkW2RhdGEtdi0yNGVkMTJhNV06bGFzdC1vZi10eXBlIHtcbiAgYm9yZGVyLWVuZC1zdGFydC1yYWRpdXM6IHZhcigtLWNoZWNrYm94LXJhZGlvLXN3aXRjaC0tYm9yZGVyLXJhZGl1cy1vdXRlcik7XG4gIGJvcmRlci1lbmQtZW5kLXJhZGl1czogdmFyKC0tY2hlY2tib3gtcmFkaW8tc3dpdGNoLS1ib3JkZXItcmFkaXVzLW91dGVyKTtcbn1cbi5jaGVja2JveC1yYWRpby1zd2l0Y2gtLWJ1dHRvbi12YXJpYW50LXYtZ3JvdXBlZFtkYXRhLXYtMjRlZDEyYTVdOm5vdCg6bGFzdC1vZi10eXBlKSB7XG4gIGJvcmRlci1ib3R0b206IDAgIWltcG9ydGFudDtcbn1cbi5jaGVja2JveC1yYWRpby1zd2l0Y2gtLWJ1dHRvbi12YXJpYW50LXYtZ3JvdXBlZDpub3QoOmxhc3Qtb2YtdHlwZSkgLmNoZWNrYm94LXJhZGlvLXN3aXRjaF9fY29udGVudFtkYXRhLXYtMjRlZDEyYTVdIHtcbiAgbWFyZ2luLWJvdHRvbTogMnB4O1xufVxuLmNoZWNrYm94LXJhZGlvLXN3aXRjaC0tYnV0dG9uLXZhcmlhbnQtdi1ncm91cGVkW2RhdGEtdi0yNGVkMTJhNV06bm90KDpmaXJzdC1vZi10eXBlKSB7XG4gIGJvcmRlci10b3A6IDAgIWltcG9ydGFudDtcbn1cbi5jaGVja2JveC1yYWRpby1zd2l0Y2hbZGF0YS12LTI0ZWQxMmE1XSB7XG4gIC8qIFNwZWNpYWwgcnVsZXMgZm9yIGhvcml6b250YWwgYnV0dG9uIGdyb3VwcyAqL1xufVxuLmNoZWNrYm94LXJhZGlvLXN3aXRjaC0tYnV0dG9uLXZhcmlhbnQtaC1ncm91cGVkW2RhdGEtdi0yNGVkMTJhNV06Zmlyc3Qtb2YtdHlwZSB7XG4gIGJvcmRlci1zdGFydC1zdGFydC1yYWRpdXM6IHZhcigtLWNoZWNrYm94LXJhZGlvLXN3aXRjaC0tYm9yZGVyLXJhZGl1cy1vdXRlcik7XG4gIGJvcmRlci1lbmQtc3RhcnQtcmFkaXVzOiB2YXIoLS1jaGVja2JveC1yYWRpby1zd2l0Y2gtLWJvcmRlci1yYWRpdXMtb3V0ZXIpO1xufVxuLmNoZWNrYm94LXJhZGlvLXN3aXRjaC0tYnV0dG9uLXZhcmlhbnQtaC1ncm91cGVkW2RhdGEtdi0yNGVkMTJhNV06bGFzdC1vZi10eXBlIHtcbiAgYm9yZGVyLXN0YXJ0LWVuZC1yYWRpdXM6IHZhcigtLWNoZWNrYm94LXJhZGlvLXN3aXRjaC0tYm9yZGVyLXJhZGl1cy1vdXRlcik7XG4gIGJvcmRlci1lbmQtZW5kLXJhZGl1czogdmFyKC0tY2hlY2tib3gtcmFkaW8tc3dpdGNoLS1ib3JkZXItcmFkaXVzLW91dGVyKTtcbn1cbi5jaGVja2JveC1yYWRpby1zd2l0Y2gtLWJ1dHRvbi12YXJpYW50LWgtZ3JvdXBlZFtkYXRhLXYtMjRlZDEyYTVdOm5vdCg6bGFzdC1vZi10eXBlKSB7XG4gIGJvcmRlci1pbmxpbmUtZW5kOiAwICFpbXBvcnRhbnQ7XG59XG4uY2hlY2tib3gtcmFkaW8tc3dpdGNoLS1idXR0b24tdmFyaWFudC1oLWdyb3VwZWQ6bm90KDpsYXN0LW9mLXR5cGUpIC5jaGVja2JveC1yYWRpby1zd2l0Y2hfX2NvbnRlbnRbZGF0YS12LTI0ZWQxMmE1XSB7XG4gIG1hcmdpbi1pbmxpbmUtZW5kOiAycHg7XG59XG4uY2hlY2tib3gtcmFkaW8tc3dpdGNoLS1idXR0b24tdmFyaWFudC1oLWdyb3VwZWRbZGF0YS12LTI0ZWQxMmE1XTpub3QoOmZpcnN0LW9mLXR5cGUpIHtcbiAgYm9yZGVyLWlubGluZS1zdGFydDogMCAhaW1wb3J0YW50O1xufVxuLmNoZWNrYm94LXJhZGlvLXN3aXRjaC0tYnV0dG9uLXZhcmlhbnQtaC1ncm91cGVkW2RhdGEtdi0yNGVkMTJhNV0gLmNoZWNrYm94LXJhZGlvLXN3aXRjaF9fdGV4dCB7XG4gIHRleHQtYWxpZ246IGNlbnRlcjtcbiAgZGlzcGxheTogZmxleDtcbiAgYWxpZ24taXRlbXM6IGNlbnRlcjtcbn1cbi5jaGVja2JveC1yYWRpby1zd2l0Y2gtLWJ1dHRvbi12YXJpYW50LWgtZ3JvdXBlZCAuY2hlY2tib3gtcmFkaW8tc3dpdGNoX19jb250ZW50W2RhdGEtdi0yNGVkMTJhNV0ge1xuICBmbGV4LWRpcmVjdGlvbjogY29sdW1uO1xuICBqdXN0aWZ5LWNvbnRlbnQ6IGNlbnRlcjtcbiAgd2lkdGg6IDEwMCU7XG4gIG1hcmdpbjogMDtcbiAgZ2FwOiAwO1xufSJdLCJzb3VyY2VSb290IjoiIn0= */</style><style>.button-vue[data-v-79b727b6]{margin-top:.5rem}
/*# sourceMappingURL=data:application/json;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIndlYnBhY2s6Ly8uL2NvcmUvc3JjL2NvbXBvbmVudHMvbG9naW4vTG9naW5CdXR0b24udnVlIl0sIm5hbWVzIjpbXSwibWFwcGluZ3MiOiJBQUNBLDZCQUNDLGdCQUFBIiwic291cmNlc0NvbnRlbnQiOlsiXG4uYnV0dG9uLXZ1ZSB7XG5cdG1hcmdpbi10b3A6IC41cmVtO1xufVxuIl0sInNvdXJjZVJvb3QiOiIifQ== */</style><style>.login-form[data-v-e064114c]{text-align:start;font-size:1rem;margin:0}.login-form__fieldset[data-v-e064114c]{width:100%;display:flex;flex-direction:column;gap:.5rem}.login-form__headline[data-v-e064114c]{text-align:center;overflow-wrap:anywhere}.login-form[data-v-e064114c] input:invalid:not(:user-invalid){border-color:var(--color-border-maxcontrast) !important}
/*# sourceMappingURL=data:application/json;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIndlYnBhY2s6Ly8uL2NvcmUvc3JjL2NvbXBvbmVudHMvbG9naW4vTG9naW5Gb3JtLnZ1ZSJdLCJuYW1lcyI6W10sIm1hcHBpbmdzIjoiQUFDQSw2QkFDQyxnQkFBQSxDQUNBLGNBQUEsQ0FDQSxRQUFBLENBRUEsdUNBQ0MsVUFBQSxDQUNBLFlBQUEsQ0FDQSxxQkFBQSxDQUNBLFNBQUEsQ0FHRCx1Q0FDQyxpQkFBQSxDQUNBLHNCQUFBLENBSUQsOERBQ0MsdURBQUEiLCJzb3VyY2VzQ29udGVudCI6WyJcbi5sb2dpbi1mb3JtIHtcblx0dGV4dC1hbGlnbjogc3RhcnQ7XG5cdGZvbnQtc2l6ZTogMXJlbTtcblx0bWFyZ2luOiAwO1xuXG5cdCZfX2ZpZWxkc2V0IHtcblx0XHR3aWR0aDogMTAwJTtcblx0XHRkaXNwbGF5OiBmbGV4O1xuXHRcdGZsZXgtZGlyZWN0aW9uOiBjb2x1bW47XG5cdFx0Z2FwOiAuNXJlbTtcblx0fVxuXG5cdCZfX2hlYWRsaW5lIHtcblx0XHR0ZXh0LWFsaWduOiBjZW50ZXI7XG5cdFx0b3ZlcmZsb3ctd3JhcDogYW55d2hlcmU7XG5cdH1cblxuXHQvLyBPbmx5IHNob3cgdGhlIGVycm9yIHN0YXRlIGlmIHRoZSB1c2VyIGludGVyYWN0ZWQgd2l0aCB0aGUgbG9naW4gYm94XG5cdDpkZWVwKGlucHV0OmludmFsaWQ6bm90KDp1c2VyLWludmFsaWQpKSB7XG5cdFx0Ym9yZGVyLWNvbG9yOiB2YXIoLS1jb2xvci1ib3JkZXItbWF4Y29udHJhc3QpICFpbXBvcnRhbnQ7XG5cdH1cbn1cbiJdLCJzb3VyY2VSb290IjoiIn0= */</style><style>/**
* SPDX-FileCopyrightText: 2019 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/**
* SPDX-FileCopyrightText: 2021 Nextcloud GmbH and Nextcloud contributors
* SPDX-License-Identifier: AGPL-3.0-or-later
*/
/*
* Ensure proper alignment of the vue material icons
*/
.material-design-icon[data-v-c3123941] {
display: flex;
align-self: center;
justify-self: center;
align-items: center;
justify-content: center;
}
.empty-content[data-v-c3123941] {
display: flex;
align-items: center;
flex-direction: column;
justify-content: center;
/* In case of using in a flex container - flex in advance */
flex-grow: 1;
padding: var(--default-grid-baseline);
}
.modal-wrapper .empty-content[data-v-c3123941] {
margin-top: 5vh;
margin-bottom: 5vh;
}
.empty-content__icon[data-v-c3123941] {
display: flex;
align-items: center;
justify-content: center;
width: 64px;
height: 64px;
margin: 0 auto 15px;
opacity: 0.4;
background-repeat: no-repeat;
background-position: center;
background-size: 64px;
}
.empty-content__icon[data-v-c3123941] svg {
width: 64px !important;
height: 64px !important;
max-width: 64px !important;
max-height: 64px !important;
}
.empty-content__name[data-v-c3123941] {
margin-bottom: 10px;
text-align: center;
font-weight: bold;
font-size: 20px;
line-height: 30px;
}
.empty-content__description[data-v-c3123941] {
color: var(--color-text-maxcontrast);
text-align: center;
text-wrap-style: balance;
}
.empty-content__action[data-v-c3123941] {
margin-top: 8px;
}
.modal-wrapper .empty-content__action[data-v-c3123941] {
margin-top: 20px;
display: flex;
}
/*# sourceMappingURL=data:application/json;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIndlYnBhY2s6Ly8uL25vZGVfbW9kdWxlcy9AbmV4dGNsb3VkL3Z1ZS9kaXN0L2Fzc2V0cy9OY0VtcHR5Q29udGVudC1DVUZjX0Rkcy5jc3MiXSwibmFtZXMiOltdLCJtYXBwaW5ncyI6IkFBQUE7OztFQUdFO0FBQ0Y7OztFQUdFO0FBQ0Y7O0NBRUM7QUFDRDtFQUNFLGFBQWE7RUFDYixrQkFBa0I7RUFDbEIsb0JBQW9CO0VBQ3BCLG1CQUFtQjtFQUNuQix1QkFBdUI7QUFDekI7QUFDQTtFQUNFLGFBQWE7RUFDYixtQkFBbUI7RUFDbkIsc0JBQXNCO0VBQ3RCLHVCQUF1QjtFQUN2QiwyREFBMkQ7RUFDM0QsWUFBWTtFQUNaLHFDQUFxQztBQUN2QztBQUNBO0VBQ0UsZUFBZTtFQUNmLGtCQUFrQjtBQUNwQjtBQUNBO0VBQ0UsYUFBYTtFQUNiLG1CQUFtQjtFQUNuQix1QkFBdUI7RUFDdkIsV0FBVztFQUNYLFlBQVk7RUFDWixtQkFBbUI7RUFDbkIsWUFBWTtFQUNaLDRCQUE0QjtFQUM1QiwyQkFBMkI7RUFDM0IscUJBQXFCO0FBQ3ZCO0FBQ0E7RUFDRSxzQkFBc0I7RUFDdEIsdUJBQXVCO0VBQ3ZCLDBCQUEwQjtFQUMxQiwyQkFBMkI7QUFDN0I7QUFDQTtFQUNFLG1CQUFtQjtFQUNuQixrQkFBa0I7RUFDbEIsaUJBQWlCO0VBQ2pCLGVBQWU7RUFDZixpQkFBaUI7QUFDbkI7QUFDQTtFQUNFLG9DQUFvQztFQUNwQyxrQkFBa0I7RUFDbEIsd0JBQXdCO0FBQzFCO0FBQ0E7RUFDRSxlQUFlO0FBQ2pCO0FBQ0E7RUFDRSxnQkFBZ0I7RUFDaEIsYUFBYTtBQUNmIiwic291cmNlc0NvbnRlbnQiOlsiLyoqXG4gKiBTUERYLUZpbGVDb3B5cmlnaHRUZXh0OiAyMDE5IE5leHRjbG91ZCBHbWJIIGFuZCBOZXh0Y2xvdWQgY29udHJpYnV0b3JzXG4gKiBTUERYLUxpY2Vuc2UtSWRlbnRpZmllcjogQUdQTC0zLjAtb3ItbGF0ZXJcbiAqL1xuLyoqXG4gKiBTUERYLUZpbGVDb3B5cmlnaHRUZXh0OiAyMDIxIE5leHRjbG91ZCBHbWJIIGFuZCBOZXh0Y2xvdWQgY29udHJpYnV0b3JzXG4gKiBTUERYLUxpY2Vuc2UtSWRlbnRpZmllcjogQUdQTC0zLjAtb3ItbGF0ZXJcbiAqL1xuLypcbiogRW5zdXJlIHByb3BlciBhbGlnbm1lbnQgb2YgdGhlIHZ1ZSBtYXRlcmlhbCBpY29uc1xuKi9cbi5tYXRlcmlhbC1kZXNpZ24taWNvbltkYXRhLXYtYzMxMjM5NDFdIHtcbiAgZGlzcGxheTogZmxleDtcbiAgYWxpZ24tc2VsZjogY2VudGVyO1xuICBqdXN0aWZ5LXNlbGY6IGNlbnRlcjtcbiAgYWxpZ24taXRlbXM6IGNlbnRlcjtcbiAganVzdGlmeS1jb250ZW50OiBjZW50ZXI7XG59XG4uZW1wdHktY29udGVudFtkYXRhLXYtYzMxMjM5NDFdIHtcbiAgZGlzcGxheTogZmxleDtcbiAgYWxpZ24taXRlbXM6IGNlbnRlcjtcbiAgZmxleC1kaXJlY3Rpb246IGNvbHVtbjtcbiAganVzdGlmeS1jb250ZW50OiBjZW50ZXI7XG4gIC8qIEluIGNhc2Ugb2YgdXNpbmcgaW4gYSBmbGV4IGNvbnRhaW5lciAtIGZsZXggaW4gYWR2YW5jZSAqL1xuICBmbGV4LWdyb3c6IDE7XG4gIHBhZGRpbmc6IHZhcigtLWRlZmF1bHQtZ3JpZC1iYXNlbGluZSk7XG59XG4ubW9kYWwtd3JhcHBlciAuZW1wdHktY29udGVudFtkYXRhLXYtYzMxMjM5NDFdIHtcbiAgbWFyZ2luLXRvcDogNXZoO1xuICBtYXJnaW4tYm90dG9tOiA1dmg7XG59XG4uZW1wdHktY29udGVudF9faWNvbltkYXRhLXYtYzMxMjM5NDFdIHtcbiAgZGlzcGxheTogZmxleDtcbiAgYWxpZ24taXRlbXM6IGNlbnRlcjtcbiAganVzdGlmeS1jb250ZW50OiBjZW50ZXI7XG4gIHdpZHRoOiA2NHB4O1xuICBoZWlnaHQ6IDY0cHg7XG4gIG1hcmdpbjogMCBhdXRvIDE1cHg7XG4gIG9wYWNpdHk6IDAuNDtcbiAgYmFja2dyb3VuZC1yZXBlYXQ6IG5vLXJlcGVhdDtcbiAgYmFja2dyb3VuZC1wb3NpdGlvbjogY2VudGVyO1xuICBiYWNrZ3JvdW5kLXNpemU6IDY0cHg7XG59XG4uZW1wdHktY29udGVudF9faWNvbltkYXRhLXYtYzMxMjM5NDFdIHN2ZyB7XG4gIHdpZHRoOiA2NHB4ICFpbXBvcnRhbnQ7XG4gIGhlaWdodDogNjRweCAhaW1wb3J0YW50O1xuICBtYXgtd2lkdGg6IDY0cHggIWltcG9ydGFudDtcbiAgbWF4LWhlaWdodDogNjRweCAhaW1wb3J0YW50O1xufVxuLmVtcHR5LWNvbnRlbnRfX25hbWVbZGF0YS12LWMzMTIzOTQxXSB7XG4gIG1hcmdpbi1ib3R0b206IDEwcHg7XG4gIHRleHQtYWxpZ246IGNlbnRlcjtcbiAgZm9udC13ZWlnaHQ6IGJvbGQ7XG4gIGZvbnQtc2l6ZTogMjBweDtcbiAgbGluZS1oZWlnaHQ6IDMwcHg7XG59XG4uZW1wdHktY29udGVudF9fZGVzY3JpcHRpb25bZGF0YS12LWMzMTIzOTQxXSB7XG4gIGNvbG9yOiB2YXIoLS1jb2xvci10ZXh0LW1heGNvbnRyYXN0KTtcbiAgdGV4dC1hbGlnbjogY2VudGVyO1xuICB0ZXh0LXdyYXAtc3R5bGU6IGJhbGFuY2U7XG59XG4uZW1wdHktY29udGVudF9fYWN0aW9uW2RhdGEtdi1jMzEyMzk0MV0ge1xuICBtYXJnaW4tdG9wOiA4cHg7XG59XG4ubW9kYWwtd3JhcHBlciAuZW1wdHktY29udGVudF9fYWN0aW9uW2RhdGEtdi1jMzEyMzk0MV0ge1xuICBtYXJnaW4tdG9wOiAyMHB4O1xuICBkaXNwbGF5OiBmbGV4O1xufSJdLCJzb3VyY2VSb290IjoiIn0= */</style><style>.password-less-login-form[data-v-441975ae]{display:flex;flex-direction:column;gap:.5rem;margin:0}
/*# sourceMappingURL=data:application/json;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIndlYnBhY2s6Ly8uL2NvcmUvc3JjL2NvbXBvbmVudHMvbG9naW4vUGFzc3dvcmRMZXNzTG9naW5Gb3JtLnZ1ZSJdLCJuYW1lcyI6W10sIm1hcHBpbmdzIjoiQUFDQSwyQ0FDQyxZQUFBLENBQ0EscUJBQUEsQ0FDQSxTQUFBLENBQ0EsUUFBQSIsInNvdXJjZXNDb250ZW50IjpbIlxuLnBhc3N3b3JkLWxlc3MtbG9naW4tZm9ybSB7XG5cdGRpc3BsYXk6IGZsZXg7XG5cdGZsZXgtZGlyZWN0aW9uOiBjb2x1bW47XG5cdGdhcDogMC41cmVtO1xuXHRtYXJnaW46IDA7XG59XG4iXSwic291cmNlUm9vdCI6IiJ9 */</style><style>.reset-password-form[data-v-210649a2]{display:flex;flex-direction:column;gap:.5rem;width:100%}
/*# sourceMappingURL=data:application/json;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIndlYnBhY2s6Ly8uL2NvcmUvc3JjL2NvbXBvbmVudHMvbG9naW4vUmVzZXRQYXNzd29yZC52dWUiXSwibmFtZXMiOltdLCJtYXBwaW5ncyI6IkFBQ0Esc0NBQ0MsWUFBQSxDQUNBLHFCQUFBLENBQ0EsU0FBQSxDQUNBLFVBQUEiLCJzb3VyY2VzQ29udGVudCI6WyJcbi5yZXNldC1wYXNzd29yZC1mb3JtIHtcblx0ZGlzcGxheTogZmxleDtcblx0ZmxleC1kaXJlY3Rpb246IGNvbHVtbjtcblx0Z2FwOiAuNXJlbTtcblx0d2lkdGg6IDEwMCU7XG59XG4iXSwic291cmNlUm9vdCI6IiJ9 */</style><style>
fieldset[data-v-6bdd5975] {
text-align: center;
}
input[type=submit][data-v-6bdd5975] {
margin-top: 20px;
}

/*# sourceMappingURL=data:application/json;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIndlYnBhY2s6Ly8uL2NvcmUvc3JjL2NvbXBvbmVudHMvbG9naW4vVXBkYXRlUGFzc3dvcmQudnVlIl0sIm5hbWVzIjpbXSwibWFwcGluZ3MiOiI7QUEySEE7Q0FDQSxrQkFBQTtBQUNBO0FBRUE7Q0FDQSxnQkFBQTtBQUNBIiwic291cmNlc0NvbnRlbnQiOlsiPCEtLVxuICAtIFNQRFgtRmlsZUNvcHlyaWdodFRleHQ6IDIwMTkgTmV4dGNsb3VkIEdtYkggYW5kIE5leHRjbG91ZCBjb250cmlidXRvcnNcbiAgLSBTUERYLUxpY2Vuc2UtSWRlbnRpZmllcjogQUdQTC0zLjAtb3ItbGF0ZXJcbi0tPlxuXG48dGVtcGxhdGU+XG5cdDxmb3JtIEBzdWJtaXQucHJldmVudD1cInN1Ym1pdFwiPlxuXHRcdDxmaWVsZHNldD5cblx0XHRcdDxwPlxuXHRcdFx0XHQ8bGFiZWwgZm9yPVwicGFzc3dvcmRcIiBjbGFzcz1cImluZmllbGRcIj57eyB0KCdjb3JlJywgJ05ldyBwYXNzd29yZCcpIH19PC9sYWJlbD5cblx0XHRcdFx0PGlucHV0IGlkPVwicGFzc3dvcmRcIlxuXHRcdFx0XHRcdHYtbW9kZWw9XCJwYXNzd29yZFwiXG5cdFx0XHRcdFx0dHlwZT1cInBhc3N3b3JkXCJcblx0XHRcdFx0XHRuYW1lPVwicGFzc3dvcmRcIlxuXHRcdFx0XHRcdGF1dG9jb21wbGV0ZT1cIm5ldy1wYXNzd29yZFwiXG5cdFx0XHRcdFx0YXV0b2NhcGl0YWxpemU9XCJub25lXCJcblx0XHRcdFx0XHRzcGVsbGNoZWNrPVwiZmFsc2VcIlxuXHRcdFx0XHRcdHJlcXVpcmVkXG5cdFx0XHRcdFx0OnBsYWNlaG9sZGVyPVwidCgnY29yZScsICdOZXcgcGFzc3dvcmQnKVwiPlxuXHRcdFx0PC9wPlxuXG5cdFx0XHQ8ZGl2IHYtaWY9XCJlbmNyeXB0ZWRcIiBjbGFzcz1cInVwZGF0ZVwiPlxuXHRcdFx0XHQ8cD5cblx0XHRcdFx0XHR7eyB0KCdjb3JlJywgJ1lvdXIgZmlsZXMgYXJlIGVuY3J5cHRlZC4gVGhlcmUgd2lsbCBiZSBubyB3YXkgdG8gZ2V0IHlvdXIgZGF0YSBiYWNrIGFmdGVyIHlvdXIgcGFzc3dvcmQgaXMgcmVzZXQuIElmIHlvdSBhcmUgbm90IHN1cmUgd2hhdCB0byBkbywgcGxlYXNlIGNvbnRhY3QgeW91ciBhZG1pbmlzdHJhdG9yIGJlZm9yZSB5b3UgY29udGludWUuIERvIHlvdSByZWFsbHkgd2FudCB0byBjb250aW51ZT8nKSB9fVxuXHRcdFx0XHQ8L3A+XG5cdFx0XHRcdDxpbnB1dCBpZD1cImVuY3J5cHRlZC1jb250aW51ZVwiXG5cdFx0XHRcdFx0di1tb2RlbD1cInByb2NlZWRcIlxuXHRcdFx0XHRcdHR5cGU9XCJjaGVja2JveFwiXG5cdFx0XHRcdFx0Y2xhc3M9XCJjaGVja2JveFwiPlxuXHRcdFx0XHQ8bGFiZWwgZm9yPVwiZW5jcnlwdGVkLWNvbnRpbnVlXCI+XG5cdFx0XHRcdFx0e3sgdCgnY29yZScsICdJIGtub3cgd2hhdCBJXFwnbSBkb2luZycpIH19XG5cdFx0XHRcdDwvbGFiZWw+XG5cdFx0XHQ8L2Rpdj5cblxuXHRcdFx0PExvZ2luQnV0dG9uIDpsb2FkaW5nPVwibG9hZGluZ1wiXG5cdFx0XHRcdDp2YWx1ZT1cInQoJ2NvcmUnLCAnUmVzZXQgcGFzc3dvcmQnKVwiXG5cdFx0XHRcdDp2YWx1ZS1sb2FkaW5nPVwidCgnY29yZScsICdSZXNldHRpbmcgcGFzc3dvcmQnKVwiIC8+XG5cblx0XHRcdDxwIHYtaWY9XCJlcnJvciAmJiBtZXNzYWdlXCIgOmNsYXNzPVwie3dhcm5pbmc6IGVycm9yfVwiPlxuXHRcdFx0XHR7eyBtZXNzYWdlIH19XG5cdFx0XHQ8L3A+XG5cdFx0PC9maWVsZHNldD5cblx0PC9mb3JtPlxuPC90ZW1wbGF0ZT5cblxuPHNjcmlwdD5cbmltcG9ydCBBeGlvcyBmcm9tICdAbmV4dGNsb3VkL2F4aW9zJ1xuaW1wb3J0IExvZ2luQnV0dG9uIGZyb20gJy4vTG9naW5CdXR0b24udnVlJ1xuXG5leHBvcnQgZGVmYXVsdCB7XG5cdG5hbWU6ICdVcGRhdGVQYXNzd29yZCcsXG5cdGNvbXBvbmVudHM6IHtcblx0XHRMb2dpbkJ1dHRvbixcblx0fSxcblx0cHJvcHM6IHtcblx0XHR1c2VybmFtZToge1xuXHRcdFx0dHlwZTogU3RyaW5nLFxuXHRcdFx0cmVxdWlyZWQ6IHRydWUsXG5cdFx0fSxcblx0XHRyZXNldFBhc3N3b3JkVGFyZ2V0OiB7XG5cdFx0XHR0eXBlOiBTdHJpbmcsXG5cdFx0XHRyZXF1aXJlZDogdHJ1ZSxcblx0XHR9LFxuXHR9LFxuXHRkYXRhKCkge1xuXHRcdHJldHVybiB7XG5cdFx0XHRlcnJvcjogZmFsc2UsXG5cdFx0XHRsb2FkaW5nOiBmYWxzZSxcblx0XHRcdG1lc3NhZ2U6IHVuZGVmaW5lZCxcblx0XHRcdHVzZXI6IHRoaXMudXNlcm5hbWUsXG5cdFx0XHRwYXNzd29yZDogJycsXG5cdFx0XHRlbmNyeXB0ZWQ6IGZhbHNlLFxuXHRcdFx0cHJvY2VlZDogZmFsc2UsXG5cdFx0fVxuXHR9LFxuXHR3YXRjaDoge1xuXHRcdHVzZXJuYW1lKHZhbHVlKSB7XG5cdFx0XHR0aGlzLnVzZXIgPSB2YWx1ZVxuXHRcdH0sXG5cdH0sXG5cdG1ldGhvZHM6IHtcblx0XHRhc3luYyBzdWJtaXQoKSB7XG5cdFx0XHR0aGlzLmxvYWRpbmcgPSB0cnVlXG5cdFx0XHR0aGlzLmVycm9yID0gZmFsc2Vcblx0XHRcdHRoaXMubWVzc2FnZSA9ICcnXG5cblx0XHRcdHRyeSB7XG5cdFx0XHRcdGNvbnN0IHsgZGF0YSB9ID0gYXdhaXQgQXhpb3MucG9zdCh0aGlzLnJlc2V0UGFzc3dvcmRUYXJnZXQsIHtcblx0XHRcdFx0XHRwYXNzd29yZDogdGhpcy5wYXNzd29yZCxcblx0XHRcdFx0XHRwcm9jZWVkOiB0aGlzLnByb2NlZWQsXG5cdFx0XHRcdH0pXG5cdFx0XHRcdGlmIChkYXRhICYmIGRhdGEuc3RhdHVzID09PSAnc3VjY2VzcycpIHtcblx0XHRcdFx0XHR0aGlzLm1lc3NhZ2UgPSAnc2VuZC1zdWNjZXNzJ1xuXHRcdFx0XHRcdHRoaXMuJGVtaXQoJ3VwZGF0ZTp1c2VybmFtZScsIHRoaXMudXNlcilcblx0XHRcdFx0XHR0aGlzLiRlbWl0KCdkb25lJylcblx0XHRcdFx0fSBlbHNlIGlmIChkYXRhICYmIGRhdGEuZW5jcnlwdGlvbikge1xuXHRcdFx0XHRcdHRoaXMuZW5jcnlwdGVkID0gdHJ1ZVxuXHRcdFx0XHR9IGVsc2UgaWYgKGRhdGEgJiYgZGF0YS5tc2cpIHtcblx0XHRcdFx0XHR0aHJvdyBuZXcgRXJyb3IoZGF0YS5tc2cpXG5cdFx0XHRcdH0gZWxzZSB7XG5cdFx0XHRcdFx0dGhyb3cgbmV3IEVycm9yKClcblx0XHRcdFx0fVxuXHRcdFx0fSBjYXRjaCAoZSkge1xuXHRcdFx0XHR0aGlzLmVycm9yID0gdHJ1ZVxuXHRcdFx0XHR0aGlzLm1lc3NhZ2UgPSBlLm1lc3NhZ2UgPyBlLm1lc3NhZ2UgOiB0KCdjb3JlJywgJ1Bhc3N3b3JkIGNhbm5vdCBiZSBjaGFuZ2VkLiBQbGVhc2UgY29udGFjdCB5b3VyIGFkbWluaXN0cmF0b3IuJylcblx0XHRcdH0gZmluYWxseSB7XG5cdFx0XHRcdHRoaXMubG9hZGluZyA9IGZhbHNlXG5cdFx0XHR9XG5cdFx0fSxcblx0fSxcbn1cbjwvc2NyaXB0PlxuXG48c3R5bGUgc2NvcGVkPlxuXHRmaWVsZHNldCB7XG5cdFx0dGV4dC1hbGlnbjogY2VudGVyO1xuXHR9XG5cblx0aW5wdXRbdHlwZT1zdWJtaXRdIHtcblx0XHRtYXJnaW4tdG9wOiAyMHB4O1xuXHR9XG48L3N0eWxlPlxuIl0sInNvdXJjZVJvb3QiOiIifQ== */</style><style>.login-box[data-v-48234338]{width:320px;box-sizing:border-box}.login-box__wrapper[data-v-48234338]{display:flex;flex-direction:column;gap:calc(2*var(--default-grid-baseline))}.login-box__alternative-logins[data-v-48234338]{display:flex;flex-direction:column;gap:.75rem}.fade-enter-active[data-v-48234338],.fade-leave-active[data-v-48234338]{transition:opacity .3s}.fade-enter[data-v-48234338],.fade-leave-to[data-v-48234338]{opacity:0}
/*# sourceMappingURL=data:application/json;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIndlYnBhY2s6Ly8uL2NvcmUvc3JjL3ZpZXdzL0xvZ2luLnZ1ZSJdLCJuYW1lcyI6W10sIm1hcHBpbmdzIjoiQUFDQSw0QkFFQyxXQUFBLENBQ0EscUJBQUEsQ0FFQSxxQ0FDQyxZQUFBLENBQ0EscUJBQUEsQ0FDQSx3Q0FBQSxDQUdELGdEQUNDLFlBQUEsQ0FDQSxxQkFBQSxDQUNBLFVBQUEsQ0FJRix3RUFDQyxzQkFBQSxDQUdELDZEQUNDLFNBQUEiLCJzb3VyY2VzQ29udGVudCI6WyJcbi5sb2dpbi1ib3gge1xuXHQvLyBTYW1lIHNpemUgYXMgZGFzaGJvYXJkIHBhbmVsc1xuXHR3aWR0aDogMzIwcHg7XG5cdGJveC1zaXppbmc6IGJvcmRlci1ib3g7XG5cblx0Jl9fd3JhcHBlciB7XG5cdFx0ZGlzcGxheTogZmxleDtcblx0XHRmbGV4LWRpcmVjdGlvbjogY29sdW1uO1xuXHRcdGdhcDogY2FsYygyICogdmFyKC0tZGVmYXVsdC1ncmlkLWJhc2VsaW5lKSk7XG5cdH1cblxuXHQmX19hbHRlcm5hdGl2ZS1sb2dpbnMge1xuXHRcdGRpc3BsYXk6IGZsZXg7XG5cdFx0ZmxleC1kaXJlY3Rpb246IGNvbHVtbjtcblx0XHRnYXA6IDAuNzVyZW07XG5cdH1cbn1cblxuLmZhZGUtZW50ZXItYWN0aXZlLCAuZmFkZS1sZWF2ZS1hY3RpdmUge1xuXHR0cmFuc2l0aW9uOiBvcGFjaXR5IC4zcztcbn1cblxuLmZhZGUtZW50ZXIsIC5mYWRlLWxlYXZlLXRvIC8qIC5mYWRlLWxlYXZlLWFjdGl2ZSBiZWxvdyB2ZXJzaW9uIDIuMS44ICovIHtcblx0b3BhY2l0eTogMDtcbn1cbiJdLCJzb3VyY2VSb290IjoiIn0= */</style></head>
<body id="body-login" data-themes="">
    <noscript>
<div id="nojavascript">
    <div>
        Для корректной работы приложения требуется JavaScript.  <a href="https://www.enable-javascript.com/" target="_blank" rel="noreferrer noopener">Включите JavaScript</a> и обновите страницу.		</div>
</div>
</noscript>
    <div id="initial-state-container" style="display: none;">
        <input type="hidden" id="initial-state-core-loginUsername" value="IiI=">
        <input type="hidden" id="initial-state-core-loginAutocomplete" value="dHJ1ZQ==">
        <input type="hidden" id="initial-state-core-loginCanRememberme" value="dHJ1ZQ==">
        <input type="hidden" id="initial-state-core-loginThrottleDelay" value="MA==">
        <input type="hidden" id="initial-state-core-loginResetPasswordLink" value="IiI=">
        <input type="hidden" id="initial-state-core-loginCanResetPassword" value="dHJ1ZQ==">
        <input type="hidden" id="initial-state-core-emailStates" value="W10=">
        <input type="hidden" id="initial-state-core-webauthn-available" value="dHJ1ZQ==">
        <input type="hidden" id="initial-state-core-hideLoginForm" value="ZmFsc2U=">
        <input type="hidden" id="initial-state-core-countAlternativeLogins" value="MA==">
        <input type="hidden" id="initial-state-core-alternativeLogins" value="W10=">
        <input type="hidden" id="initial-state-core-loginTimeout" value="MzAw">
        <input type="hidden" id="initial-state-core-projects_enabled" value="ZmFsc2U=">
        <input type="hidden" id="initial-state-core-config" value="eyJibGFja2xpc3RfZmlsZXNfcmVnZXgiOiJcXC4ocGFydHxmaWxlcGFydCkkIiwiZm9yYmlkZGVuX2ZpbGVuYW1lX2NoYXJhY3RlcnMiOlsiXFwiLCJcLyJdLCJhdXRvX2xvZ291dCI6ZmFsc2UsImxvZ2xldmVsIjoyLCJsb3N0X3Bhc3N3b3JkX2xpbmsiOm51bGwsIm1vZFJld3JpdGVXb3JraW5nIjp0cnVlLCJub191bnN1cHBvcnRlZF9icm93c2VyX3dhcm5pbmciOmZhbHNlLCJzZXNzaW9uX2tlZXBhbGl2ZSI6dHJ1ZSwic2Vzc2lvbl9saWZldGltZSI6MTQ0MCwic2hhcmluZy5tYXhBdXRvY29tcGxldGVSZXN1bHRzIjoyNSwic2hhcmluZy5taW5TZWFyY2hTdHJpbmdMZW5ndGgiOjAsInZlcnNpb24iOiIzMi4wLjUuMCIsInZlcnNpb25zdHJpbmciOiIzMi4wLjUiLCJlbmFibGVfbm9uLWFjY2Vzc2libGVfZmVhdHVyZXMiOnRydWV9">
        <input type="hidden" id="initial-state-core-capabilities" value="eyJjb3JlIjp7InBvbGxpbnRlcnZhbCI6NjAsIndlYmRhdi1yb290IjoicmVtb3RlLnBocFwvd2ViZGF2IiwicmVmZXJlbmNlLWFwaSI6dHJ1ZSwicmVmZXJlbmNlLXJlZ2V4IjoiKFxcc3xcXG58XikoaHR0cHM/OlxcXC9cXFwvKShbLUEtWjAtOStfLl0rKD86OlswLTldKyk/KD86XFxcL1stQS1aMC05KyZAIyU/PX5ffCE6LC47KCldKikqKShcXHN8XFxufCQpIiwibW9kLXJld3JpdGUtd29ya2luZyI6dHJ1ZX0sImZpbGVzIjp7IiRjb21tZW50IjoiXCJibGFja2xpc3RlZF9maWxlc1wiIGlzIGRlcHJlY2F0ZWQgYXMgb2YgTmV4dGNsb3VkIDMwLCB1c2UgXCJmb3JiaWRkZW5fZmlsZW5hbWVzXCIgaW5zdGVhZCIsImJsYWNrbGlzdGVkX2ZpbGVzIjpbIi5odGFjY2VzcyJdLCJmb3JiaWRkZW5fZmlsZW5hbWVzIjpbIi5odGFjY2VzcyJdLCJmb3JiaWRkZW5fZmlsZW5hbWVfYmFzZW5hbWVzIjpbXSwiZm9yYmlkZGVuX2ZpbGVuYW1lX2NoYXJhY3RlcnMiOlsiXFwiLCJcLyJdLCJmb3JiaWRkZW5fZmlsZW5hbWVfZXh0ZW5zaW9ucyI6WyIuZmlsZXBhcnQiLCIucGFydCJdLCJiaWdmaWxlY2h1bmtpbmciOnRydWUsImNodW5rZWRfdXBsb2FkIjp7Im1heF9zaXplIjoxMDQ4NTc2MDAsIm1heF9wYXJhbGxlbF9jb3VudCI6NX0sImZpbGVfY29udmVyc2lvbnMiOltdLCJjb21tZW50cyI6dHJ1ZSwidW5kZWxldGUiOnRydWUsImRlbGV0ZV9mcm9tX3RyYXNoIjp0cnVlLCJ2ZXJzaW9uaW5nIjp0cnVlLCJ2ZXJzaW9uX2xhYmVsaW5nIjp0cnVlLCJ2ZXJzaW9uX2RlbGV0aW9uIjp0cnVlfSwiYWN0aXZpdHkiOnsiYXBpdjIiOlsiZmlsdGVycyIsImZpbHRlcnMtYXBpIiwicHJldmlld3MiLCJyaWNoLXN0cmluZ3MiXX0sImFwcF9hcGkiOnsibG9nbGV2ZWwiOjIsInZlcnNpb24iOiIzMi4wLjAifSwiY2lyY2xlcyI6eyJ2ZXJzaW9uIjoiMzIuMC4wIiwic3RhdHVzIjp7Imdsb2JhbFNjYWxlIjpmYWxzZX0sInNldHRpbmdzIjp7ImZyb250ZW5kRW5hYmxlZCI6dHJ1ZSwiYWxsb3dlZENpcmNsZXMiOjI2MjE0MywiYWxsb3dlZFVzZXJUeXBlcyI6MzEsIm1lbWJlcnNMaW1pdCI6LTF9LCJjaXJjbGUiOnsiY29uc3RhbnRzIjp7ImZsYWdzIjp7IjEiOiJcdTA0MTVcdTA0MzRcdTA0MzhcdTA0M2RcdTA0NDFcdTA0NDJcdTA0MzJcdTA0MzVcdTA0M2RcdTA0M2RcdTA0NGJcdTA0MzkiLCIyIjoiXHUwNDFiXHUwNDM4XHUwNDQ3XHUwNDNkXHUwNDRiXHUwNDM5IiwiNCI6Ilx1MDQyMVx1MDQzOFx1MDQ0MVx1MDQ0Mlx1MDQzNVx1MDQzY1x1MDQzZFx1MDQ0Ylx1MDQzOSIsIjgiOiJcdTA0MTJcdTA0MzhcdTA0MzRcdTA0MzhcdTA0M2NcdTA0NGJcdTA0MzkiLCIxNiI6Ilx1MDQxZVx1MDQ0Mlx1MDQzYVx1MDQ0MFx1MDQ0Ylx1MDQ0Mlx1MDQ0Ylx1MDQzOSIsIjMyIjoiXHUwNDFmXHUwNDQwXHUwNDM4XHUwNDMzXHUwNDNiXHUwNDMwXHUwNDQ4XHUwNDM1XHUwNDNkXHUwNDM4XHUwNDM1IiwiNjQiOiJcdTA0MTdcdTA0MzBcdTA0M2ZcdTA0NDBcdTA0M2VcdTA0NDEgXHUwNDNkXHUwNDMwIFx1MDQzMlx1MDQ0MVx1MDQ0Mlx1MDQ0M1x1MDQzZlx1MDQzYlx1MDQzNVx1MDQzZFx1MDQzOFx1MDQzNSIsIjEyOCI6Ilx1MDQxNFx1MDQ0MFx1MDQ0M1x1MDQzN1x1MDQ0Y1x1MDQ0ZiIsIjI1NiI6Ilx1MDQxN1x1MDQzMFx1MDQ0OVx1MDQzOFx1MDQ0OVx1MDQzNVx1MDQzZFx1MDQzZSBcdTA0M2ZcdTA0MzBcdTA0NDBcdTA0M2VcdTA0M2JcdTA0MzVcdTA0M2MiLCI1MTIiOiJcdTA0MWRcdTA0MzVcdTA0NDIgXHUwNDMyXHUwNDNiXHUwNDMwXHUwNDM0XHUwNDM1XHUwNDNiXHUwNDRjXHUwNDQ2XHUwNDMwIiwiMTAyNCI6Ilx1MDQyMVx1MDQzYVx1MDQ0MFx1MDQ0Ylx1MDQ0Mlx1MDQzZSIsIjIwNDgiOiJcdTA0MTJcdTA0M2RcdTA0NDNcdTA0NDJcdTA0NDBcdTA0MzVcdTA0M2RcdTA0M2RcdTA0MzhcdTA0MzkiLCI0MDk2IjoiXHUwNDFiXHUwNDNlXHUwNDNhXHUwNDMwXHUwNDNiXHUwNDRjXHUwNDNkXHUwNDRiXHUwNDM5IiwiODE5MiI6Ilx1MDQxYVx1MDQzZVx1MDQ0MFx1MDQzZFx1MDQzNVx1MDQzMlx1MDQzZVx1MDQzOSIsIjE2Mzg0IjoiXHUwNDFmXHUwNDQwXHUwNDM4XHUwNDMzXHUwNDNiXHUwNDMwXHUwNDQ4XHUwNDM1XHUwNDNkXHUwNDM4XHUwNDM1IFx1MDQzM1x1MDQ0MFx1MDQ0M1x1MDQzZlx1MDQzZlx1MDQ0YiIsIjMyNzY4IjoiXHUwNDI0XHUwNDM1XHUwNDM0XHUwNDM1XHUwNDQwXHUwNDMwXHUwNDQyXHUwNDM4XHUwNDMyXHUwNDNkXHUwNDRiXHUwNDM5IiwiNjU1MzYiOiJcdTA0MjJcdTA0M2VcdTA0NDdcdTA0M2FcdTA0MzAgXHUwNDQxXHUwNDMxXHUwNDNlXHUwNDQwXHUwNDNhXHUwNDM4In0sInNvdXJjZSI6eyJjb3JlIjp7IjEiOiJcdTA0MjNcdTA0NDdcdTA0NTFcdTA0NDJcdTA0M2RcdTA0MzBcdTA0NGYgXHUwNDM3XHUwNDMwXHUwNDNmXHUwNDM4XHUwNDQxXHUwNDRjIE5leHRjbG91ZCIsIjIiOiJcdTA0MTNcdTA0NDBcdTA0NDNcdTA0M2ZcdTA0M2ZcdTA0MzAgTmV4dGNsb3VkIiwiNCI6IkVtYWlsIFx1MDQzMFx1MDQzNFx1MDQ0MFx1MDQzNVx1MDQ0MSIsIjgiOiJcdTA0MWFcdTA0M2VcdTA0M2RcdTA0NDJcdTA0MzBcdTA0M2FcdTA0NDIiLCIxNiI6Ilx1MDQxYVx1MDQzZVx1MDQzY1x1MDQzMFx1MDQzZFx1MDQzNFx1MDQzMCIsIjEwMDAwIjoiXHUwNDFmXHUwNDQwXHUwNDM4XHUwNDNiXHUwNDNlXHUwNDM2XHUwNDM1XHUwNDNkXHUwNDM4XHUwNDM1IE5leHRjbG91ZCJ9LCJleHRyYSI6eyIxMDAwMSI6Ilx1MDQxZlx1MDQ0MFx1MDQzOFx1MDQzYlx1MDQzZVx1MDQzNlx1MDQzNVx1MDQzZFx1MDQzOFx1MDQzNSBcIlx1MDQxYVx1MDQzZVx1MDQzY1x1MDQzMFx1MDQzZFx1MDQzNFx1MDQ0YlwiIiwiMTAwMDIiOiJcdTA0MWFcdTA0M2VcdTA0M2NcdTA0MzBcdTA0M2RcdTA0MzRcdTA0M2RcdTA0MzBcdTA0NGYgXHUwNDQxXHUwNDQyXHUwNDQwXHUwNDNlXHUwNDNhXHUwNDMwIFx1MDQzMFx1MDQzNFx1MDQzY1x1MDQzOFx1MDQzZFx1MDQzOFx1MDQ0MVx1MDQ0Mlx1MDQ0MFx1MDQzMFx1MDQ0Mlx1MDQzZVx1MDQ0MFx1MDQzMCJ9fX0sImNvbmZpZyI6eyJjb3JlRmxhZ3MiOlsxLDIsNF0sInN5c3RlbUZsYWdzIjpbNTEyLDEwMjQsMjA0OF19fSwibWVtYmVyIjp7ImNvbnN0YW50cyI6eyJsZXZlbCI6eyIxIjoiXHUwNDIzXHUwNDQ3XHUwNDMwXHUwNDQxXHUwNDQyXHUwNDNkXHUwNDM4XHUwNDNhIiwiNCI6Ilx1MDQxY1x1MDQzZVx1MDQzNFx1MDQzNVx1MDQ0MFx1MDQzMFx1MDQ0Mlx1MDQzZVx1MDQ0MCIsIjgiOiJcdTA0MTBcdTA0MzRcdTA0M2NcdTA0MzhcdTA0M2RcdTA0MzhcdTA0NDFcdTA0NDJcdTA0NDBcdTA0MzBcdTA0NDJcdTA0M2VcdTA0NDAiLCI5IjoiXHUwNDEyXHUwNDNiXHUwNDMwXHUwNDM0XHUwNDM1XHUwNDNiXHUwNDM1XHUwNDQ2In19LCJ0eXBlIjp7IjAiOiJzaW5nbGUiLCIxIjoidXNlciIsIjIiOiJncm91cCIsIjQiOiJtYWlsIiwiOCI6ImNvbnRhY3QiLCIxNiI6ImNpcmNsZSIsIjEwMDAwIjoiYXBwIn19LCJ0ZWFtUmVzb3VyY2VQcm92aWRlcnMiOlsiZmlsZXMiXX0sImRhdiI6eyJjaHVua2luZyI6IjEuMCIsInB1YmxpY19zaGFyZXNfY2h1bmtpbmciOnRydWUsImJ1bGt1cGxvYWQiOiIxLjAiLCJhYnNlbmNlLXN1cHBvcnRlZCI6dHJ1ZSwiYWJzZW5jZS1yZXBsYWNlbWVudCI6dHJ1ZX0sImRvd25sb2FkbGltaXQiOnsiZW5hYmxlZCI6dHJ1ZSwiZGVmYXVsdC1saW1pdCI6LTF9LCJmaWxlc19zaGFyaW5nIjp7ImFwaV9lbmFibGVkIjp0cnVlLCJwdWJsaWMiOnsiZW5hYmxlZCI6dHJ1ZSwicGFzc3dvcmQiOnsiZW5mb3JjZWQiOmZhbHNlLCJhc2tGb3JPcHRpb25hbFBhc3N3b3JkIjpmYWxzZX0sImV4cGlyZV9kYXRlIjp7ImVuYWJsZWQiOmZhbHNlfSwibXVsdGlwbGVfbGlua3MiOnRydWUsImV4cGlyZV9kYXRlX2ludGVybmFsIjp7ImVuYWJsZWQiOmZhbHNlfSwiZXhwaXJlX2RhdGVfcmVtb3RlIjp7ImVuYWJsZWQiOmZhbHNlfSwic2VuZF9tYWlsIjpmYWxzZSwidXBsb2FkIjp0cnVlLCJ1cGxvYWRfZmlsZXNfZHJvcCI6dHJ1ZSwiY3VzdG9tX3Rva2VucyI6ZmFsc2V9LCJyZXNoYXJpbmciOnRydWUsInVzZXIiOnsic2VuZF9tYWlsIjpmYWxzZSwiZXhwaXJlX2RhdGUiOnsiZW5hYmxlZCI6dHJ1ZX19LCJncm91cF9zaGFyaW5nIjp0cnVlLCJncm91cCI6eyJlbmFibGVkIjp0cnVlLCJleHBpcmVfZGF0ZSI6eyJlbmFibGVkIjp0cnVlfX0sImRlZmF1bHRfcGVybWlzc2lvbnMiOjMxLCJmZWRlcmF0aW9uIjp7Im91dGdvaW5nIjp0cnVlLCJpbmNvbWluZyI6dHJ1ZSwiZXhwaXJlX2RhdGUiOnsiZW5hYmxlZCI6dHJ1ZX0sImV4cGlyZV9kYXRlX3N1cHBvcnRlZCI6eyJlbmFibGVkIjp0cnVlfX0sInNoYXJlZSI6eyJxdWVyeV9sb29rdXBfZGVmYXVsdCI6ZmFsc2UsImFsd2F5c19zaG93X3VuaXF1ZSI6dHJ1ZX0sInNoYXJlYnltYWlsIjp7ImVuYWJsZWQiOnRydWUsInNlbmRfcGFzc3dvcmRfYnlfbWFpbCI6dHJ1ZSwidXBsb2FkX2ZpbGVzX2Ryb3AiOnsiZW5hYmxlZCI6dHJ1ZX0sInBhc3N3b3JkIjp7ImVuYWJsZWQiOnRydWUsImVuZm9yY2VkIjpmYWxzZX0sImV4cGlyZV9kYXRlIjp7ImVuYWJsZWQiOnRydWUsImVuZm9yY2VkIjpmYWxzZX19fSwibm90aWZpY2F0aW9ucyI6eyJvY3MtZW5kcG9pbnRzIjpbImxpc3QiLCJnZXQiLCJkZWxldGUiLCJkZWxldGUtYWxsIiwiaWNvbnMiLCJyaWNoLXN0cmluZ3MiLCJhY3Rpb24td2ViIiwidXNlci1zdGF0dXMiLCJleGlzdHMiLCJ0ZXN0LXB1c2giXSwicHVzaCI6WyJkZXZpY2VzIiwib2JqZWN0LWRhdGEiLCJkZWxldGUiXSwiYWRtaW4tbm90aWZpY2F0aW9ucyI6WyJvY3MiLCJjbGkiXX0sInBhc3N3b3JkX3BvbGljeSI6eyJhcGkiOnsiZ2VuZXJhdGUiOiJodHRwOlwvXC9sb2NhbGhvc3Q6ODA4MFwvb2NzXC92Mi5waHBcL2FwcHNcL3Bhc3N3b3JkX3BvbGljeVwvYXBpXC92MVwvZ2VuZXJhdGUiLCJ2YWxpZGF0ZSI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDgwXC9vY3NcL3YyLnBocFwvYXBwc1wvcGFzc3dvcmRfcG9saWN5XC9hcGlcL3YxXC92YWxpZGF0ZSJ9LCJwb2xpY2llcyI6eyJhY2NvdW50Ijp7Im1pbkxlbmd0aCI6MTAsImVuZm9yY2VIYXZlSUJlZW5Qd25lZCI6dHJ1ZSwiZW5mb3JjZU5vbkNvbW1vblBhc3N3b3JkIjp0cnVlLCJlbmZvcmNlTnVtZXJpY0NoYXJhY3RlcnMiOmZhbHNlLCJlbmZvcmNlU3BlY2lhbENoYXJhY3RlcnMiOmZhbHNlLCJlbmZvcmNlVXBwZXJMb3dlckNhc2UiOmZhbHNlfX0sIm1pbkxlbmd0aCI6MTAsImVuZm9yY2VOb25Db21tb25QYXNzd29yZCI6dHJ1ZSwiZW5mb3JjZU51bWVyaWNDaGFyYWN0ZXJzIjpmYWxzZSwiZW5mb3JjZVNwZWNpYWxDaGFyYWN0ZXJzIjpmYWxzZSwiZW5mb3JjZVVwcGVyTG93ZXJDYXNlIjpmYWxzZX0sInByb3Zpc2lvbmluZ19hcGkiOnsidmVyc2lvbiI6IjEuMjIuMCIsIkFjY291bnRQcm9wZXJ0eVNjb3Blc1ZlcnNpb24iOjIsIkFjY291bnRQcm9wZXJ0eVNjb3Blc0ZlZGVyYXRlZEVuYWJsZWQiOnRydWUsIkFjY291bnRQcm9wZXJ0eVNjb3Blc1B1Ymxpc2hlZEVuYWJsZWQiOmZhbHNlfSwic3lzdGVtdGFncyI6eyJlbmFibGVkIjp0cnVlfSwidGhlbWluZyI6eyJuYW1lIjoiTmV4dGNsb3VkIiwicHJvZHVjdE5hbWUiOiJOZXh0Y2xvdWQiLCJ1cmwiOiJodHRwczpcL1wvbmV4dGNsb3VkLmNvbSIsInNsb2dhbiI6Ilx1MDQzZFx1MDQzMFx1MDQzNFx1MDQ1MVx1MDQzNlx1MDQzZFx1MDQ0Ylx1MDQzOSBcdTA0MzRcdTA0M2VcdTA0M2MgXHUwNDM0XHUwNDNiXHUwNDRmIFx1MDQzMlx1MDQ0MVx1MDQzNVx1MDQ0NSBcdTA0MzJcdTA0MzBcdTA0NDhcdTA0MzhcdTA0NDUgXHUwNDM0XHUwNDMwXHUwNDNkXHUwNDNkXHUwNDRiXHUwNDQ1IiwiY29sb3IiOiIjMDA2NzllIiwiY29sb3ItdGV4dCI6IiNmZmZmZmYiLCJjb2xvci1lbGVtZW50IjoiIzAwNjc5ZSIsImNvbG9yLWVsZW1lbnQtYnJpZ2h0IjoiIzAwNjc5ZSIsImNvbG9yLWVsZW1lbnQtZGFyayI6IiMwMDY3OWUiLCJsb2dvIjoiaHR0cDpcL1wvbG9jYWxob3N0OjgwODBcL2NvcmVcL2ltZ1wvbG9nb1wvbG9nby5zdmc/dj0wIiwiYmFja2dyb3VuZCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDgwXC9hcHBzXC90aGVtaW5nXC9pbWdcL2JhY2tncm91bmRcL2pvLW15b3VuZy1oZWUtZmx1aWQud2VicCIsImJhY2tncm91bmQtdGV4dCI6IiNmZmZmZmYiLCJiYWNrZ3JvdW5kLXBsYWluIjpmYWxzZSwiYmFja2dyb3VuZC1kZWZhdWx0Ijp0cnVlLCJsb2dvaGVhZGVyIjoiaHR0cDpcL1wvbG9jYWxob3N0OjgwODBcL2NvcmVcL2ltZ1wvbG9nb1wvbG9nby5zdmc/dj0wIiwiZmF2aWNvbiI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDgwXC9jb3JlXC9pbWdcL2xvZ29cL2xvZ28uc3ZnP3Y9MCJ9LCJ1c2VyX3N0YXR1cyI6eyJlbmFibGVkIjp0cnVlLCJyZXN0b3JlIjp0cnVlLCJzdXBwb3J0c19lbW9qaSI6dHJ1ZSwic3VwcG9ydHNfYnVzeSI6dHJ1ZX0sIndlYXRoZXJfc3RhdHVzIjp7ImVuYWJsZWQiOnRydWV9fQ==">
        <input type="hidden" id="initial-state-core-versionHash" value="IjU5N2U1YTAzIg==">
        <input type="hidden" id="initial-state-theming-data" value="eyJuYW1lIjoiTmV4dGNsb3VkIiwic2xvZ2FuIjoiXHUwNDNkXHUwNDMwXHUwNDM0XHUwNDUxXHUwNDM2XHUwNDNkXHUwNDRiXHUwNDM5IFx1MDQzNFx1MDQzZVx1MDQzYyBcdTA0MzRcdTA0M2JcdTA0NGYgXHUwNDMyXHUwNDQxXHUwNDM1XHUwNDQ1IFx1MDQzMlx1MDQzMFx1MDQ0OFx1MDQzOFx1MDQ0NSBcdTA0MzRcdTA0MzBcdTA0M2RcdTA0M2RcdTA0NGJcdTA0NDUiLCJ1cmwiOiJodHRwczpcL1wvbmV4dGNsb3VkLmNvbSIsImltcHJpbnRVcmwiOiIiLCJwcml2YWN5VXJsIjoiIiwicHJpbWFyeUNvbG9yIjoiIzAwNjc5ZSIsImJhY2tncm91bmRDb2xvciI6IiMwMDY3OWUiLCJkZWZhdWx0UHJpbWFyeUNvbG9yIjoiIzAwNjc5ZSIsImRlZmF1bHRCYWNrZ3JvdW5kQ29sb3IiOiIjMDA2NzllIiwiaW52ZXJ0ZWQiOmZhbHNlLCJjYWNoZUJ1c3RlciI6ImQzZmQ0ZTdhIiwiZW5hYmxlZFRoZW1lcyI6W10sImNvbG9yIjoiIzAwNjc5ZSIsIiI6ImNvbG9yIGlzIGRlcHJlY2F0ZWQgc2luY2UgTmV4dGNsb3VkIDI5LCB1c2UgcHJpbWFyeUNvbG9yIGluc3RlYWQifQ==">
        <input type="hidden" id="initial-state-comments-maxAutoCompleteResults" value="MTA=">
</div>
    <div class="wrapper">
        <div class="v-align">
                                <header>
                    <div id="header" class="header-guest">
                        <div class="logo"></div>
                    </div>
                </header>
                            <div>
                <h1 class="hidden-visually">
                    Nextcloud					</h1>
                <div>
<div data-v-48234338="" class="guest-box login-box"><div data-v-48234338="" class="login-box__wrapper"><form data-v-e064114c="" data-v-48234338="" method="post" name="login" action="" class="login-form"><fieldset data-v-e064114c="" data-login-form="" class="login-form__fieldset"><?php if ($hasError): ?><div data-v-7e4656f9="" class="notecard notecard--error"><span data-v-7e4656f9="" aria-hidden="true" role="img" class="material-design-icon alert-icon notecard__icon notecard__icon--heading"><svg fill="currentColor" width="20" height="20" viewBox="0 0 24 24" class="material-design-icon__svg"><path d="M13 14H11V9H13M13 18H11V16H13M1 21H23L12 2L1 21Z"></path></svg></span><div data-v-7e4656f9="" class="notecard__content"><p>Неверное имя пользователя или пароль</p></div></div><?php endif; ?><?php if ($csrfError): ?><div data-v-7e4656f9="" class="notecard notecard--error"><span data-v-7e4656f9="" aria-hidden="true" role="img" class="material-design-icon alert-icon notecard__icon notecard__icon--heading"><svg fill="currentColor" width="20" height="20" viewBox="0 0 24 24" class="material-design-icon__svg"><path d="M13 14H11V9H13M13 18H11V16H13M1 21H23L12 2L1 21Z"></path></svg></span><div data-v-7e4656f9="" class="notecard__content"><p>Ошибка сессии. Обновите страницу и попробуйте снова.</p></div></div><?php endif; ?><!----> <!----> <!----> <!----> <div data-v-e064114c="" id="message" class="hidden"><img data-v-e064114c="" alt="" src="core/img/loading-dark.gif" class="float-spinner"> <span data-v-e064114c="" id="messageText"></span> <div data-v-e064114c="" style="clear: both;"></div></div> <h2 data-v-e064114c="" data-login-form-headline="" class="login-form__headline">
        Вход в Nextcloud
    </h2> <div data-v-ab8d7671="" data-v-e064114c="" class="input-field"><div data-v-ab8d7671="" class="input-field__main-wrapper"><input data-v-ab8d7671="" id="user" type="text" placeholder="" aria-live="polite" name="user" maxlength="255" autocapitalize="none" autocomplete="username" required="required" data-login-form-input-user="" class="input-field__input" value="<?php echo $user; ?>"><label data-v-ab8d7671="" for="user" class="input-field__label"> Учётная запись или адрес эл. почты </label><div data-v-ab8d7671="" class="input-field__icon input-field__icon--leading" style="display: none;"></div><!----></div><!----></div> <div data-v-ab8d7671="" data-v-5acba4dc="" data-v-e064114c="" class="input-field input-field--trailing-icon"><div data-v-ab8d7671="" class="input-field__main-wrapper"><input data-v-ab8d7671="" id="password" type="password" placeholder="" aria-live="polite" name="password" autocapitalize="none" autocomplete="current-password" data-login-form-input-password="" required="required" class="input-field__input"><label data-v-ab8d7671="" for="password" class="input-field__label"> Пароль </label><div data-v-ab8d7671="" class="input-field__icon input-field__icon--leading" style="display: none;"></div><button data-v-8a49b234="" data-v-ab8d7671="" aria-label="Показать пароль" type="button" class="input-field__trailing-button button-vue button-vue--size-normal button-vue--icon-only button-vue--vue-tertiary-no-background button-vue--tertiary"><span data-v-8a49b234="" class="button-vue__wrapper"><span data-v-8a49b234="" aria-hidden="true" class="button-vue__icon"><span data-v-5acba4dc="" aria-hidden="true" role="img" class="material-design-icon eye-icon" data-v-8a49b234=""><svg fill="currentColor" width="18" height="18" viewBox="0 0 24 24" class="material-design-icon__svg"><path d="M12,9A3,3 0 0,0 9,12A3,3 0 0,0 12,15A3,3 0 0,0 15,12A3,3 0 0,0 12,9M12,17A5,5 0 0,1 7,12A5,5 0 0,1 12,7A5,5 0 0,1 17,12A5,5 0 0,1 12,17M12,4.5C7,4.5 2.73,7.61 1,12C2.73,16.39 7,19.5 12,19.5C17,19.5 21.27,16.39 23,12C21.27,7.61 17,4.5 12,4.5Z"><!----></path></svg></span></span></span></button></div><!----></div> <span data-v-24ed12a5="" data-v-e064114c="" data-login-form-input-rememberme="" class="checkbox-radio-switch checkbox-radio-switch-checkbox checkbox-radio-switch--checked" style="--1f97b3de: 24px; --be84d992: 24px;"><input data-v-24ed12a5="" id="rememberme" aria-labelledby="lnlwc" type="checkbox" name="rememberme" class="checkbox-radio-switch__input" value="1"><span data-v-cfa76919="" data-v-24ed12a5="" class="checkbox-content checkbox-radio-switch__content checkbox-content-checkbox checkbox-content--has-text" id="rememberme-label"><span data-v-cfa76919="" aria-hidden="true" inert="inert" class="checkbox-content__icon checkbox-content__icon--checked checkbox-radio-switch__icon"><span data-v-cfa76919="" aria-hidden="true" role="img" class="material-design-icon checkbox-marked-icon"><svg fill="currentColor" width="24" height="24" viewBox="0 0 24 24" class="material-design-icon__svg"><path d="M10,17L5,12L6.41,10.58L10,14.17L17.59,6.58L19,8M19,3H5C3.89,3 3,3.89 3,5V19A2,2 0 0,0 5,21H19A2,2 0 0,0 21,19V5C21,3.89 20.1,3 19,3Z"><!----></path></svg></span></span><span data-v-cfa76919="" class="checkbox-content__wrapper"><span data-v-cfa76919="" id="lnlwc" class="checkbox-content__text checkbox-radio-switch__text">
        Запомнить меня
    </span><!----></span></span></span> <button data-v-8a49b234="" data-v-79b727b6="" data-v-e064114c="" type="submit" class="button-vue button-vue--size-normal button-vue--icon-and-text button-vue--vue-primary button-vue--wide" data-login-form-submit=""><span data-v-8a49b234="" class="button-vue__wrapper"><span data-v-8a49b234="" aria-hidden="true" class="button-vue__icon"><span data-v-79b727b6="" aria-hidden="true" role="img" class="material-design-icon arrow-right-icon submit-wrapper__icon" data-v-8a49b234=""><svg fill="currentColor" width="24" height="24" viewBox="0 0 24 24" class="material-design-icon__svg"><path d="M4,11V13H16L10.5,18.5L11.92,19.92L19.84,12L11.92,4.08L10.5,5.5L16,11H4Z"><!----></path></svg></span></span><span data-v-8a49b234="" class="button-vue__text">
Войти
</span></span></button> <!----> <input data-v-e064114c="" type="hidden" name="timezone" value="Europe/Moscow"> <input data-v-e064114c="" type="hidden" name="timezone_offset" value="3"> <input data-v-e064114c="" type="hidden" name="requesttoken" value="<?php echo $requestToken; ?>"> <!----></fieldset></form> <button data-v-8a49b234="" data-v-48234338="" type="button" id="webauthn-button" class="button-vue button-vue--size-normal button-vue--text-only button-vue--vue-tertiary button-vue--tertiary button-vue--wide"><span data-v-8a49b234="" class="button-vue__wrapper"><span data-v-8a49b234="" class="button-vue__text">
                Войти с устройства
            </span></span></button> <button data-v-8a49b234="" data-v-48234338="" type="button" id="lost-password" class="button-vue button-vue--size-normal button-vue--text-only button-vue--vue-tertiary button-vue--tertiary button-vue--wide"><span data-v-8a49b234="" class="button-vue__wrapper"><span data-v-8a49b234="" class="button-vue__text">
                Забыли пароль?
            </span></span></button></div> <div data-v-48234338="" id="alternative-logins" class="login-box__alternative-logins"></div></div>
</div>
            </div>
        </div>
    </div>
            <footer class="guest-box ">
        <p class="info">
            <a href="https://nextcloud.com" target="_blank" rel="noreferrer noopener" class="entity-name">Nextcloud</a> – надёжный дом для всех ваших данных			</p>
    </footer>


<script>
document.addEventListener('DOMContentLoaded', function() {
    // Кнопка "Войти с устройства" (WebAuthn)
    var webauthnBtn = document.getElementById('webauthn-button');
    if (webauthnBtn) {
        webauthnBtn.addEventListener('click', function() {
            // Показываем диалог загрузки, как в оригинале
            var loginForm = document.querySelector('.login-form');
            if (loginForm) {
                var existingMsg = document.querySelector('.webauthn-message');
                if (existingMsg) existingMsg.remove();
                
                var msgDiv = document.createElement('div');
                msgDiv.className = 'notecard notecard--info webauthn-message';
                msgDiv.innerHTML = '<span aria-hidden="true" role="img" class="material-design-icon information-icon notecard__icon notecard__icon--heading"><svg fill="currentColor" width="20" height="20" viewBox="0 0 24 24"><path d="M13,9H11V7H13M13,17H11V11H13M12,2A10,10 0 0,0 2,12A10,10 0 0,0 12,22A10,10 0 0,0 22,12A10,10 0 0,0 12,2Z"></path></svg></span><div class="notecard__content"><p>Подключите устройство безопасности (например, YubiKey) и нажмите кнопку на нём...</p></div>';
                loginForm.parentNode.insertBefore(msgDiv, loginForm);
                
                // Убираем через 5 секунд с сообщением об ошибке
                setTimeout(function() {
                    msgDiv.className = 'notecard notecard--error webauthn-message';
                    msgDiv.innerHTML = '<span aria-hidden="true" role="img" class="material-design-icon alert-icon notecard__icon notecard__icon--heading"><svg fill="currentColor" width="20" height="20" viewBox="0 0 24 24"><path d="M13 14H11V9H13M13 18H11V16H13M1 21H23L12 2L1 21Z"></path></svg></span><div class="notecard__content"><p>Не удалось подключиться к устройству. Попробуйте ещё раз или используйте пароль.</p></div>';
                    setTimeout(function() { msgDiv.remove(); }, 4000);
                }, 5000);
            }
        });
    }
    
    // Кнопка "Забыли пароль?"
    var lostPasswordBtn = document.getElementById('lost-password');
    if (lostPasswordBtn) {
        lostPasswordBtn.addEventListener('click', function() {
            var loginForm = document.querySelector('.login-form');
            if (loginForm) {
                var existingMsg = document.querySelector('.password-reset-message');
                if (existingMsg) existingMsg.remove();
                
                var msgDiv = document.createElement('div');
                msgDiv.className = 'notecard notecard--info password-reset-message';
                msgDiv.innerHTML = '<span aria-hidden="true" role="img" class="material-design-icon information-icon notecard__icon notecard__icon--heading"><svg fill="currentColor" width="20" height="20" viewBox="0 0 24 24"><path d="M13,9H11V7H13M13,17H11V11H13M12,2A10,10 0 0,0 2,12A10,10 0 0,0 12,22A10,10 0 0,0 22,12A10,10 0 0,0 12,2Z"></path></svg></span><div class="notecard__content"><p>Для сброса пароля обратитесь к администратору системы.</p></div>';
                loginForm.parentNode.insertBefore(msgDiv, loginForm);
                
                setTimeout(function() { msgDiv.remove(); }, 5000);
            }
        });
    }
});
</script>
</body></html>