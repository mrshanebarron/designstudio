<?php

namespace App\Http\Controllers;

class BlogController extends Controller
{
    private function allPosts()
    {
        return [
            ['slug' => 'materiality-in-practice', 'title' => 'Materiality in Practice: Why We Start With Touch', 'excerpt' => 'Before a single line is drawn, we build a material palette. Here\'s why physical samples matter more than mood boards.', 'category' => 'Process', 'date' => 'Feb 10, 2026', 'read' => '5 min', 'body' => 'Every FORM project begins the same way: not with a sketch, but with a table full of material samples. Timber, stone, metal, textile — we lay them out, hold them, feel their weight. A mood board tells you what something looks like. A material sample tells you what it feels like to be in a room. The Harlow Residence started with a piece of rammed earth from a regional supplier. That sample became the centrepiece of the entire interior palette — warm ochres, raw textures, a sense of ground.'],
            ['slug' => 'designing-for-australian-light', 'title' => 'Designing for Australian Light', 'excerpt' => 'The quality of light in Melbourne is unique — dramatic, shifting, and deeply influential on how spaces feel throughout the day.', 'category' => 'Thinking', 'date' => 'Jan 22, 2026', 'read' => '4 min', 'body' => 'Melbourne light is not LA light. It\'s not Scandinavian light. It shifts dramatically across seasons and even within a single day — from flat and grey to sharp and golden in the space of an hour. We design for this variability. South-facing rooms get warm materials to compensate. North-facing rooms get restraint. Windows are placed not just for views but for the quality of light they admit at specific times of day. The Elm Street House was designed almost entirely around a single northern shaft of afternoon light.'],
            ['slug' => 'hospitality-design-trust', 'title' => 'Why Hospitality Design Is Really About Trust', 'excerpt' => 'A restaurant isn\'t a dining room. It\'s a system of signals that tell you everything before the menu arrives.', 'category' => 'Hospitality', 'date' => 'Dec 15, 2025', 'read' => '6 min', 'body' => 'When you walk into Acre for the first time, you know exactly what kind of meal you\'re about to have — before you sit down, before you see a menu. The raw brick says honest. The communal table says shared. The open kitchen says nothing to hide. These aren\'t aesthetic choices. They\'re trust signals. Hospitality design is the art of making people feel comfortable spending money on an experience they haven\'t had yet. Every material, every sightline, every piece of furniture is either building or eroding trust.'],
        ];
    }

    public function index()
    {
        $posts = $this->allPosts();
        return view('blog.index', compact('posts'));
    }

    public function show($slug)
    {
        $posts = $this->allPosts();
        $post = collect($posts)->firstWhere('slug', $slug) ?? $posts[0];
        $related = collect($posts)->where('slug', '!=', $post['slug'])->take(2)->values()->all();
        return view('blog.show', compact('post', 'related'));
    }
}
