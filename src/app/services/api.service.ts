import { Injectable } from '@angular/core';
import { HttpClient, HttpParams } from '@angular/common/http';
import { Observable } from 'rxjs';
import { environment } from '../../environments/environment'

@Injectable({
  providedIn: 'root'
})
export class ApiService {
  private baseUrl = environment.apiUrl;

  constructor(private http: HttpClient) {}

  // Auth
  register(data: any): Observable<any> {
    return this.http.post(`${this.baseUrl}/auth/register`, data);
  }

  login(data: any): Observable<any> {
    return this.http.post(`${this.baseUrl}/auth/login`, data);
  }

  logout(): Observable<any> {
    return this.http.post(`${this.baseUrl}/auth/logout`, {});
  }

  getUser(): Observable<any> {
    return this.http.get(`${this.baseUrl}/auth/user`);
  }

  updateProfile(data: any): Observable<any> {
    return this.http.put(`${this.baseUrl}/auth/profile`, data);
  }

  // Places
  getPlaces(params?: any): Observable<any> {
    let httpParams = new HttpParams();
    if (params) {
      Object.keys(params).forEach(key => {
        if (params[key]) {
          httpParams = httpParams.set(key, params[key]);
        }
      });
    }
    return this.http.get(`${this.baseUrl}/places`, { params: httpParams });
  }

  getPlace(id: number): Observable<any> {
    return this.http.get(`${this.baseUrl}/places/${id}`);
  }

  searchPlaces(query: string): Observable<any> {
    return this.http.get(`${this.baseUrl}/places/search`, { params: { query } });
  }

  getNearbyPlaces(lat: number, lng: number, radius?: number): Observable<any> {
    let params: any = { latitude: lat.toString(), longitude: lng.toString() };
    if (radius) params['radius'] = radius.toString();
    return this.http.get(`${this.baseUrl}/places/nearby`, { params });
  }

  getAiSuggestions(params?: any): Observable<any> {
    return this.http.get(`${this.baseUrl}/places/ai-suggestions`, { params });
  }

  addFavorite(placeId: number): Observable<any> {
    return this.http.post(`${this.baseUrl}/places/favorites`, { place_id: placeId });
  }

  removeFavorite(placeId: number): Observable<any> {
    return this.http.delete(`${this.baseUrl}/places/favorites/${placeId}`);
  }

  getFavorites(): Observable<any> {
    return this.http.get(`${this.baseUrl}/places/favorites`);
  }

  // Companies
  getCompanies(params?: any): Observable<any> {
    let httpParams = new HttpParams();
    if (params) {
      Object.keys(params).forEach(key => {
        if (params[key]) {
          httpParams = httpParams.set(key, params[key]);
        }
      });
    }
    return this.http.get(`${this.baseUrl}/companies`, { params: httpParams });
  }

  getCompany(id: number): Observable<any> {
    return this.http.get(`${this.baseUrl}/companies/${id}`);
  }

  searchCompanies(query: string): Observable<any> {
    return this.http.get(`${this.baseUrl}/companies/search`, { params: { query } });
  }

  createCompany(data: any): Observable<any> {
    return this.http.post(`${this.baseUrl}/companies`, data);
  }

  // Handymen
  getHandymen(params?: any): Observable<any> {
    let httpParams = new HttpParams();
    if (params) {
      Object.keys(params).forEach(key => {
        if (params[key]) {
          httpParams = httpParams.set(key, params[key]);
        }
      });
    }
    return this.http.get(`${this.baseUrl}/handymen`, { params: httpParams });
  }

  getHandyman(id: number): Observable<any> {
    return this.http.get(`${this.baseUrl}/handymen/${id}`);
  }

  getHandymanCategories(): Observable<any> {
    return this.http.get(`${this.baseUrl}/handymen/categories`);
  }

