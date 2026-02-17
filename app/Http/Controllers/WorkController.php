<?php

namespace App\Http\Controllers;

class WorkController extends Controller
{
    private function allProjects()
    {
        return [
            ['slug' => 'harlow-residence', 'title' => 'Harlow Residence', 'category' => 'Residential', 'location' => 'Toorak, Melbourne', 'year' => '2025', 'area' => '420 m²', 'desc' => 'A ground-up family home that mediates between the grandeur of its Toorak streetscape and the informality of contemporary Australian living. The double-height entry gives way to a series of interconnected living spaces that open to a northern courtyard garden.', 'scope' => 'Architecture, Interior Design, Landscape Collaboration', 'highlights' => ['Double-height timber-lined entry hall', 'Rammed earth feature wall in living pavilion', 'Cantilevered first floor over glass link', 'Integrated art lighting by Ambience', 'Winner — 2025 AIDA Residential Award']],
            ['slug' => 'acre-restaurant', 'title' => 'Acre Restaurant', 'category' => 'Hospitality', 'location' => 'Fitzroy, Melbourne', 'year' => '2025', 'area' => '280 m²', 'desc' => 'A paddock-to-plate restaurant housed in a converted Fitzroy warehouse. The design preserves the raw industrial shell while introducing warm, agrarian materiality — reclaimed timber, hand-formed clay tiles, and oxidised steel planters.', 'scope' => 'Interior Design, Brand Environment', 'highlights' => ['Retained original bluestone walls and steel trusses', 'Custom 8-metre communal dining table in reclaimed hardwood', 'Open kitchen framed by hand-formed clay tile surround', 'Herb garden integrated into dining room planters', 'Shortlisted — 2025 Eat Drink Design Awards']],
            ['slug' => 'aether-workspace', 'title' => 'Aether Workspace', 'category' => 'Commercial', 'location' => 'Richmond, Melbourne', 'year' => '2024', 'area' => '1,200 m²', 'desc' => 'A tech company headquarters designed around the principle that the best work happens when people can choose how and where they focus. The space offers a gradient from deep-focus zones to collaborative hubs, connected by a central "street" with cafe and lounge.', 'scope' => 'Architecture, Interior Design', 'highlights' => ['Gradient from focus to collaboration across floor plate', 'Central "street" with barista station and lounge', 'Acoustic timber baffles in open-plan zones', 'Biophilic design with 200+ integrated plants', 'Winner — 2024 Victorian Architecture Medal']],
            ['slug' => 'elm-street-house', 'title' => 'Elm Street House', 'category' => 'Residential', 'location' => 'Windsor, Melbourne', 'year' => '2023', 'area' => '185 m²', 'desc' => 'A heritage cottage extended with a contemporary rear addition. The original Victorian facade is preserved and restored, while a zinc-clad volume behind opens to a landscaped rear garden. The junction between old and new is marked by a glass link that serves as entry.', 'scope' => 'Architecture, Heritage Consultation', 'highlights' => ['Restored Victorian facade with original lacework', 'Glass link entry connecting heritage and contemporary volumes', 'Zinc-clad rear addition with concealed rooftop terrace', 'Cross-ventilation strategy eliminates need for AC', 'Winner — 2023 Houses Awards, Heritage Context']],
            ['slug' => 'terra-clinic', 'title' => 'Terra Wellness Clinic', 'category' => 'Commercial', 'location' => 'South Yarra, Melbourne', 'year' => '2024', 'area' => '340 m²', 'desc' => 'A multi-practitioner wellness clinic designed to feel more like a retreat than a medical facility. Earth tones, indirect lighting, and natural materials create a calming environment from the moment of arrival.', 'scope' => 'Interior Design, Brand Environment', 'highlights' => ['Reception sculpted from single block of travertine', 'Treatment rooms with circadian lighting controls', 'Acoustic limewash walls throughout', 'Central courtyard with Japanese maple', 'Featured in Habitus Living, 2024']],
        ];
    }

    public function index()
    {
        $projects = $this->allProjects();
        $categories = ['Residential', 'Hospitality', 'Commercial'];
        return view('work.index', compact('projects', 'categories'));
    }

    public function show($slug)
    {
        $projects = $this->allProjects();
        $project = collect($projects)->firstWhere('slug', $slug) ?? $projects[0];
        $related = collect($projects)->where('slug', '!=', $project['slug'])->take(2)->values()->all();
        return view('work.show', compact('project', 'related'));
    }
}
