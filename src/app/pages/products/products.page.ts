import { Component, OnInit } from '@angular/core';
import { CommonModule } from '@angular/common';
import { IonicModule } from '@ionic/angular';
import { Router } from '@angular/router';
import { ApiService } from '../../services/api.service';

@Component({
  selector: 'app-products',
  templateUrl: './products.page.html',
  styleUrls: ['./products.page.scss'],
  standalone: true,
  imports: [CommonModule, IonicModule]
})
export class ProductsPage implements OnInit {
  products: any[] = [];
  isLoading = true;

  constructor(
    private api: ApiService,
    private router: Router
  ) {}

  ngOnInit() {
    this.loadProducts();
  }

  loadProducts() {
    this.isLoading = true;
    this.api.getProducts().subscribe({
      next: (response) => {
        this.products = response.data || response;
        this.isLoading = false;
      },
      error: () => {
        this.isLoading = false;
      }
    });
  }

  viewProduct(id: number) {
    this.router.navigate(['/products', id]);
  }

  sellProduct() {
    this.router.navigate(['/products/sell']);
  }
}
