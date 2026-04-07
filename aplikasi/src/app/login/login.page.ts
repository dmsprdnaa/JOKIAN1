import { Component, OnInit } from '@angular/core';
import { Router } from '@angular/router';
import { ApiService } from '../services/api.service';
import { PushNotificationService } from '../services/push-notification.service';
import { AlertController, LoadingController } from '@ionic/angular';

@Component({
  selector: 'app-login',
  templateUrl: './login.page.html',
  styleUrls: ['./login.page.scss'],
  standalone: false
})
export class LoginPage implements OnInit {
  email = '';
  password = '';

  // Forgot Password Modal Properties
  isForgotModalOpen = false;
  forgotEmail = '';
  forgotPasswordInput = '';
  forgotConfirm = '';

  constructor(
    private router: Router,
    private api: ApiService,
    private alertCtrl: AlertController,
    private loadingCtrl: LoadingController,
    private pushService: PushNotificationService
  ) { }

  ngOnInit() { }

  async doLogin() {
    if (!this.email || !this.password) {
      this.showAlert('Error', 'Mohon isi Email dan Password.');
      return;
    }
    const loading = await this.loadingCtrl.create({ message: 'Logging in...' });
    await loading.present();

    this.api.login({ email: this.email, password: this.password }).subscribe({
      next: async (res: any) => {
        await loading.dismiss();
        this.api.setToken(res.access_token);
        this.api.setUser(res.user);
        this.pushService.initPush();
        this.router.navigate(['/tabs/tenders']);
      },
      error: async (err: any) => {
        await loading.dismiss();
        const msg = err.error?.message || err.error?.errors?.email?.[0] || 'Login failed.';
        this.showAlert('Login Error', msg);
      }
    });
  }

  openForgotModal() {
    this.isForgotModalOpen = true;
  }

  closeForgotModal() {
    this.isForgotModalOpen = false;
  }

  async submitForgot() {
    if (!this.forgotEmail || !this.forgotPasswordInput || this.forgotPasswordInput.length < 8) {
      this.showAlert('Perhatian', 'Mohon lengkapi email dan password (min 8 karakter).');
      return;
    }
    
    if (this.forgotPasswordInput !== this.forgotConfirm) {
      this.showAlert('Error', 'Konfirmasi password tidak cocok.');
      return;
    }

    const loading = await this.loadingCtrl.create({ message: 'Memproses reset...' });
    await loading.present();

    const data = {
      email: this.forgotEmail,
      password: this.forgotPasswordInput,
      password_confirmation: this.forgotConfirm
    };

    this.api.forgotPassword(data).subscribe({
      next: async (res: any) => {
        await loading.dismiss();
        this.closeForgotModal();
        this.showAlert('Sukses', 'Password Anda berhasil direset. Silakan login menggunakan password baru.');
      },
      error: async (err: any) => {
        await loading.dismiss();
        this.showAlert('Gagal', err.error?.message || 'Email tidak ditemukan atau terjadi kesalahan.');
      }
    });
  }

  async showAlert(header: string, message: string) {
    const alert = await this.alertCtrl.create({ header, message, buttons: ['OK'] });
    await alert.present();
  }
}
