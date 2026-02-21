import { Component, OnInit } from '@angular/core';
import { CommonModule } from '@angular/common';
import { IonicModule } from '@ionic/angular';
import { FormsModule } from '@angular/forms';
import { Router } from '@angular/router';
import { ApiService } from '../../services/api.service';

@Component({
  selector: 'app-places',
  templateUrl: './places.page.html',
  styleUrls: ['./places.page.scss'],
  standalone: true,
  imports: [CommonModule, IonicModule, FormsModule]
})
export class PlacesPage implements OnInit {
  places: any[] = [];
  filteredPlaces: any[] = [];
  isLoading = true;
  selectedCategory = 'all';
  searchQuery = '';

  categories = [
    { value: 'all', label: 'All' },
    { value: 'tourist', label: 'Tourist' },
    { value: 'restaurant', label: 'Restaurants' },
    { value: 'shop', label: 'Shops' }
  ];

  constructor(
    private api: ApiService,
    private router: Router
  ) {}

  ngOnInit() {
    this.loadPlaces();
  }

  loadPlaces() {
    this.isLoading = true;
    this.api.getPlaces().subscribe({
      next: (response) => {
        this.places = response.data || response;
        this.filteredPlaces = this.places;
        this.isLoading = false;
      },
      error: () => {
        this.isLoading = false;
      }
    });
  }

  filterByCategory(category: string) {
    this.selectedCategory = category;
    if (category === 'all') {
      this.filteredPlaces = this.places;
    } else {
      this.filteredPlaces = this.places.filter(p => p.category === category);
    }
  }

  search() {
    if (!this.searchQuery) {
      this.filteredPlaces = this.places;
      return;
    }
    const query = this.searchQuery.toLowerCase();
    this.filteredPlaces = this.places.filter(p => 
      p.name.toLowerCase().includes(query) || 
      p.description?.toLowerCase().includes(query)
    );
  }

  viewPlace(id: number) {
    this.router.navigate(['/places', id]);
  }

  getPriceRange(range: number): string {
    return '₵'.repeat(range);
  }

  getCategoryIcon(category: string): string {
    switch (category) {
      case 'tourist': return 'location';
      case 'restaurant': return 'restaurant';
      case 'shop': return 'storefront';
      default: return 'place';
    }
  }
}
