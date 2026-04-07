import { Injectable } from '@angular/core';
import { PushNotifications, Token, ActionPerformed, PushNotificationSchema } from '@capacitor/push-notifications';
import { ApiService } from './api.service';
import { Platform } from '@ionic/angular';

@Injectable({
  providedIn: 'root'
})
export class PushNotificationService {

  constructor(
    private platform: Platform,
    private apiService: ApiService
  ) {}

  initPush() {
    if (this.platform.is('capacitor')) {
      this.registerPush();
    } else {
      console.log('Push notification only available on Native Devices');
    }
  }

  private registerPush() {
    PushNotifications.requestPermissions().then((result: any) => {
      if (result.receive === 'granted') {
        PushNotifications.register();
      }
    });

    PushNotifications.addListener('registration', (token: Token) => {
      console.log('Push registration success, token: ' + token.value);
      this.apiService.updateFcmToken(token.value).subscribe({
        next: () => console.log('Token updated in server'),
        error: (err) => console.error('Failed to update token', err)
      });
    });

    PushNotifications.addListener('registrationError', (error: any) => {
      console.error('Error on registration: ' + JSON.stringify(error));
    });

    PushNotifications.addListener('pushNotificationReceived', (notification: PushNotificationSchema) => {
      console.log('Push received: ' + JSON.stringify(notification));
      // Optionally show a local toast/alert if the app is in foreground
    });

    PushNotifications.addListener('pushNotificationActionPerformed', (notification: ActionPerformed) => {
      console.log('Push action performed: ' + JSON.stringify(notification));
      // Optionally navigate to specific page (e.g., Inbox or Tender Detail)
    });
  }
}
