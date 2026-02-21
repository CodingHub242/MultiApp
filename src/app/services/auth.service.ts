import { Injectable } from '@angular/core';
import { BehaviorSubject, Observable } from 'rxjs';
import { ApiService } from './api.service';

@Injectable({
  providedIn: 'root'
})
export class AuthService {
  private userSubject = new BehaviorSubject<any>(null);
  private tokenSubject = new BehaviorSubject<string | null>(null);
  private isAuthenticatedSubject = new BehaviorSubject<boolean>(false);

  user$ = this.userSubject.asObservable();
  isAuthenticated$ = this.isAuthenticatedSubject.asObservable();

  constructor(private api: ApiService) {}

  async login(email: string, password: string): Promise<any> {
    try {
      const response: any = await this.api.login({ email, password }).toPromise();
      if (response) {
        localStorage.setItem('auth_token', response.token);
        localStorage.setItem('auth_user', JSON.stringify(response.user));
        this.tokenSubject.next(response.token);
        this.userSubject.next(response.user);
        this.isAuthenticatedSubject.next(true);
        return response;
      }
    } catch (error: any) {
      throw error.error?.message || 'Login failed';
    }
  }

  async register(data: any): Promise<any> {
    try {
      const response: any = await this.api.register(data).toPromise();
      if (response) {
        localStorage.setItem('auth_token', response.token);
        localStorage.setItem('auth_user', JSON.stringify(response.user));
        this.tokenSubject.next(response.token);
        this.userSubject.next(response.user);
        this.isAuthenticatedSubject.next(true);
        return response;
      }
    } catch (error: any) {
      throw error.error?.message || 'Registration failed';
    }
  }

  async logout(): Promise<void> {
    try {
      await this.api.logout().toPromise();
    } catch (error) {
      // Continue with logout even if API call fails
    }
    
    localStorage.removeItem('auth_token');
    localStorage.removeItem('auth_user');
    this.tokenSubject.next(null);
    this.userSubject.next(null);
    this.isAuthenticatedSubject.next(false);
  }

  getToken(): string | null {
    return localStorage.getItem('auth_token');
  }

  async refreshUser(): Promise<void> {
    try {
      const response: any = await this.api.getUser().toPromise();
      if (response) {
        localStorage.setItem('auth_user', JSON.stringify(response));
        this.userSubject.next(response);
      }
    } catch (error) {
      this.logout();
    }
  }

  getUser(): any {
    const userStr = localStorage.getItem('auth_user');
    return userStr ? JSON.parse(userStr) : null;
  }

  isAuthenticated(): boolean {
    return !!this.getToken();
  }

  loadStoredAuth(): void {
    const token = localStorage.getItem('auth_token');
    const userStr = localStorage.getItem('auth_user');
    
    if (token && userStr) {
      const user = JSON.parse(userStr);
      this.tokenSubject.next(token);
      this.userSubject.next(user);
      this.isAuthenticatedSubject.next(true);
    }
  }

  async updateProfile(data: any): Promise<any> {
    const response: any = await this.api.updateProfile(data).toPromise();
    if (response) {
      localStorage.setItem('auth_user', JSON.stringify(response.user));
      this.userSubject.next(response.user);
    }
    return response;
  }
}
