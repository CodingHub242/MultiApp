import { Component } from '@angular/core';
import { CommonModule } from '@angular/common';
import { IonicModule } from '@ionic/angular';
import { ActivatedRoute } from '@angular/router';

@Component({
  selector: 'app-company-details',
  templateUrl: './company-details.page.html',
  styleUrls: ['./company-details.page.scss'],
  standalone: true,
  imports: [CommonModule, IonicModule]
})
export class CompanyDetailsPage {
  company: any;

  constructor(private route: ActivatedRoute) {}
}
