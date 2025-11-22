import { Injectable } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { environment } from '../../environments/environment';

@Injectable({ providedIn: 'root' })
export class ApiService {
  private base = environment.API_URL;

  constructor(private http: HttpClient) {}

  // Obtener todos los partidos (filtraremos en frontend)
  getMatches() {
    return this.http.get<any[]>(`${this.base}/api/matches`);
  }
  // Obtener tabla de clasificación
  getStandings() {
    return this.http.get<any[]>(`${this.base}/api/standings`);
  }

  // Reportar resultado de un partido
  reportResult(id: number, payload: { home_score: number; away_score: number }) {
    return this.http.post(`${this.base}/api/matches/${id}/result`, payload);
  }
}
