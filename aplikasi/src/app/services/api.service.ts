import { Injectable } from '@angular/core';
import { HttpClient, HttpHeaders } from '@angular/common/http';
import { Observable } from 'rxjs';

@Injectable({
  providedIn: 'root'
})
export class ApiService {
  private apiUrl = 'http://127.0.0.1:8000/api';
  private token: string | null = null;

  constructor(private http: HttpClient) {
    this.token = localStorage.getItem('auth_token');
  }

  private getHeaders(): HttpHeaders {
    let headers = new HttpHeaders({ 'Content-Type': 'application/json', 'Accept': 'application/json' });
    if (this.token) {
      headers = headers.set('Authorization', `Bearer ${this.token}`);
    }
    return headers;
  }

  setToken(token: string) {
    this.token = token;
    localStorage.setItem('auth_token', token);
  }

  clearToken() {
    this.token = null;
    localStorage.removeItem('auth_token');
    localStorage.removeItem('user');
  }

  getUser() {
    const u = localStorage.getItem('user');
    return u ? JSON.parse(u) : null;
  }

  setUser(user: any) {
    localStorage.setItem('user', JSON.stringify(user));
  }

  // Auth
  register(data: any): Observable<any> {
    return this.http.post(`${this.apiUrl}/register`, data, { headers: this.getHeaders() });
  }

  login(data: any): Observable<any> {
    return this.http.post(`${this.apiUrl}/login`, data, { headers: this.getHeaders() });
  }

  logout(): Observable<any> {
    return this.http.post(`${this.apiUrl}/logout`, {}, { headers: this.getHeaders() });
  }

  // Tenders
  getTenders(): Observable<any> {
    return this.http.get(`${this.apiUrl}/tenders`, { headers: this.getHeaders() });
  }

  getTender(id: number): Observable<any> {
    return this.http.get(`${this.apiUrl}/tenders/${id}`, { headers: this.getHeaders() });
  }

  joinTender(id: number): Observable<any> {
    return this.http.post(`${this.apiUrl}/tenders/${id}/join`, {}, { headers: this.getHeaders() });
  }

  // Bidding
  submitBid(tenderId: number, amount: number, description: string): Observable<any> {
    return this.http.post(`${this.apiUrl}/tenders/${tenderId}/bids`, { bid_amount: amount, description: description }, { headers: this.getHeaders() });
  }

  // Vendor
  uploadDocument(formData: FormData): Observable<any> {
    let headers = new HttpHeaders({ 'Accept': 'application/json' });
    if (this.token) {
      headers = headers.set('Authorization', `Bearer ${this.token}`);
    }
    return this.http.post(`${this.apiUrl}/vendor/documents`, formData, { headers });
  }

  getMyDocuments(): Observable<any> {
    return this.http.get(`${this.apiUrl}/vendor/documents`, { headers: this.getHeaders() });
  }

  getProfile(): Observable<any> {
    return this.http.get(`${this.apiUrl}/user`, { headers: this.getHeaders() });
  }

  // Result
  getTenderResult(id: number): Observable<any> {
    return this.http.get(`${this.apiUrl}/tenders/${id}/result`, { headers: this.getHeaders() });
  }

  // Notifications
  getNotifications(): Observable<any> {
    return this.http.get(`${this.apiUrl}/notifications`, { headers: this.getHeaders() });
  }

  updateFcmToken(token: string): Observable<any> {
    return this.http.post(`${this.apiUrl}/notifications/token`, { fcm_token: token }, { headers: this.getHeaders() });
  }

  markNotificationAsRead(id: number): Observable<any> {
    return this.http.post(`${this.apiUrl}/notifications/${id}/read`, {}, { headers: this.getHeaders() });
  }

  updatePassword(data: any): Observable<any> {
    return this.http.post(`${this.apiUrl}/user/update-password`, data, { headers: this.getHeaders() });
  }

  forgotPassword(data: any): Observable<any> {
    return this.http.post(`${this.apiUrl}/forgot-password`, data, { headers: this.getHeaders() });
  }
}
