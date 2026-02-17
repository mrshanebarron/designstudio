<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    public function index()
    {
        $featured = [
            ['slug' => 'harlow-residence', 'title' => 'Harlow Residence', 'category' => 'Residential', 'location' => 'Toorak, Melbourne', 'year' => '2025'],
            ['slug' => 'acre-restaurant', 'title' => 'Acre Restaurant', 'category' => 'Hospitality', 'location' => 'Fitzroy, Melbourne', 'year' => '2025'],
            ['slug' => 'aether-workspace', 'title' => 'Aether Workspace', 'category' => 'Commercial', 'location' => 'Richmond, Melbourne', 'year' => '2024'],
        ];
        $stats = ['Projects Completed' => '86', 'Design Awards' => '12', 'Years of Practice' => '14', 'Team Members' => '18'];
        $services = [
            ['name' => 'Architecture', 'desc' => 'Ground-up residential and commercial design'],
            ['name' => 'Interior Design', 'desc' => 'Spaces that feel as good as they look'],
            ['name' => 'Brand Environments', 'desc' => 'Retail and hospitality that tells your story'],
        ];
        return view('pages.home', compact('featured', 'stats', 'services'));
    }

    public function about()
    {
        $team = [
            ['name' => 'Liam Chen', 'role' => 'Founding Director', 'initials' => 'LC'],
            ['name' => 'Sophie Ward', 'role' => 'Design Director', 'initials' => 'SW'],
            ['name' => 'Marcus Obi', 'role' => 'Senior Architect', 'initials' => 'MO'],
            ['name' => 'Priya Nair', 'role' => 'Interior Lead', 'initials' => 'PN'],
        ];
        $awards = [
            ['year' => '2025', 'name' => 'Australian Interior Design Award — Residential', 'project' => 'Harlow Residence'],
            ['year' => '2024', 'name' => 'Victorian Architecture Medal — Commercial', 'project' => 'Aether Workspace'],
            ['year' => '2024', 'name' => 'Dezeen Emerging Studio of the Year', 'project' => 'Studio'],
            ['year' => '2023', 'name' => 'Houses Awards — House in a Heritage Context', 'project' => 'Elm Street House'],
        ];
        return view('pages.about', compact('team', 'awards'));
    }

    public function services()
    {
        $services = [
            ['name' => 'Architecture', 'desc' => 'From concept to completion, we design buildings that respond to site, climate, and the way people actually live. Our residential work ranges from heritage renovations to new contemporary homes. Commercial projects include offices, mixed-use, and multi-residential.', 'includes' => ['Concept design & feasibility', 'Planning & permit documentation', 'Construction documentation', 'Contract administration', 'Heritage consultation']],
            ['name' => 'Interior Design', 'desc' => 'We design interiors as integrated spaces — not decoration applied after the fact. Materiality, light, and proportion are considered from day one. Our interiors work spans residential, hospitality, and workspace environments.', 'includes' => ['Spatial planning', 'Material & finish selection', 'Custom joinery design', 'Furniture specification', 'Lighting design']],
            ['name' => 'Brand Environments', 'desc' => 'For retail, hospitality, and experience-driven brands, we create physical spaces that embody your identity. Every surface, texture, and sightline is designed to communicate something specific about who you are.', 'includes' => ['Brand space strategy', 'Concept & schematic design', 'Fixture & fitout design', 'Signage & wayfinding', 'Rollout documentation']],
            ['name' => 'Strategy & Consulting', 'desc' => 'Not every engagement requires a full design service. We offer strategic consulting for developers, property owners, and businesses who need design thinking applied to a specific challenge — feasibility studies, space audits, design reviews.', 'includes' => ['Feasibility studies', 'Space planning audits', 'Design review & critique', 'Sustainability strategy', 'Client-side project management']],
        ];
        return view('pages.services', compact('services'));
    }

    public function contact()
    {
        return view('pages.contact');
    }
}
