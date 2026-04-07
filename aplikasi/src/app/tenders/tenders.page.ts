import { Component, OnInit, OnDestroy } from '@angular/core';
import { ApiService } from '../services/api.service';
import { NavController } from '@ionic/angular';
import { interval, Subscription } from 'rxjs';

@Component({
  selector: 'app-tenders',
  templateUrl: './tenders.page.html',
  styleUrls: ['./tenders.page.scss'],
  standalone: false
})
export class TendersPage implements OnInit, OnDestroy {
  filterSegment = 'all';
  tenders: any[] = [];
  userName = '';
  totalEvents = 0;
  activeBids = 0;
  notifications: any[] = [];
  unreadNotifsCount = 0;
  showNotifModal = false;
  
  // Profile Meter
  profileCompleteness = 0;
  completenessColor = 'warning';
  
  // Timer
  private timerSubscription?: Subscription;

  constructor(
    private api: ApiService,
    private navCtrl: NavController
  ) { }

  ngOnInit() {
    const user = this.api.getUser();
    this.userName = user ? user.name : 'Vendor';
    this.loadTenders();
    this.loadNotifications();
    this.loadProfileData();
    this.startTimer();
  }

  ngOnDestroy() {
    if (this.timerSubscription) {
      this.timerSubscription.unsubscribe();
    }
  }

  loadProfileData() {
    const user = this.api.getUser();
    this.api.getMyDocuments().subscribe({
      next: (docs: any) => {
        this.calculateCompleteness(user, docs);
      }
    });
  }

  calculateCompleteness(user: any, docs: any[]) {
    let score = 0;
    if (user.name) score += 15;
    if (user.email) score += 15;
    if (user.contact) score += 5;
    if (user.address) score += 5;
    // Each uploaded document adds 20% (max 3 docs = 60%)
    if (docs && docs.length > 0) {
      score += Math.min(docs.length, 3) * 20;
    }
    
    this.profileCompleteness = Math.min(score, 100);
    if (this.profileCompleteness < 50) this.completenessColor = 'danger';
    else if (this.profileCompleteness < 90) this.completenessColor = 'warning';
    else this.completenessColor = 'success';
  }

  startTimer() {
    this.timerSubscription = interval(1000).subscribe(() => {
      this.updateTenderTimers();
    });
  }

  updateTenderTimers() {
    const now = new Date().getTime();
    this.tenders.forEach(t => {
      if (t.status === 'bidding' && t.end_date_raw) {
        const target = new Date(t.end_date_raw).getTime();
        const diff = target - now;
        
        if (diff > 0) {
          const h = Math.floor(diff / (1000 * 60 * 60));
          const m = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
          const s = Math.floor((diff % (1000 * 60)) / 1000);
          t.timeRemaining = `${this.pad(h)}:${this.pad(m)}:${this.pad(s)}`;
        } else {
          t.timeRemaining = 'EXPIRED';
        }
      }
    });
  }

  private pad(n: number) {
    return n < 10 ? '0' + n : n;
  }

  loadNotifications() {
    this.api.getNotifications().subscribe({
      next: (res: any) => {
        this.notifications = res.data;
        this.unreadNotifsCount = this.notifications.filter((n: any) => !n.is_read).length;
      },
      error: (err: any) => {
        console.error('Error loading notifications:', err);
      }
    });
  }

  loadTenders() {
    this.api.getTenders().subscribe({
      next: (res: any) => {
        this.tenders = res.map((t: any) => ({
          id: t.id,
          title: t.title,
          status: t.status,
          budget: t.budget || '-',
          endDate: t.bidding_end || t.end_date,
          end_date_raw: t.bidding_end || t.end_date,
          bidsCount: t.biddings_count || 0,
          timeRemaining: ''
        }));
        this.totalEvents = this.tenders.length;
        this.activeBids = this.tenders.filter(t => t.status === 'bidding').length;
        this.updateTenderTimers();
      },
      error: (err: any) => {
        console.error('Error loading tenders:', err);
      }
    });
  }

  get filteredTenders() {
    if (this.filterSegment === 'all') return this.tenders;
    return this.tenders.filter(t => t.status === this.filterSegment);
  }

  toggleNotif() {
    this.showNotifModal = !this.showNotifModal;
  }

  markAsRead(notif: any) {
    if (notif.is_read) return;
    this.api.markNotificationAsRead(notif.id).subscribe({
      next: () => {
        notif.is_read = true;
        this.unreadNotifsCount = Math.max(0, this.unreadNotifsCount - 1);
      }
    });
  }
}
