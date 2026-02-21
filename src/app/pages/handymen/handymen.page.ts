import { Component, OnInit } from '@angular/core';
import { CommonModule } from '@angular/common';
import { IonicModule } from '@ionic/angular';
import { Router } from '@angular/router';
import { ApiService } from '../../services/api.service';

@Component({
  selector: 'app-handymen',
  templateUrl: './handymen.page.html',
  styleUrls: ['./handymen.page.scss'],
  standalone: true,
  imports: [CommonModule, IonicModule]
})
export class HandymenPage implements OnInit {
  handymen: any[] = [];
  isLoading = true;
  categories: any[] = [];
  selectedCategory = '';

  constructor(
    private api: ApiService,
    private router: Router
  ) {}

  ngOnInit() {
    this.loadCategories();
    this.loadHandymen();
  }

  loadCategories() {
    this.api.getHandymanCategories().subscribe({
      next: (response) => {
        this.categories = Object.entries(response).map(([key, value]) => ({ key, value }));
      }
    });
  }

  loadHandymen() {
    this.isLoading = true;
    const params = this.selectedCategory ? { category: this.selectedCategory } : {};
    this.api.getHandymen(params).subscribe({
      next: (response) => {
        this.handymen = response.data || response;
        this.isLoading = false;
      },
      error: () => {
        this.isLoading = false;
      }
    });
  }

  filterByCategory(category: string) {
    this.selectedCategory = category;
    this.loadHandymen();
  }

  viewHandyman(id: number) {
    this.router.navigate(['/handymen', id]);
  }

  applyAsHandyman() {
    this.router.navigate(['/handymen/apply']);
  }
}
