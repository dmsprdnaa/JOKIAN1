import { Component, OnInit } from '@angular/core';
import { Router } from '@angular/router';
import { ApiService } from '../services/api.service';
import { AlertController, LoadingController } from '@ionic/angular';

@Component({
  selector: 'app-register',
  templateUrl: './register.page.html',
  styleUrls: ['./register.page.scss'],
  standalone: false
})
export class RegisterPage implements OnInit {
  company = '';
  email = '';
  address = '';
  contact = '';
  password = '';
  passwordConfirmation = '';

  constructor(
    private router: Router,
    private api: ApiService,
    private alertCtrl: AlertController,
    private loadingCtrl: LoadingController
  ) { }

  ngOnInit() { }

  async doRegister() {
    if (!this.company || !this.email || !this.address || !this.contact || !this.password) {
      this.showAlert('Error', 'Mohon isi semua field.');
      return;
    }
    const loading = await this.loadingCtrl.create({ message: 'Registering...' });
    await loading.present();

    this.api.register({
      name: this.company,
      email: this.email,
      password: this.password,
      password_confirmation: this.password, // auto-confirm
      address: this.address,
      contact: this.contact,
      role: 'vendor'
    }).subscribe({
      next: async (res: any) => {
        await loading.dismiss();
        this.api.setToken(res.access_token);
        this.api.setUser(res.user);
        this.showAlert('Success', 'Registrasi berhasil! Silahkan lengkapi profil Anda.');
        this.router.navigate(['/tabs/profile']);
      },
      error: async (err: any) => {
        await loading.dismiss();
        const errData = err.error?.errors;
        let msg = err.error?.message || 'Registration failed.';
        if (errData) {
          msg = ([] as string[]).concat(...Object.values(errData) as string[][]).join('\n');
        }
        this.showAlert('Registration Error', msg);
      }
    });
  }

  async showAlert(header: string, message: string) {
    const alert = await this.alertCtrl.create({ header, message, buttons: ['OK'] });
    await alert.present();
  }
}
