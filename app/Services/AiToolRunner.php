<?php

namespace App\Services;

use App\Models\AiTool;
use App\Models\Customer;
use App\Models\AiToolRun;

class AiToolRunner
{
    public function run(AiTool $tool, Customer $customer, array $inputs): AiToolRun
    {
        $output = match ($tool->tool_type) {
            'content_ideas' => $this->contentIdeas($inputs),
            default => $this->brandBrief($inputs),
        };

        if (filled($tool->prompt_template)) {
            $output .= "\n\nPrompt template used:\n".$this->fillTemplate($tool->prompt_template, $inputs);
        }

        return AiToolRun::create([
            'ai_tool_id' => $tool->id,
            'customer_id' => $customer->id,
            'inputs' => $inputs,
            'output' => $output,
            'status' => 'completed',
            'provider' => 'local',
        ]);
    }

    private function brandBrief(array $inputs): string
    {
        $business = $inputs['business_name'] ?? 'Your business';
        $audience = $inputs['audience'] ?? 'your target audience';
        $offer = $inputs['offer'] ?? 'your main offer';
        $goal = $inputs['goal'] ?? 'build trust and generate enquiries';
        $tone = $inputs['tone'] ?? 'clear, practical, and professional';

        return <<<TEXT
Brand brief draft

Business: {$business}
Audience: {$audience}
Core offer: {$offer}
Primary goal: {$goal}
Recommended tone: {$tone}

Positioning draft:
{$business} helps {$audience} get {$offer} with a {$tone} experience that makes the next step easier to understand.

Homepage message:
Lead with the problem your audience already feels, then explain the practical outcome they get from {$offer}. Keep the call to action focused on the next conversation or the next useful resource.

Content angles:
1. Common mistake your audience makes before they are ready to buy.
2. Simple checklist that helps them prepare for {$offer}.
3. Before-and-after explanation of what changes when the system is organized.
4. Frequently asked questions that reduce hesitation.
5. A practical case-study style post showing process, not hype.

Next steps:
1. Confirm the audience and offer.
2. Choose one primary call to action.
3. Prepare proof: screenshots, testimonials, results, or examples.
4. Build one lead magnet or template that supports the offer.
TEXT;
    }

    private function contentIdeas(array $inputs): string
    {
        $topic = $inputs['offer'] ?? $inputs['business_name'] ?? 'your offer';
        $audience = $inputs['audience'] ?? 'your audience';

        return <<<TEXT
Content ideas draft

Topic: {$topic}
Audience: {$audience}

1. "What to prepare before choosing {$topic}"
2. "The simple checklist {$audience} can use this week"
3. "Common signs your current system is costing you enquiries"
4. "How to compare done-for-you support with DIY templates"
5. "Questions to ask before starting a project"
TEXT;
    }

    private function fillTemplate(string $template, array $inputs): string
    {
        foreach ($inputs as $key => $value) {
            $template = str_replace('{{ '.$key.' }}', (string) $value, $template);
            $template = str_replace('{{'.$key.'}}', (string) $value, $template);
        }

        return $template;
    }
}
