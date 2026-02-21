import { Component, OnInit } from '@angular/core';
import { CommonModule } from '@angular/common';
import { IonicModule, NavController } from '@ionic/angular';
import { Router } from '@angular/router';
import { AuthService } from '../../services/auth.service';

@Component({
  selector: 'app-home',
  templateUrl: './home.page.html',
  styleUrls: ['./home.page.scss'],
  standalone: true,
  imports: [CommonModule, IonicModule]
})
export class HomePage implements OnInit {
  isAuthenticated = false;

  categories = [
    {
      title: 'Shops & Tourism',
      subtitle: 'Discover amazing places',
      icon: 'storefront',
      color: 'primary',
      route: '/places'
    },
    {
      title: 'Construction & Decoration',
      subtitle: 'Find design companies',
      icon: 'construct',
      color: 'secondary',
      route: '/companies'
    },
    {
      title: 'Handymen',
      subtitle: 'Book skilled workers',
      icon: 'build',
      color: 'warning',
      route: '/handymen'
    },
    {
      title: 'Sales',
      subtitle: 'Buy & sell items',
      icon: 'cart',
      color: 'success',
      route: '/products'
    },
    {
      title: 'Events',
      subtitle: 'Get tickets with discounts',
      icon: 'ticket',
      color: 'danger',
      route: '/events'
    },
    {
      title: 'Explore Map',
      subtitle: 'Navigate & earn rewards',
      icon: 'map',
      color: 'tertiary',
      route: '/map'
    }
  ];

  constructor(
    private router: Router,
    private authService: AuthService
  ) {}

  ngOnInit() {
    this.authService.loadStoredAuth();
    this.authService.isAuthenticated$.subscribe(isAuth => {
      this.isAuthenticated = isAuth;
    });
  }

  navigateTo(route: string) {
    this.router.navigate([route]);
  }

  goToProfile() {
    this.router.navigate(['/profile']);
  }

  logout() {
    this.authService.logout();
  }
}
