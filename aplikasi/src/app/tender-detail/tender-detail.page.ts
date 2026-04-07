import { Component, OnInit } from '@angular/core';
import { ActivatedRoute } from '@angular/router';
import { ApiService } from '../services/api.service';
import { AlertController, LoadingController } from '@ionic/angular';
import { DomSanitizer, SafeResourceUrl } from '@angular/platform-browser';

@Component({
  selector: 'app-tender-detail',
  templateUrl: './tender-detail.page.html',
  styleUrls: ['./tender-detail.page.scss'],
  standalone: false
})
export class TenderDetailPage implements OnInit {
  tenderId!: number;
  userStatus = 'pending'; // vendor approval status
  profileCompleteness = 0; // percentage $(0-100)$

  tender: any = {
    title: '',
    status: '',
    description: '',
    specifications: [] as string[],
    budget: '',
    endDate: '',
    joined: false,
    myBid: null as number | null
  };

  bidAmount!: number;
  bidDescription: string = '';
  displayBidAmount: string = '';
  isLoading = true;
  
  // PDF Viewer
  showPdfViewer = false;
  pdfSafeUrl: SafeResourceUrl | null = null;
  
  constructor(
    private route: ActivatedRoute,
    private api: ApiService,
    private alertCtrl: AlertController,
    private loadingCtrl: LoadingController,
    private sanitizer: DomSanitizer
  ) { }

  ngOnInit() {
    this.tenderId = Number(this.route.snapshot.paramMap.get('id'));
    const user = this.api.getUser();
    this.userStatus = user ? user.status : 'pending';
    this.loadProfileCompleteness();
    this.loadTender();
  }

  loadTender() {
    this.api.getTender(this.tenderId).subscribe({
      next: (res: any) => {
        let specs: string[] = [];
        
        if (res.specifications) {
          try {
            // Try parsing as JSON array first (new format)
            const parsed = JSON.parse(res.specifications);
            specs = Array.isArray(parsed) ? parsed : [res.specifications];
          } catch (e) {
            // Fallback to comma-separated string (old format)
            specs = res.specifications.split(',').map((s: string) => s.trim());
          }
        }

        this.tender = {
          title: res.title,
          status: res.status,
          description: res.description,
          specifications: specs,
          budget: res.budget || '-',
          endDate: res.bidding_end || res.end_date,
          joined: res.joined || false,
          myBid: res.my_bid ? Number(res.my_bid) : null,
          po_url: res.po_url || null
        };
        this.isLoading = false;
      },
      error: (err: any) => {
        console.error('Error loading tender:', err);
        this.isLoading = false;
      }
    });
  }

  loadProfileCompleteness() {
    const user = this.api.getUser();
    this.api.getMyDocuments().subscribe({
      next: (docs: any) => {
        let score = 0;
        if (user.name) score += 15;
        if (user.email) score += 15;
        if (user.contact) score += 5;
        if (user.address) score += 5;
        if (docs && docs.length > 0) {
          score += Math.min(docs.length, 3) * 20;
        }
        this.profileCompleteness = Math.min(score, 100);
      }
    });
  }

  get canJoinOrBid(): boolean {
    return this.userStatus === 'approved' && this.profileCompleteness === 100;
  }

  async joinTender() {
    const loading = await this.loadingCtrl.create({ message: 'Joining tender...' });
    await loading.present();
    this.api.joinTender(this.tenderId).subscribe({
      next: async () => {
        await loading.dismiss();
        this.tender.joined = true;
        this.showAlert('Success', 'Anda berhasil bergabung ke tender ini!');
      },
      error: async (err: any) => {
        await loading.dismiss();
        this.showAlert('Error', err.error?.message || 'Gagal bergabung.');
      }
    });
  }

  formatBidCurrency(event: any) {
    let val = event.target.value.replace(/[^0-9]/g, '');
    this.bidAmount = val ? parseInt(val, 10) : 0;
    this.displayBidAmount = val ? val.replace(/\B(?=(\d{3})+(?!\d))/g, '.') : '';
  }

  async submitBid() {
    if (!this.bidAmount || !this.bidDescription) return;
    const loading = await this.loadingCtrl.create({ message: 'Submitting bid...' });
    await loading.present();
    this.api.submitBid(this.tenderId, this.bidAmount, this.bidDescription).subscribe({
      next: async () => {
        await loading.dismiss();
        this.tender.myBid = this.bidAmount;
        this.showAlert('Success', 'Penawaran telah berhasil dikirim!');
      },
      error: async (err: any) => {
        await loading.dismiss();
        this.showAlert('Error', err.error?.message || 'Gagal submit bid.');
      }
    });
  }

  viewPo() {
    if (this.tender && this.tender.po_url) {
      // Kembali ke URL asli agar bisa baca file lokal/privat (localhost)
      // Tambahkan #view=FitH untuk instruksi scaling di beberapa browser
      const pdfUrl = this.tender.po_url.includes('#') 
        ? this.tender.po_url.split('#')[0] + '#view=FitH'
        : this.tender.po_url + '#view=FitH';
      
      this.pdfSafeUrl = this.sanitizer.bypassSecurityTrustResourceUrl(pdfUrl);
      this.showPdfViewer = true;
    }
  }

  downloadPdf() {
    if (this.tender && this.tender.po_url) {
      window.open(this.tender.po_url, '_blank');
    }
  }

  closePdf() {
    this.showPdfViewer = false;
    this.pdfSafeUrl = null;
  }

  async showAlert(header: string, message: string) {
    const alert = await this.alertCtrl.create({ header, message, buttons: ['OK'] });
    await alert.present();
  }
}
