import { Component, OnInit } from '@angular/core';
import { CommonModule } from '@angular/common';
import { IonicModule } from '@ionic/angular';
import { Router } from '@angular/router';
import { ApiService } from '../../services/api.service';

@Component({
  selector: 'app-events',
  templateUrl: './events.page.html',
  styleUrls: ['./events.page.scss'],
  standalone: true,
  imports: [CommonModule, IonicModule]
})
export class EventsPage implements OnInit {
  events: any[] = [];
  isLoading = true;
  showDiscountsOnly = false;

  constructor(
    private api: ApiService,
    private router: Router
  ) {}

  ngOnInit() {
    this.loadEvents();
  }

  loadEvents() {
    this.isLoading = true;
    const source = this.showDiscountsOnly ? this.api.getDiscountEvents() : this.api.getEvents({ upcoming: true });
    source.subscribe({
      next: (response) => {
        this.events = response.data || response;
        this.isLoading = false;
      },
      error: () => {
        this.isLoading = false;
      }
    });
  }

  toggleDiscounts() {
    this.showDiscountsOnly = !this.showDiscountsOnly;
    this.loadEvents();
  }

  viewEvent(id: number) {
    this.router.navigate(['/events', id]);
  }

  getDiscountPercentage(ticketPrice: number, discountPrice: number): number {
    return Math.round(((ticketPrice - discountPrice) / ticketPrice) * 100);
  }
}
