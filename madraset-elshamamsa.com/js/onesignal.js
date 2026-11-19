import { workerURL, workerScope } from '../frontend/pwa/register.js';

// Initialize OneSignal
window.OneSignalDeferred = window.OneSignalDeferred || [];
OneSignalDeferred.push(async function (OneSignal) {
  await OneSignal.init({
    appId: "fb3f1bda-f05d-4f01-aad8-fd3a18f8816c",
    serviceWorkerPath: workerURL.slice(1),
    serviceWorkerParam: { scope: workerScope },
  });
  // Once the SDK is initialized, get the player's ID
  if (OneSignal.User && OneSignal.User.onesignalId) {
    // Send the playerId to your backend for storage and duplicate handling
    sendPlayerIdToBackend(OneSignal.User.onesignalId);
  }
  else {
    console.warn("No player ID found. Check if the device is properly registered.");
  }
  /*
OneSignal.getUserId()
  .then(function (playerId) {
    if (playerId) {
      // Send the playerId to your backend for storage and duplicate handling
      sendPlayerIdToBackend(playerId);
    } else {
      console.warn("No player ID found. Check if the device is properly registered.");
    }
  })
  .catch(function (error) {
    console.error("Error retrieving OneSignal player ID:", error);
  });
  */
});

// Function to send the player ID to your backend
function sendPlayerIdToBackend(playerId) {
  fetch("https://madraset-elshamamsa.com/php/onesignal/savePlayerId.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ playerId: playerId })
  })
    .then(function (response) { return response.json(); })
    .then(function (data) {
      console.log("Backend response:", data);
    })
    .catch(function (error) {
      console.error("Error sending player ID to backend:", error);
    });
}
