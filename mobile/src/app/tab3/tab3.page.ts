import { Component, OnInit } from '@angular/core';
import { IonHeader, IonToolbar, IonTitle, IonContent, IonList, IonItem, IonLabel } from '@ionic/angular/standalone';
import { CommonModule } from '@angular/common';
import { ApiService } from '../services/api.service';

@Component({
  selector: 'app-tab3',
  templateUrl: 'tab3.page.html',
  styleUrls: ['tab3.page.scss'],
  standalone: true,
  imports: [IonHeader, IonToolbar, IonTitle, IonContent, IonList, IonItem, IonLabel, CommonModule],
})
export class Tab3Page implements OnInit {
  standings: any[] = [];
  loading = true;

  constructor(private api: ApiService) {}

  ngOnInit() {
    this.loadStandings();
  }

  ionViewWillEnter() {
    this.loadStandings(); // 🔁 refresca cada vez que entras
  }

  loadStandings() {
    this.loading = true;
    this.api.getStandings().subscribe({
      next: (res) => {
        this.standings = res;
        this.loading = false;
      },
      error: (err) => {
        console.error('Error cargando clasificación', err);
        this.loading = false;
      },
    });
  }
}
