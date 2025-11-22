import { Component, OnInit } from '@angular/core';
import { CommonModule } from '@angular/common';
import { ApiService } from '../../services/api';

@Component({
  selector: 'app-standings',
  standalone: true,
  imports: [CommonModule],
  templateUrl: './standings.html',
  styleUrls: ['./standings.scss']
})
export class StandingsComponent implements OnInit {
  standings: any[] = [];

  constructor(private api: ApiService) {}

  ngOnInit() {
    this.api.getStandings().subscribe((res) => (this.standings = res));
  }
}
