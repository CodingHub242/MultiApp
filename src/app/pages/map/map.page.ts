import { Component, OnInit } from '@angular/core';
import { CommonModule } from '@angular/common';
import { IonicModule } from '@ionic/angular';
import { ApiService } from '../../services/api.service';
import { RouterLink } from '@angular/router';

@Component({
  selector: 'app-map',
  templateUrl: './map.page.html',
  styleUrls: ['./map.page.scss'],
  standalone: true,
  imports: [CommonModule, IonicModule,RouterLink]
})
export class MapPage implements OnInit {
  places: any[] = [];
  userLocation: any = null;
  isLoading = true;

  constructor(private api: ApiService) {}

  ngOnInit() {
    this.loadNearbyPlaces();
    this.getUserLocation();
  }

  loadNearbyPlaces() {
    this.isLoading = true;
    if (this.userLocation) {
      this.api.getNearbyPlaces(this.userLocation.lat, this.userLocation.lng).subscribe({
        next: (response) => {
          this.places = response.data || response;
          this.isLoading = false;
        },
        error: () => {
          this.isLoading = false;
        }
      });
    } else {
      this.api.getPlaces().subscribe({
        next: (response) => {
          this.places = response.data || response;
          this.isLoading = false;
        },
        error: () => {
          this.isLoading = false;
        }
      });
    }
  }

  getUserLocation() {
    if (navigator.geolocation) {
      navigator.geolocation.getCurrentPosition(
        (position) => {
          this.userLocation = {
            lat: position.coords.latitude,
            lng: position.coords.longitude
          };
          this.loadNearbyPlaces();
        },
        () => {
          console.log('Location access denied');
        }
      );
    }
  }

  getCategoryIcon(category: string): string {
    switch (category) {
      case 'tourist': return 'location';
      case 'restaurant': return 'restaurant';
      case 'shop': return 'storefront';
      default: return 'place';
    }
  }

  getCategoryColor(category: string): string {
    switch (category) {
      case 'tourist': return 'var(--ion-color-primary)';
      case 'restaurant': return 'var(--ion-color-warning)';
      case 'shop': return 'var(--ion-color-success)';
      default: return 'var(--ion-color-medium)';
    }
  }
}
