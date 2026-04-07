import { Component, OnInit } from '@angular/core';
import { ApiService } from '../services/api.service';
import { NavController, ToastController } from '@ionic/angular';

@Component({
  selector: 'app-inbox',
  templateUrl: './inbox.page.html',
  styleUrls: ['./inbox.page.scss'],
  standalone: false
})
export class InboxPage implements OnInit {
  notifications: any[] = [];
  loading = true;

  constructor(
    private api: ApiService,
    private navCtrl: NavController,
    private toastCtrl: ToastController
  ) { }

  ngOnInit() {
    this.loadNotifications();
  }

  ionViewWillEnter() {
    this.loadNotifications();
  }

  loadNotifications() {
    this.loading = true;
    this.api.getNotifications().subscribe({
      next: (res: any) => {
        this.notifications = res.data;
        this.loading = false;
      },
      error: (err: any) => {
        this.loading = false;
        console.error('Failed to load notifications', err);
      }
    });
  }

  markAsRead(notif: any) {
    if (notif.is_read) return;

    this.api.markNotificationAsRead(notif.id).subscribe({
      next: () => {
        notif.is_read = true;
      }
    });
  }

  goBack() {
    this.navCtrl.back();
  }

  async showDetail(notif: any) {
    this.markAsRead(notif);
    const toast = await this.toastCtrl.create({
      header: notif.title,
      message: notif.message,
      duration: 3000,
      position: 'bottom',
      buttons: ['Close']
    });
    await toast.present();
  }
}
