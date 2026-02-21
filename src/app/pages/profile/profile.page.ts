import { Component, OnInit } from '@angular/core';
import { CommonModule } from '@angular/common';
import { IonicModule, NavController } from '@ionic/angular';
import { Router } from '@angular/router';
import { AuthService } from '../../services/auth.service';
import { ApiService } from '../../services/api.service';

@Component({
  selector: 'app-profile',
  templateUrl: './profile.page.html',
  styleUrls: ['./profile.page.scss'],
  standalone: true,
  imports: [CommonModule, IonicModule]
})
export class ProfilePage implements OnInit {
  user: any = null;
  rewards: any = null;
  isLoading = true;

  menuItems = [
    { title: 'My Tickets', icon: 'ticket', route: '/tickets' },
    { title: 'My Orders', icon: 'cart', route: '/orders' },
    { title: 'Favorites', icon: 'heart', route: '/favorites' },
  ];

  constructor(
    private authService: AuthService,
    private api: ApiService,
    private router: Router,
    private navController: NavController
  ) {}

  ngOnInit() {
    this.loadUser();
  }

  loadUser() {
    this.user = this.authService.getUser();
    if (this.user) {
      this.loadRewards();
    }
    this.isLoading = false;
  }

  loadRewards() {
    this.api.getLocationRewards().subscribe({
      next: (response) => {
        this.rewards = response;
      },
      error: () => {}
    });
  }

  navigateTo(route: string) {
    this.router.navigate([route]);
  }

  logout() {
    this.authService.logout();
    this.router.navigate(['/home']);
  }
}
