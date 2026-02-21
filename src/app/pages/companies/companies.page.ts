import { Component, OnInit } from '@angular/core';
import { CommonModule } from '@angular/common';
import { IonicModule } from '@ionic/angular';
import { Router } from '@angular/router';
import { ApiService } from '../../services/api.service';

@Component({
  selector: 'app-companies',
  templateUrl: './companies.page.html',
  styleUrls: ['./companies.page.scss'],
  standalone: true,
  imports: [CommonModule, IonicModule]
})
export class CompaniesPage implements OnInit {
  companies: any[] = [];
  isLoading = true;

  constructor(
    private api: ApiService,
    private router: Router
  ) {}

  ngOnInit() {
    this.loadCompanies();
  }

  loadCompanies() {
    this.isLoading = true;
    this.api.getCompanies({ verified: true }).subscribe({
      next: (response) => {
        this.companies = response.data || response;
        this.isLoading = false;
      },
      error: () => {
        this.isLoading = false;
      }
    });
  }

  viewCompany(id: number) {
    this.router.navigate(['/companies', id]);
  }
}
