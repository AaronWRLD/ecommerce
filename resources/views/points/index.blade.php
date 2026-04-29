@extends('components.mylayouts.layout-default')

@section('title', 'My Points - ElderEaseTT')

@section('content')

<div class="ee-page-header">
    <div class="container text-center">
        <h1>My Points</h1>
        <p>Track your loyalty points, tier level, and rewards</p>
    </div>
</div>

<section class="ee-points-section">
    <div class="container">

        <div class="row">

            <div class="col-lg-4 mb-4">
                <div class="ee-points-card ee-current-tier-card">

                    <div class="ee-tier-circle" style="background-color: {{ $tier['color'] }};">
                        {{ substr($tier['name'], 0, 1) }}
                    </div>

                    <h2>{{ $tier['name'] }} Tier</h2>

                    <p>{{ $tier['description'] }}</p>

                    <div class="ee-points-total">
                        <span>Current Points</span>
                        <strong>{{ number_format($currentPoints) }}</strong>
                    </div>

                    <div class="ee-tier-discount">
                        <span>Tier Discount</span>
                        <strong>{{ $tier['discount'] }}%</strong>
                    </div>

                    @if($pointsUntilNextTier > 0)
                        <div class="ee-tier-progress-box">
                            <div class="ee-tier-progress-top">
                                <span>Progress to Next Tier</span>
                                <strong>{{ $progress }}%</strong>
                            </div>

                            <div class="ee-tier-progress-bar">
                                <div class="ee-tier-progress-fill" style="width: {{ $progress }}%;"></div>
                            </div>

                            <p>
                                {{ number_format($pointsUntilNextTier) }} points needed for the next tier.
                            </p>
                        </div>
                    @else
                        <div class="ee-tier-progress-box">
                            <div class="ee-tier-progress-top">
                                <span>Progress</span>
                                <strong>100%</strong>
                            </div>

                            <div class="ee-tier-progress-bar">
                                <div class="ee-tier-progress-fill" style="width: 100%;"></div>
                            </div>

                            <p>You have reached the highest tier.</p>
                        </div>
                    @endif

                </div>
            </div>

            <div class="col-lg-8 mb-4">
                <div class="ee-points-card">
                    <h2>Reward Tiers</h2>
                    <p class="ee-points-muted">
                        The more you shop, the higher your tier becomes. Higher tiers unlock better future savings.
                    </p>

                    <div class="ee-tier-grid">
                        @foreach($tiers as $rewardTier)
                            <div class="ee-tier-box {{ $tier['name'] === $rewardTier['name'] ? 'active' : '' }}">
                                <div class="ee-tier-mini-circle" style="background-color: {{ $rewardTier['color'] }};">
                                    {{ substr($rewardTier['name'], 0, 1) }}
                                </div>

                                <h4>{{ $rewardTier['name'] }}</h4>
                                <span>{{ $rewardTier['points'] }} points</span>
                                <strong>{{ $rewardTier['discount'] }} discount</strong>
                                <p>{{ $rewardTier['description'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

        </div>

        <div class="row">

            <div class="col-lg-7 mb-4">
                <div class="ee-points-card">
                    <h2>Recent Point Activity</h2>
                    <p class="ee-points-muted">
                        Your most recent earned or redeemed points will appear here.
                    </p>

                    @if($transactions->count() > 0)
                        <div class="ee-points-transactions">
                            @foreach($transactions as $transaction)
                                <div class="ee-points-transaction">
                                    <div>
                                        <h5>{{ $transaction->Activity_Type }}</h5>
                                        <p>{{ $transaction->Description }}</p>
                                        <small>
                                            {{ $transaction->created_at ? $transaction->created_at->format('d M Y') : '' }}
                                        </small>
                                    </div>

                                    <strong class="{{ $transaction->Points_Change >= 0 ? 'positive' : 'negative' }}">
                                        {{ $transaction->Points_Change >= 0 ? '+' : '' }}{{ $transaction->Points_Change }}
                                    </strong>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="ee-empty-points">
                            <h4>No point activity yet</h4>
                            <p>Complete your first order to begin earning loyalty points.</p>
                            <a href="{{ route('shop.index') }}" class="btn btn-primary">Shop Now</a>
                        </div>
                    @endif
                </div>
            </div>

            <div class="col-lg-5 mb-4">
                <div class="ee-points-card">
                    <h2>How Points Work</h2>

                    <div class="ee-how-points-list">
                        <div class="ee-how-points-item">
                            <span>1</span>
                            <div>
                                <h5>Shop Care Products</h5>
                                <p>Add elderly and hospice care products to your cart.</p>
                            </div>
                        </div>

                        <div class="ee-how-points-item">
                            <span>2</span>
                            <div>
                                <h5>Earn Points</h5>
                                <p>Points are earned after successful checkout and added to your account.</p>
                            </div>
                        </div>

                        <div class="ee-how-points-item">
                            <span>3</span>
                            <div>
                                <h5>Move Up Tiers</h5>
                                <p>Your tier improves as your total loyalty points increase.</p>
                            </div>
                        </div>

                        <div class="ee-how-points-item">
                            <span>4</span>
                            <div>
                                <h5>Unlock Savings</h5>
                                <p>Higher tiers receive better discounts on future purchases.</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>

    </div>
</section>

@endsection
