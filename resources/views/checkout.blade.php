<script src="https://checkout.razorpay.com/v1/checkout.js"></script> 
<script> 
    if (typeof Razorpay === 'undefined') { 
        alert('Razorpay failed to load! Please check your internet connection or disable ad-blockers.'); 
    } else { 
        var options = { 
            "key": "{{ env('RAZORPAY_KEY') }}", 
            "amount": "{{ $amount }}", 
            "currency": "INR", 
            "name": "ImpactGuru Clone", 
            "order_id": "{{ $orderId }}", 


            "modal": {
                "ondismiss": function(){
                    // This runs if the user closes the popup
                    alert("Payment cancelled. You can try again whenever you are ready!");
                    fetch("{{ route('donate.failed') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ order_id: "{{ $orderId }}" })
                    });
                }
            },
            "callback_url": "{{ route('donate.verify', ['donation_id' => $donationId]) }}",// Your server route
            "redirect": true,
            
            "theme": { 
                "color": "#0da2e3" 
            } 
        }; 
        
    
        var rzp1 = new Razorpay(options); 
        
        rzp1.open(); 
    }
</script>
