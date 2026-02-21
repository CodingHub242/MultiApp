import { Component, OnInit } from '@angular/core';
import { CommonModule } from '@angular/common';
import { IonicModule } from '@ionic/angular';
import { ActivatedRoute, Router } from '@angular/router';
import { ApiService } from '../../../services/api.service';

@Component({
  selector: 'app-place-details',
  templateUrl: './place-details.page.html',
  styleUrls: ['./place-details.page.scss'],
  standalone: true,
  imports: [CommonModule, IonicModule]
})
export class PlaceDetailsPage implements OnInit {
  place: any;
  isLoading = true;

  constructor(
    private route: ActivatedRoute,
    private api: ApiService,
    private router: Router
  ) {}

  ngOnInit() {
    const id = this.route.snapshot.paramMap.get('id');
    if (id) {
      this.loadPlace(+id);
    }
  }

  loadPlace(id: number) {
    this.api.getPlace(id).subscribe({
      next: (response) => {
        this.place = response;
        this.isLoading = false;
      },
      error: () => {
        this.isLoading = false;
      }
    });
  }

  goToMap() {
    this.router.navigate(['/map'], { queryParams: { placeId: this.place.id } });
  }

  getPriceRange(range: number): string {
    return '₵'.repeat(range);
  }
}
