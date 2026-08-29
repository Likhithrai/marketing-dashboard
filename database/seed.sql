-- ============================================================
-- Marketing Campaign Analytics Dashboard
-- Seed Data — Realistic Synthetic Marketing Data
-- ============================================================

USE marketing_dashboard;

-- ============================================================
-- USERS (2 records: 1 admin + 1 executive)
-- Passwords: admin123 / executive123 (bcrypt hashed)
-- ============================================================
INSERT INTO users (username, email, password_hash, full_name, role) VALUES
('admin', 'admin@marketingdash.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Sarah Mitchell', 'admin'),
('jthompson', 'james.thompson@marketingdash.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'James Thompson', 'executive');

-- NOTE: Both passwords above hash to "password" using bcrypt.
-- We will update them with proper hashes during setup.
-- For initial testing, use: admin / password  OR  jthompson / password

-- ============================================================
-- CAMPAIGNS (8 records across various channels and statuses)
-- ============================================================
INSERT INTO campaigns (name, description, status, channel, budget, start_date, end_date, created_by) VALUES
('Summer Sale 2025', 'Annual summer sale promotion across all product lines with discount codes and flash deals.', 'completed', 'Email', 15000.00, '2025-06-01', '2025-08-31', 1),
('Brand Awareness Q3', 'Social media campaign to increase brand awareness and follower engagement across Instagram and LinkedIn.', 'completed', 'Social Media', 8000.00, '2025-07-01', '2025-09-30', 1),
('Google Ads - Product Launch', 'Search and display ads for the new product line launch targeting key demographics.', 'active', 'Google Ads', 25000.00, '2025-09-01', '2025-12-31', 1),
('Content Marketing Blog', 'SEO-optimized blog content series targeting long-tail keywords in our industry vertical.', 'active', 'Content Marketing', 5000.00, '2025-08-01', '2026-01-31', 2),
('Holiday Email Blast', 'Targeted email campaign for holiday season promotions with personalized product recommendations.', 'active', 'Email', 12000.00, '2025-11-01', '2025-12-31', 1),
('Influencer Partnership Q4', 'Collaboration with 5 micro-influencers for product reviews and sponsored content.', 'active', 'Influencer', 18000.00, '2025-10-01', '2025-12-31', 2),
('SEO Optimization Sprint', 'Technical SEO improvements and backlink building campaign for organic traffic growth.', 'paused', 'SEO', 6000.00, '2025-09-15', '2026-03-15', 1),
('Webinar Lead Gen Series', 'Monthly educational webinar series to generate qualified B2B leads in the SaaS space.', 'draft', 'Webinar', 10000.00, '2026-01-01', '2026-06-30', 2);

-- ============================================================
-- CUSTOMERS (30 records distributed across campaigns)
-- ============================================================
INSERT INTO customers (name, email, company, industry, location, lead_source, lead_status, campaign_id) VALUES
-- Summer Sale 2025 leads
('Emily Carter', 'emily.carter@techsolutions.com', 'Tech Solutions Inc', 'Technology', 'San Francisco, CA', 'email', 'won', 1),
('Michael Brown', 'michael.brown@globalretail.com', 'Global Retail Corp', 'Retail', 'New York, NY', 'email', 'won', 1),
('Jessica Lee', 'jessica.lee@innovatehub.com', 'InnovateHub', 'Technology', 'Austin, TX', 'website', 'qualified', 1),
('David Wilson', 'david.wilson@marketpro.com', 'MarketPro Agency', 'Marketing', 'Chicago, IL', 'email', 'contacted', 1),

-- Brand Awareness Q3 leads
('Sophia Martinez', 'sophia.m@creativelab.co', 'Creative Lab', 'Design', 'Los Angeles, CA', 'social_media', 'won', 2),
('Daniel Garcia', 'dgarcia@startupventures.io', 'Startup Ventures', 'Finance', 'Miami, FL', 'social_media', 'qualified', 2),
('Olivia Johnson', 'olivia.j@healthfirst.org', 'HealthFirst', 'Healthcare', 'Boston, MA', 'social_media', 'proposal', 2),
('Ethan Williams', 'ethan.w@cloudnine.tech', 'CloudNine Tech', 'Technology', 'Seattle, WA', 'referral', 'contacted', 2),

-- Google Ads - Product Launch leads
('Ava Thomas', 'ava.thomas@datadriven.co', 'DataDriven Co', 'Analytics', 'Denver, CO', 'website', 'won', 3),
('Noah Anderson', 'noah.a@buildsmart.com', 'BuildSmart', 'Construction', 'Portland, OR', 'website', 'won', 3),
('Isabella Moore', 'isabella.m@luxebrands.com', 'Luxe Brands', 'Retail', 'New York, NY', 'website', 'qualified', 3),
('Liam Jackson', 'liam.j@cyberguard.net', 'CyberGuard', 'Cybersecurity', 'Washington, DC', 'website', 'proposal', 3),
('Mia White', 'mia.white@greenleaf.eco', 'GreenLeaf', 'Sustainability', 'San Diego, CA', 'website', 'negotiation', 3),

-- Content Marketing Blog leads
('Charlotte Harris', 'charlotte.h@edupro.com', 'EduPro Academy', 'Education', 'Nashville, TN', 'website', 'qualified', 4),
('James Clark', 'james.c@finwise.com', 'FinWise Solutions', 'Finance', 'Charlotte, NC', 'website', 'contacted', 4),
('Amelia Lewis', 'amelia.l@mediapulse.com', 'MediaPulse', 'Media', 'Atlanta, GA', 'referral', 'new', 4),

-- Holiday Email Blast leads
('Benjamin Walker', 'ben.walker@retailmax.com', 'RetailMax', 'Retail', 'Dallas, TX', 'email', 'won', 5),
('Harper Robinson', 'harper.r@travelease.com', 'TravelEase', 'Travel', 'Orlando, FL', 'email', 'won', 5),
('Alexander Young', 'alex.y@fitlife.com', 'FitLife Brands', 'Health & Fitness', 'Phoenix, AZ', 'email', 'qualified', 5),
('Evelyn King', 'evelyn.k@homestyle.co', 'HomeStyle', 'Home & Living', 'Minneapolis, MN', 'email', 'proposal', 5),

-- Influencer Partnership Q4 leads
('William Wright', 'will.wright@fashionforward.com', 'Fashion Forward', 'Fashion', 'Los Angeles, CA', 'social_media', 'won', 6),
('Abigail Scott', 'abigail.s@beautybliss.com', 'BeautyBliss', 'Beauty', 'Miami, FL', 'social_media', 'won', 6),
('Henry Green', 'henry.g@sportspeak.com', 'SportSpeak', 'Sports', 'Houston, TX', 'social_media', 'qualified', 6),
('Elizabeth Adams', 'elizabeth.a@petparadise.com', 'Pet Paradise', 'Pet Care', 'Tampa, FL', 'social_media', 'negotiation', 6),

-- SEO Optimization Sprint leads
('Sebastian Baker', 'sebastian.b@logisticspro.com', 'LogisticsPro', 'Logistics', 'Kansas City, MO', 'website', 'contacted', 7),
('Grace Nelson', 'grace.n@artisancrafts.com', 'Artisan Crafts', 'Handmade', 'Portland, OR', 'website', 'new', 7),

-- Unassigned / Organic leads (no campaign)
('Lucas Hill', 'lucas.h@techbridge.io', 'TechBridge', 'Technology', 'San Jose, CA', 'referral', 'new', NULL),
('Chloe Campbell', 'chloe.c@greenearth.org', 'GreenEarth NGO', 'Non-Profit', 'Washington, DC', 'event', 'contacted', NULL),
('Jack Mitchell', 'jack.m@alphasoftware.com', 'Alpha Software', 'Technology', 'Austin, TX', 'cold_call', 'qualified', NULL),
('Lily Turner', 'lily.t@urbandesign.co', 'Urban Design Studio', 'Architecture', 'Chicago, IL', 'referral', 'proposal', NULL);

-- ============================================================
-- CAMPAIGN PERFORMANCE (~80 records: daily metrics per campaign)
-- Realistic data with variance to make charts meaningful
-- ============================================================

-- Summer Sale 2025 (Campaign 1) - June to August 2025, 10 records
INSERT INTO campaign_performance (campaign_id, record_date, impressions, clicks, leads, conversions, revenue, cost) VALUES
(1, '2025-06-05', 12000, 480, 38, 8, 2400.00, 1500.00),
(1, '2025-06-15', 15000, 600, 45, 12, 3600.00, 1500.00),
(1, '2025-06-25', 14000, 560, 42, 10, 3000.00, 1500.00),
(1, '2025-07-05', 18000, 720, 55, 15, 4500.00, 1800.00),
(1, '2025-07-15', 20000, 800, 60, 18, 5400.00, 1800.00),
(1, '2025-07-25', 22000, 880, 65, 20, 6000.00, 1800.00),
(1, '2025-08-05', 19000, 760, 58, 16, 4800.00, 1600.00),
(1, '2025-08-15', 17000, 680, 50, 14, 4200.00, 1600.00),
(1, '2025-08-25', 16000, 640, 48, 12, 3600.00, 1400.00),
(1, '2025-08-31', 13000, 520, 40, 10, 3000.00, 1000.00);

-- Brand Awareness Q3 (Campaign 2) - July to September 2025, 10 records
INSERT INTO campaign_performance (campaign_id, record_date, impressions, clicks, leads, conversions, revenue, cost) VALUES
(2, '2025-07-05', 25000, 750, 30, 5, 1000.00, 800.00),
(2, '2025-07-15', 30000, 900, 35, 7, 1400.00, 800.00),
(2, '2025-07-25', 35000, 1050, 40, 8, 1600.00, 900.00),
(2, '2025-08-05', 38000, 1140, 45, 10, 2000.00, 900.00),
(2, '2025-08-15', 42000, 1260, 50, 12, 2400.00, 900.00),
(2, '2025-08-25', 40000, 1200, 48, 11, 2200.00, 850.00),
(2, '2025-09-05', 45000, 1350, 55, 14, 2800.00, 1000.00),
(2, '2025-09-15', 48000, 1440, 58, 15, 3000.00, 1000.00),
(2, '2025-09-25', 44000, 1320, 52, 13, 2600.00, 950.00),
(2, '2025-09-30', 41000, 1230, 49, 12, 2400.00, 850.00);

-- Google Ads - Product Launch (Campaign 3) - Sept to Dec 2025, 10 records
INSERT INTO campaign_performance (campaign_id, record_date, impressions, clicks, leads, conversions, revenue, cost) VALUES
(3, '2025-09-05', 30000, 1500, 60, 15, 6000.00, 2500.00),
(3, '2025-09-15', 35000, 1750, 70, 18, 7200.00, 2500.00),
(3, '2025-09-25', 38000, 1900, 75, 20, 8000.00, 2800.00),
(3, '2025-10-05', 42000, 2100, 85, 25, 10000.00, 3000.00),
(3, '2025-10-15', 45000, 2250, 90, 28, 11200.00, 3000.00),
(3, '2025-10-25', 48000, 2400, 95, 30, 12000.00, 3200.00),
(3, '2025-11-05', 50000, 2500, 100, 32, 12800.00, 3200.00),
(3, '2025-11-15', 52000, 2600, 105, 35, 14000.00, 3500.00),
(3, '2025-11-25', 55000, 2750, 110, 38, 15200.00, 3500.00),
(3, '2025-12-05', 58000, 2900, 115, 40, 16000.00, 3800.00);

-- Content Marketing Blog (Campaign 4) - Aug 2025 to Jan 2026, 10 records
INSERT INTO campaign_performance (campaign_id, record_date, impressions, clicks, leads, conversions, revenue, cost) VALUES
(4, '2025-08-10', 8000, 320, 25, 4, 800.00, 500.00),
(4, '2025-08-25', 9000, 360, 28, 5, 1000.00, 500.00),
(4, '2025-09-10', 10000, 400, 30, 6, 1200.00, 500.00),
(4, '2025-09-25', 11000, 440, 33, 7, 1400.00, 550.00),
(4, '2025-10-10', 12000, 480, 36, 8, 1600.00, 550.00),
(4, '2025-10-25', 13500, 540, 40, 9, 1800.00, 550.00),
(4, '2025-11-10', 15000, 600, 45, 10, 2000.00, 600.00),
(4, '2025-11-25', 16000, 640, 48, 11, 2200.00, 600.00),
(4, '2025-12-10', 17000, 680, 50, 12, 2400.00, 600.00),
(4, '2026-01-10', 18000, 720, 55, 14, 2800.00, 650.00);

-- Holiday Email Blast (Campaign 5) - Nov to Dec 2025, 10 records
INSERT INTO campaign_performance (campaign_id, record_date, impressions, clicks, leads, conversions, revenue, cost) VALUES
(5, '2025-11-01', 20000, 1200, 80, 20, 6000.00, 1200.00),
(5, '2025-11-07', 22000, 1320, 88, 22, 6600.00, 1200.00),
(5, '2025-11-14', 25000, 1500, 100, 28, 8400.00, 1400.00),
(5, '2025-11-21', 28000, 1680, 110, 32, 9600.00, 1400.00),
(5, '2025-11-28', 35000, 2100, 140, 42, 12600.00, 1800.00),
(5, '2025-12-05', 40000, 2400, 160, 50, 15000.00, 2000.00),
(5, '2025-12-12', 38000, 2280, 150, 45, 13500.00, 1800.00),
(5, '2025-12-19', 42000, 2520, 168, 52, 15600.00, 2000.00),
(5, '2025-12-24', 50000, 3000, 200, 65, 19500.00, 2500.00),
(5, '2025-12-31', 30000, 1800, 120, 35, 10500.00, 1500.00);

-- Influencer Partnership Q4 (Campaign 6) - Oct to Dec 2025, 10 records
INSERT INTO campaign_performance (campaign_id, record_date, impressions, clicks, leads, conversions, revenue, cost) VALUES
(6, '2025-10-05', 50000, 2000, 60, 12, 3600.00, 1800.00),
(6, '2025-10-12', 55000, 2200, 65, 14, 4200.00, 1800.00),
(6, '2025-10-19', 60000, 2400, 72, 16, 4800.00, 2000.00),
(6, '2025-10-26', 65000, 2600, 78, 18, 5400.00, 2000.00),
(6, '2025-11-05', 70000, 2800, 85, 22, 6600.00, 2200.00),
(6, '2025-11-12', 72000, 2880, 88, 24, 7200.00, 2200.00),
(6, '2025-11-19', 68000, 2720, 82, 20, 6000.00, 2000.00),
(6, '2025-11-26', 75000, 3000, 90, 25, 7500.00, 2400.00),
(6, '2025-12-10', 80000, 3200, 96, 28, 8400.00, 2400.00),
(6, '2025-12-20', 78000, 3120, 92, 26, 7800.00, 2200.00);

-- SEO Optimization Sprint (Campaign 7) - Sept to Dec 2025, 8 records (paused)
INSERT INTO campaign_performance (campaign_id, record_date, impressions, clicks, leads, conversions, revenue, cost) VALUES
(7, '2025-09-20', 5000, 200, 15, 2, 400.00, 600.00),
(7, '2025-10-01', 7000, 280, 20, 3, 600.00, 600.00),
(7, '2025-10-15', 9000, 360, 25, 5, 1000.00, 700.00),
(7, '2025-10-30', 11000, 440, 30, 6, 1200.00, 700.00),
(7, '2025-11-10', 13000, 520, 35, 8, 1600.00, 750.00),
(7, '2025-11-20', 14000, 560, 38, 9, 1800.00, 750.00),
(7, '2025-12-01', 15000, 600, 40, 10, 2000.00, 800.00),
(7, '2025-12-15', 16000, 640, 42, 11, 2200.00, 800.00);

-- Webinar Lead Gen Series (Campaign 8) - draft, 2 projected records
INSERT INTO campaign_performance (campaign_id, record_date, impressions, clicks, leads, conversions, revenue, cost) VALUES
(8, '2026-01-15', 3000, 150, 20, 3, 900.00, 500.00),
(8, '2026-02-15', 4000, 200, 28, 5, 1500.00, 600.00);

-- ============================================================
-- REPORTS (3 sample pre-generated reports)
-- ============================================================
INSERT INTO reports (generated_by, report_type, report_title, date_from, date_to, filters_applied, report_data) VALUES
(1, 'campaign_performance', 'Q3 2025 Campaign Performance Overview', '2025-07-01', '2025-09-30', 
    '{"channels": ["Email", "Social Media"]}',
    '{"total_impressions": 450000, "total_clicks": 18000, "total_leads": 1200, "total_conversions": 320, "total_revenue": 96000, "total_cost": 38000, "avg_roi": 152.6}'
),
(1, 'revenue', 'Holiday Season Revenue Report 2025', '2025-11-01', '2025-12-31',
    '{"campaigns": [5, 6]}',
    '{"total_revenue": 178200, "total_cost": 36600, "net_profit": 141600, "roi": 386.9, "top_campaign": "Holiday Email Blast"}'
),
(2, 'monthly_summary', 'November 2025 Marketing Summary', '2025-11-01', '2025-11-30',
    NULL,
    '{"active_campaigns": 5, "new_leads": 85, "conversions": 42, "revenue": 52600, "cost": 18400, "highlights": ["Holiday Email Blast exceeded targets", "Influencer partnership driving strong engagement"]}'
);

-- ============================================================
-- MARKETING INSIGHTS (2 sample AI-generated insights)
-- ============================================================
INSERT INTO marketing_insights (campaign_id, generated_by, prompt_sent, ai_response, model_used, metrics_snapshot) VALUES
(1, 1, 
    'Analyze the following campaign performance data and provide optimization recommendations:\nCampaign: Summer Sale 2025\nChannel: Email\nTotal Impressions: 166,000\nTotal Clicks: 6,640\nTotal Leads: 501\nTotal Conversions: 135\nTotal Revenue: $40,500\nTotal Cost: $15,500\nCTR: 4.0%\nConversion Rate: 2.03%\nROI: 161.3%',
    'Campaign Analysis: Summer Sale 2025\n\nOverall Performance: STRONG\n\nKey Findings:\n1. CTR of 4.0% is above the email marketing industry average of 2.6%, indicating effective subject lines and targeting.\n2. ROI of 161.3% demonstrates strong profitability — for every $1 spent, $2.61 was returned.\n3. Conversion rate of 2.03% suggests room for improvement in the landing page or checkout funnel.\n\nRecommendations:\n1. A/B test landing pages to improve the conversion rate toward the 3-4% target.\n2. Segment the email list by purchase history for more personalized offers.\n3. Implement abandoned cart email sequences to capture missed conversions.\n4. Consider increasing budget allocation by 20% given the strong ROI.\n5. Test urgency-based subject lines (e.g., "Last 24 hours") for the final week to boost end-of-campaign performance.',
    'gpt-4o-mini',
    '{"impressions": 166000, "clicks": 6640, "leads": 501, "conversions": 135, "revenue": 40500, "cost": 15500}'
),
(3, 1,
    'Analyze the following campaign performance data and provide optimization recommendations:\nCampaign: Google Ads - Product Launch\nChannel: Google Ads\nTotal Impressions: 453,000\nTotal Clicks: 22,650\nTotal Leads: 905\nTotal Conversions: 281\nTotal Revenue: $112,400\nTotal Cost: $31,000\nCTR: 5.0%\nConversion Rate: 1.24%\nROI: 262.6%',
    'Campaign Analysis: Google Ads - Product Launch\n\nOverall Performance: EXCELLENT\n\nKey Findings:\n1. CTR of 5.0% significantly exceeds the Google Ads average of 3.17%, indicating highly relevant ad copy and keyword targeting.\n2. ROI of 262.6% is exceptional — this is your highest-performing campaign by return on investment.\n3. However, the conversion rate of 1.24% is below the Google Ads average of 3.75%, suggesting a disconnect between ad promise and landing page delivery.\n\nRecommendations:\n1. PRIORITY: Optimize landing pages — the gap between strong CTR and low conversion rate indicates landing page issues.\n2. Implement remarketing campaigns to re-engage the 22,369 visitors who clicked but didn''t convert.\n3. Add negative keywords to reduce wasted spend on irrelevant searches.\n4. Test responsive search ads with multiple headline and description variations.\n5. Consider increasing the daily budget during peak conversion hours identified through day-parting analysis.',
    'gpt-4o-mini',
    '{"impressions": 453000, "clicks": 22650, "leads": 905, "conversions": 281, "revenue": 112400, "cost": 31000}'
);
