import { Component, OnInit } from '@angular/core';
import { Router } from '@angular/router';
import { ApiService } from '../services/api.service';
import { AlertController, LoadingController } from '@ionic/angular';

@Component({
  selector: 'app-profile',
  templateUrl: './profile.page.html',
  styleUrls: ['./profile.page.scss'],
  standalone: false
})
export class ProfilePage implements OnInit {
  vendorName = '';
  vendorEmail = '';
  status = 'pending';
  documents: any[] = [];

  // Reset Password Modal Properties
  isResetModalOpen = false;
  newPassInput = '';
  confirmPassInput = '';

  constructor(
    private api: ApiService, 
    private router: Router,
    private alertCtrl: AlertController,
    private loadingCtrl: LoadingController
  ) { }

  ngOnInit() {
    this.loadProfile();
    this.loadDocuments();
  }

  loadProfile() {
    this.api.getProfile().subscribe({
      next: (user: any) => {
        this.vendorName = user.name;
        this.vendorEmail = user.email;
        this.status = user.status;
        this.api.setUser(user);
      },
      error: (err: any) => {
        console.error('Error loading profile:', err);
      }
    });
  }

  loadDocuments() {
    this.api.getMyDocuments().subscribe({
      next: (docs: any) => {
        this.documents = docs;
      },
      error: (err: any) => {
        console.error('Error loading documents:', err);
      }
    });
  }

  hasDoc(type: string): boolean {
    return this.documents.some((d: any) => d.document_type === type);
  }

  getDocStatus(type: string): string {
    return this.hasDoc(type) ? 'success' : 'warning';
  }

  getDocLabel(type: string): string {
    const doc = this.documents.find((d: any) => d.document_type === type);
    if (doc) {
      return doc.file_path.split('/').pop() + ' (Uploaded)';
    }
    return 'Required - Not uploaded yet';
  }

  currentUploadType = '';

  uploadDocument(type: string) {
    this.currentUploadType = type;
    const fileInput = document.createElement('input');
    fileInput.type = 'file';
    fileInput.accept = '.pdf,.jpg,.png,.jpeg';
    fileInput.onchange = (e: any) => {
      const file = e.target.files[0];
      if (file) {
        this.processUpload(file);
      }
    };
    fileInput.click();
  }

  processUpload(file: File) {
    const formData = new FormData();
    formData.append('document_type', this.currentUploadType);
    formData.append('file', file);
    
    this.api.uploadDocument(formData).subscribe({
      next: (res: any) => {
        this.loadDocuments(); // Refresh UI to show success checkmark
        this.loadProfile();   // NEW: Refresh user status (approved)
        alert('Dokumen berhasil diupload!');
      },
      error: (err: any) => {
        console.error('Upload error:', err);
        alert(err.error?.message || 'Gagal mengupload dokumen. Pastikan ukuran di bawah 5MB.');
      }
    });
  }

  openResetModal() {
    this.isResetModalOpen = true;
  }

  closeResetModal() {
    this.isResetModalOpen = false;
  }

  async submitReset() {
    if (!this.newPassInput || this.newPassInput.length < 8) {
      const alert = await this.alertCtrl.create({
        header: 'Perhatian',
        message: 'Password minimal 8 karakter!',
        buttons: ['OK']
      });
      await alert.present();
      return;
    }

    if (this.newPassInput !== this.confirmPassInput) {
      const alert = await this.alertCtrl.create({
        header: 'Error',
        message: 'Konfirmasi password tidak cocok!',
        buttons: ['OK']
      });
      await alert.present();
      return;
    }

    const loading = await this.loadingCtrl.create({ message: 'Memproses...' });
    await loading.present();

    const data = {
      password: this.newPassInput,
      password_confirmation: this.confirmPassInput
    };

    this.api.updatePassword(data).subscribe({
      next: async (res: any) => {
        await loading.dismiss();
        this.closeResetModal();
        const success = await this.alertCtrl.create({
          header: 'Sukses',
          message: 'Password berhasil diperbarui!',
          buttons: ['OK']
        });
        await success.present();
      },
      error: async (err: any) => {
        await loading.dismiss();
        const error = await this.alertCtrl.create({
          header: 'Gagal',
          message: err.error?.message || 'Gagal mengubah password.',
          buttons: ['OK']
        });
        await error.present();
      }
    });
  }

  doLogout() {
    this.api.logout().subscribe({
      next: () => {
        this.api.clearToken();
        this.router.navigate(['/login']);
      },
      error: () => {
        this.api.clearToken();
        this.router.navigate(['/login']);
      }
    });
  }
}
