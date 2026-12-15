<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Data\PortfolioData;
use Tests\TestCase;

class PortfolioRoutesTest extends TestCase
{
    public function test_home_page_renders_unfolding_green_paper_hero_and_sections(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Nabillah Indah Tsuraya');
        $response->assertSee('heroPaperFolio');
        $response->assertSee('paper-theme-green');
        $response->assertSee('Fold Sheet');
        $response->assertSee('Capabilities');
        $response->assertSee('The Approach');
        $response->assertSee('/works/ecommerce-performance-dashboard', false);
        $response->assertSee('/works/mindbalance', false);
    }

    public function test_profile_page_renders_cv_columns_certificates_and_inquiry_form(): void
    {
        $response = $this->get('/profile');

        $response->assertOk();
        $response->assertSee('Universitas Darma Persada');
        $response->assertSee('53XE1GRDKZRN');
        $response->assertSee('Project Inquiry');
        $response->assertSee('Send Request');
    }

    public function test_profile_inquiry_submission_validates_and_redirects_with_feedback(): void
    {
        $response = $this->post('/profile/inquiry', [
            'first_name' => 'Alya',
            'last_name' => 'Pratama',
            'email' => 'alya@example.com',
            'phone' => '+628123456789',
            'project_type' => 'Data Science & Dashboard Collaboration',
        ]);

        $response->assertRedirect('/profile#inquiry');
        $response->assertSessionHas('inquiry_success');
    }

    public function test_works_index_and_category_filters_render_expected_projects(): void
    {
        $this->get('/works')
            ->assertOk()
            ->assertSee('E-Commerce Performance Dashboard')
            ->assertSee('MindBalance')
            ->assertSee('Street &amp; Urban Transit', false)
            ->assertSee('Documentary, Graduation &amp; Wedding', false)
            ->assertSee('Visual Identity &amp; Editorial Graphics', false);

        $this->get('/works?category=data-science')
            ->assertOk()
            ->assertSee('E-Commerce Performance Dashboard')
            ->assertSee('MindBalance')
            ->assertDontSee('/works/street-urban-transit', false);

        $this->get('/works?category=photography')
            ->assertOk()
            ->assertSee('Street &amp; Urban Transit', false)
            ->assertDontSee('/works/ecommerce-performance-dashboard', false);

        $this->get('/works?category=graphic-design')
            ->assertOk()
            ->assertSee('Visual Identity &amp; Editorial Graphics', false)
            ->assertDontSee('/works/mindbalance', false);
    }

    public function test_every_work_detail_page_renders_and_unknown_slug_returns_404(): void
    {
        foreach (PortfolioData::works() as $work) {
            $this->get('/works/' . $work['slug'])
                ->assertOk()
                ->assertSee($work['title'])
                ->assertSee('editorialLightbox');
        }

        $this->get('/works/non-existent-project')->assertNotFound();
    }
}
