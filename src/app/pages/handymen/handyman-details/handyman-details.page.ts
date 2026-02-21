import { Component } from '@angular/core';
import { CommonModule } from '@angular/common';
import { IonicModule } from '@ionic/angular';
import { ActivatedRoute } from '@angular/router';

@Component({
  selector: 'app-handyman-details',
  templateUrl: './handyman-details.page.html',
  styleUrls: ['./handyman-details.page.scss'],
  standalone: true,
  imports: [CommonModule, IonicModule]
})
export class HandymanDetailsPage {
  constructor(private route: ActivatedRoute) {}
}
