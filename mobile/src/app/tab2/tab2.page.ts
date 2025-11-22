import { Component, OnInit } from '@angular/core';
import { ActivatedRoute } from '@angular/router';
import { IonHeader, IonToolbar, IonTitle, IonContent, IonItem, IonLabel, IonInput, IonButton } from '@ionic/angular/standalone';
import { CommonModule } from '@angular/common';
import { FormsModule } from '@angular/forms';
import { ApiService } from '../services/api.service';
import { Router } from '@angular/router';

@Component({
  selector: 'app-tab2',
  templateUrl: 'tab2.page.html',
  styleUrls: ['tab2.page.scss'],
  standalone: true,
  imports: [IonHeader, IonToolbar, IonTitle, IonContent, IonItem, IonLabel, IonInput, IonButton, CommonModule, FormsModule],
})
export class Tab2Page implements OnInit {
  matchId!: number;
  match: any = null;
  home_score: number | null = null;
  away_score: number | null = null;
  loading = false;
  submitting = false;

  constructor(private route: ActivatedRoute, private api: ApiService, private router: Router) {}

  ngOnInit() {
    this.route.queryParams.subscribe(params => {
      this.matchId = +params['id'] || 0;
      if (this.matchId) {
        this.loadMatch(); // 🔹 Nuevo: carga el partido desde el backend
      }
    });
  }

  ionViewWillEnter() {
    // Si quieres recargar los datos del partido actual:
    this.route.queryParams.subscribe(params => {
      this.matchId = +params['id'] || 0;
      this.resetForm();
    });
  }

  loadMatch() {
    this.loading = true;
    this.api.getMatches().subscribe({
      next: (res) => {
        this.match = res.find(m => m.id === this.matchId) || null;
        this.loading = false;
      },
      error: (err) => {
        console.error('Error cargando partido', err);
        this.loading = false;
      }
    });
  }

  resetForm() {
    this.home_score = null;
    this.away_score = null;
    this.submitting = false;
  }

  submitResult() {
    if (this.home_score === null || this.away_score === null) return;
    this.submitting = true;
    this.api.reportResult(this.matchId, { home_score: this.home_score, away_score: this.away_score }).subscribe({
      next: () => {
        alert('Resultado guardado correctamente');
        this.router.navigate(['/tabs/tab1']);
        this.loadMatch(); // 🔹 Nuevo: refresca después de guardar
      },
      error: (err) => {
        console.error(err);
        alert('Error al enviar resultado');
        this.submitting = false;
      }
    });
  }
}
