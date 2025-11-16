<x-app-layout>
    <x-slot name="header">
        <div style="padding: 2rem 0;">
            <div>
                <h1 style="font-size: 2.5rem; font-weight: 800; margin-bottom: 0.5rem; letter-spacing: -0.5px;">Dashboard</h1>
                <h2 style="font-size: 1.1rem; font-weight: 600; color: #666; margin-bottom: 0.3rem;">Welcome back, {{ Auth::user()->name }}!</h2>
                <p style="font-size: 0.95rem; color: #999;">Manage your premium appliances and orders</p>
            </div>
        </div>
    </x-slot>

    <div style="padding: 3rem 2rem;">
        <div style="max-width: 1400px; margin: 0 auto;">
            
            <!-- Welcome Banner -->
            <div style="background: linear-gradient(135deg, #1a1a1a 0%, #333 100%); color: white; border-radius: 1rem; padding: 3rem 2rem; margin-bottom: 2rem; text-align: center;">
                <div style="font-size: 3rem; margin-bottom: 1rem;">✨</div>
                <h3 style="font-size: 2rem; font-weight: 800; margin-bottom: 1rem;">Your Dashboard</h3>
                <p style="font-size: 1.1rem; color: #ccc; margin-bottom: 2rem;">Explore premium appliances and manage your orders</p>
                <a href="{{ route('shop.index') }}" style="display: inline-block; padding: 1rem 2.5rem; background: white; color: #1a1a1a; font-weight: 700; border-radius: 0.5rem; text-decoration: none; transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 10px 30px rgba(26,26,26,0.2)'" onmouseout="this.style.transform='none'; this.style.boxShadow='none';">
                    Browse Shop
                </a>
            </div>

            <!-- Stats Section -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem; margin-bottom: 3rem;">
                <div style="background: white; border-radius: 0.75rem; padding: 2rem; border: 1px solid #f0f0f0; border-left: 4px solid #1a1a1a; box-shadow: 0 2px 8px rgba(26,26,26,0.05);">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <div>
                            <p style="color: #666; font-size: 0.85rem; font-weight: 700; letter-spacing: 0.5px; text-transform: uppercase; margin-bottom: 0.5rem;">Total Orders</p>
                            <p style="font-size: 2.5rem; font-weight: 800; color: #1a1a1a;">{{ Auth::user()->orders()->count() }}</p>
                        </div>
                        <div style="font-size: 2.5rem; opacity: 0.1;">📦</div>
                    </div>
                </div>

                <div style="background: white; border-radius: 0.75rem; padding: 2rem; border: 1px solid #f0f0f0; border-left: 4px solid #1a1a1a; box-shadow: 0 2px 8px rgba(26,26,26,0.05);">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <div>
                            <p style="color: #666; font-size: 0.85rem; font-weight: 700; letter-spacing: 0.5px; text-transform: uppercase; margin-bottom: 0.5rem;">Total Spent</p>
                            <p style="font-size: 2.5rem; font-weight: 800; color: #1a1a1a;">₱{{ number_format(Auth::user()->orders()->sum('total_price') ?? 0, 2) }}</p>
                        </div>
                        <div style="font-size: 2.5rem; opacity: 0.1;">💰</div>
                    </div>
                </div>

                <div style="background: white; border-radius: 0.75rem; padding: 2rem; border: 1px solid #f0f0f0; border-left: 4px solid #1a1a1a; box-shadow: 0 2px 8px rgba(26,26,26,0.05);">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <div>
                            <p style="color: #666; font-size: 0.85rem; font-weight: 700; letter-spacing: 0.5px; text-transform: uppercase; margin-bottom: 0.5rem;">Saved Items</p>
                            <p style="font-size: 2.5rem; font-weight: 800; color: #1a1a1a;">0</p>
                        </div>
                        <div style="font-size: 2.5rem; opacity: 0.1;">❤️</div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div style="margin-bottom: 3rem;">
                <h2 style="font-size: 1.5rem; font-weight: 800; margin-bottom: 1.5rem;">Quick Actions</h2>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.5rem;">
                    <a href="{{ route('shop.index') }}" style="background: white; padding: 1.5rem; border-radius: 0.75rem; border: 1px solid #f0f0f0; display: flex; align-items: center; gap: 1.5rem; text-decoration: none; transition: all 0.3s ease; cursor: pointer;" onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 10px 30px rgba(26,26,26,0.1)'" onmouseout="this.style.transform='none'; this.style.boxShadow='0 2px 8px rgba(26,26,26,0.05)'">
                        <div style="font-size: 2rem;">🛍️</div>
                        <div>
                            <h3 style="font-weight: 700; color: #1a1a1a; margin-bottom: 0.3rem;">Browse Shop</h3>
                            <p style="font-size: 0.85rem; color: #666;">Discover premium appliances</p>
                        </div>
                        <div style="margin-left: auto; font-size: 1.5rem; transition: transform 0.3s ease;">→</div>
                    </a>

                    <a href="{{ route('cart.index') }}" style="background: white; padding: 1.5rem; border-radius: 0.75rem; border: 1px solid #f0f0f0; display: flex; align-items: center; gap: 1.5rem; text-decoration: none; transition: all 0.3s ease; cursor: pointer;" onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 10px 30px rgba(26,26,26,0.1)'" onmouseout="this.style.transform='none'; this.style.boxShadow='0 2px 8px rgba(26,26,26,0.05)'">
                        <div style="font-size: 2rem;">🛒</div>
                        <div>
                            <h3 style="font-weight: 700; color: #1a1a1a; margin-bottom: 0.3rem;">View Cart</h3>
                            <p style="font-size: 0.85rem; color: #666;">Check your shopping cart</p>
                        </div>
                        <div style="margin-left: auto; font-size: 1.5rem; transition: transform 0.3s ease;">→</div>
                    </a>

                    <a href="/profile" style="background: white; padding: 1.5rem; border-radius: 0.75rem; border: 1px solid #f0f0f0; display: flex; align-items: center; gap: 1.5rem; text-decoration: none; transition: all 0.3s ease; cursor: pointer;" onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 10px 30px rgba(26,26,26,0.1)'" onmouseout="this.style.transform='none'; this.style.boxShadow='0 2px 8px rgba(26,26,26,0.05)'">
                        <div style="font-size: 2rem;">👤</div>
                        <div>
                            <h3 style="font-weight: 700; color: #1a1a1a; margin-bottom: 0.3rem;">Profile</h3>
                            <p style="font-size: 0.85rem; color: #666;">Manage your account</p>
                        </div>
                        <div style="margin-left: auto; font-size: 1.5rem; transition: transform 0.3s ease;">→</div>
                    </a>

                    <a href="/orders" style="background: white; padding: 1.5rem; border-radius: 0.75rem; border: 1px solid #f0f0f0; display: flex; align-items: center; gap: 1.5rem; text-decoration: none; transition: all 0.3s ease; cursor: pointer;" onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 10px 30px rgba(26,26,26,0.1)'" onmouseout="this.style.transform='none'; this.style.boxShadow='0 2px 8px rgba(26,26,26,0.05)'">
                        <div style="font-size: 2rem;">📋</div>
                        <div>
                            <h3 style="font-weight: 700; color: #1a1a1a; margin-bottom: 0.3rem;">Orders</h3>
                            <p style="font-size: 0.85rem; color: #666;">View order history</p>
                        </div>
                        <div style="margin-left: auto; font-size: 1.5rem; transition: transform 0.3s ease;">→</div>
                    </a>
                </div>
            </div>

            <!-- Recent Orders -->
            <div style="background: white; border-radius: 0.75rem; border: 1px solid #f0f0f0; padding: 2rem; box-shadow: 0 2px 8px rgba(26,26,26,0.05);">
                <h2 style="font-size: 1.3rem; font-weight: 800; margin-bottom: 1.5rem;">Recent Orders</h2>
                
                @php
                    $orders = Auth::user()->orders()->latest()->limit(5)->get();
                @endphp

                @if($orders->count() > 0)
                    <div style="overflow-x: auto;">
                        <table style="width: 100%; border-collapse: collapse;">
                            <thead>
                                <tr style="border-bottom: 2px solid #f0f0f0;">
                                    <th style="text-align: left; padding: 1rem; font-weight: 700; color: #666; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.3px;">Order ID</th>
                                    <th style="text-align: left; padding: 1rem; font-weight: 700; color: #666; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.3px;">Date</th>
                                    <th style="text-align: left; padding: 1rem; font-weight: 700; color: #666; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.3px;">Total</th>
                                    <th style="text-align: left; padding: 1rem; font-weight: 700; color: #666; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.3px;">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($orders as $order)
                                    <tr style="border-bottom: 1px solid #f0f0f0;">
                                        <td style="padding: 1rem; font-weight: 600; color: #1a1a1a;">#{{ $order->id }}</td>
                                        <td style="padding: 1rem; color: #666;">{{ $order->created_at->format('M d, Y') }}</td>
                                        <td style="padding: 1rem; font-weight: 700; color: #1a1a1a;">₱{{ number_format($order->total_price, 2) }}</td>
                                        <td style="padding: 1rem;">
                                            <span style="display: inline-block; padding: 0.4rem 0.8rem; background: #e8e8e8; color: #666; border-radius: 0.3rem; font-size: 0.8rem; font-weight: 600;">{{ ucfirst($order->status ?? 'pending') }}</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div style="text-align: center; padding: 2rem;">
                        <div style="font-size: 2rem; margin-bottom: 1rem;">📭</div>
                        <p style="color: #666; margin-bottom: 1rem;">No orders yet. Start shopping to place your first order!</p>
                        <a href="{{ route('shop.index') }}" style="display: inline-block; padding: 0.8rem 1.5rem; background: #1a1a1a; color: white; text-decoration: none; border-radius: 0.5rem; font-weight: 700; transition: all 0.3s ease;" onmouseover="this.style.background='#333'; this.style.transform='translateY(-2px)'" onmouseout="this.style.background='#1a1a1a'; this.style.transform='none';">
                            Browse Shop
                        </a>
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