  applyAsHandyman(data: any): Observable<any> {
    const formData = new FormData();
    Object.keys(data).forEach(key => {
      if (data[key] instanceof File) {
        formData.append(key, data[key]);
      } else if (Array.isArray(data[key])) {
        formData.append(key, JSON.stringify(data[key]));
      } else {
        formData.append(key, data[key]);
      }
    });
    return this.http.post(`${this.baseUrl}/handymen/apply`, formData);
  }

  getHandymanApplicationStatus(): Observable<any> {
    return this.http.get(`${this.baseUrl}/handymen/apply/status`);
  }

  addHandymanReview(id: number, data: any): Observable<any> {
    return this.http.post(`${this.baseUrl}/handymen/${id}/review`, data);
  }

  // Products
  getProducts(params?: any): Observable<any> {
    let httpParams = new HttpParams();
    if (params) {
      Object.keys(params).forEach(key => {
        if (params[key]) {
          httpParams = httpParams.set(key, params[key]);
        }
      });
    }
    return this.http.get(`${this.baseUrl}/products`, { params: httpParams });
  }

  getProduct(id: number): Observable<any> {
    return this.http.get(`${this.baseUrl}/products/${id}`);
  }

  createProduct(data: any): Observable<any> {
    const formData = new FormData();
    Object.keys(data).forEach(key => {
      if (data[key] instanceof File) {
        formData.append(key, data[key]);
      } else if (Array.isArray(data[key])) {
        formData.append(key, JSON.stringify(data[key]));
      } else {
        formData.append(key, data[key]);
      }
    });
    return this.http.post(`${this.baseUrl}/products`, formData);
  }

  getMyListings(): Observable<any> {
    return this.http.get(`${this.baseUrl}/products/my-listings`);
  }

  // Events
  getEvents(params?: any): Observable<any> {
    let httpParams = new HttpParams();
    if (params) {
      Object.keys(params).forEach(key => {
        if (params[key]) {
          httpParams = httpParams.set(key, params[key]);
        }
      });
    }
    return this.http.get(`${this.baseUrl}/events`, { params: httpParams });
  }

  getEvent(id: number): Observable<any> {
    return this.http.get(`${this.baseUrl}/events/${id}`);
  }

  getDiscountEvents(): Observable<any> {
    return this.http.get(`${this.baseUrl}/events/discounts`);
  }

  createEvent(data: any): Observable<any> {
    return this.http.post(`${this.baseUrl}/events`, data);
  }

  purchaseTickets(eventId: number, data: any): Observable<any> {
    return this.http.post(`${this.baseUrl}/events/${eventId}/purchase`, data);
  }

  // Tickets
  getMyTickets(): Observable<any> {
    return this.http.get(`${this.baseUrl}/my-tickets`);
  }

  getTicket(id: number): Observable<any> {
    return this.http.get(`${this.baseUrl}/my-tickets/${id}`);
  }

  // Location
  recordVisit(placeId: number, lat: number, lng: number): Observable<any> {
    return this.http.post(`${this.baseUrl}/location/visit`, {
      place_id: placeId,
      latitude: lat,
      longitude: lng
    });
  }

  verifyVisit(placeId: number, lat: number, lng: number): Observable<any> {
    return this.http.post(`${this.baseUrl}/location/verify-visit`, {
      place_id: placeId,
      latitude: lat,
      longitude: lng
    });
  }

  getLocationHistory(): Observable<any> {
    return this.http.get(`${this.baseUrl}/location/history`);
  }

  getLocationRewards(): Observable<any> {
    return this.http.get(`${this.baseUrl}/location/rewards`);
  }

  // Orders
  getOrders(): Observable<any> {
    return this.http.get(`${this.baseUrl}/orders`);
  }

  createOrder(data: any): Observable<any> {
    return this.http.post(`${this.baseUrl}/orders`, data);
  }

  getOrder(id: number): Observable<any> {
    return this.http.get(`${this.baseUrl}/orders/${id}`);
  }

  updateOrderStatus(id: number, status: string): Observable<any> {
    return this.http.put(`${this.baseUrl}/orders/${id}/status`, { status });
  }
}
