@extends('layouts.portfolio')

@section('title', $portfolio['name'] . ' - Portfolio')

@section('content')

<!-- Hero Section -->

<section class="hero-section">

    <div class="container">

        <img src="{{ $portfolio['profile_image'] }}" alt="{{ $portfolio['name'] }}" class="profile-img">

        <h1 class="display-4 mb-3">{{ $portfolio['name'] }}</h1>

        <h3 class="mb-4">{{ $portfolio['title'] }}</h3>

        <p class="lead mb-4">{{ $portfolio['bio'] }}</p>

    </div>


<!-- Projects Section -->

<section id="projects" class="section bg-light">

    <div class="container">

        <h2 class="section-title">PARTS & FUNCTION</h2>
        
        <style>
  h1, h2, h3 {
    font-family: "Times New Roman", Times, serif;
  }
</style>

<style>
  body {
    background: white; /* optional, to contrast black text */
    color: black;       /* makes all text black */
    font-family: 'Arial', sans-serif;
  }

  h1, h2, h3 {
    color: black; /* ensures heading text is black */
  }

  .card-image {
    width: 100%;
    max-width: 500px;
    height: auto;
    display: block;
    margin: 30px auto;
    border-radius: 12px;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
  }
</style>



        <img src="https://www.bhphotovideo.com/images/images2000x2000/samsung_s27c350h_27_16_9_led_971590.jpg" alt="Example Image" class="card-image">
        <h1> Shows the output of computer processes — operating system, applications, websites, etc. </h1>

        <h2> Allows the user to interact with the computer visually, often combined with a mouse and keyboard.</h1>

        <h3> Gives visual feedback for your actions — like clicking, typing, or dragging files. </h3>

        <img src="https://m.media-amazon.com/images/I/71Dmbi8jDcL._AC_SL1500_.jpg" alt="Example Image" class="card-image">

        <h1> A motherboard is the main printed circuit board in a computer, serving as the central hub that connects and facilitates communication between key components like the CPU, memory, and storage devices.</h1>

        <img src="https://cdn.wccftech.com/wp-content/uploads/2022/09/13th-Gen-Intel-Core-2.jpg" alt="Example Image" class="card-image">

        <h1> In some CPU designs, the instruction decoder is implemented as a hardwired, unchangeable binary decoder circuit.</h1>
        <h1> In others, a microprogram is used to translate instructions into sets of CPU configuration signals that are applied sequentially over multiple clock pulses </h1>

        <img src="https://tse2.mm.bing.net/th/id/OIP.5zpuqsz8cSfOvk7ci9r7XQHaEK?cb=12&rs=1&pid=ImgDetMain&o=7&rm=3" alt="Example Image" class="card-image">
        <h1>RAM (Random Access Memory) directly impacts your system's performance by serving as temporary storage for active programs and data, enabling lightning-fast CPU access.</h1>
        
        <h1>Programs load from storage into RAM because accessing RAM data is hundreds of times faster than from hard drives or SSDs. More RAM enables better multitasking without slowdowns, with the amount, speed, and type significantly affecting performance in memory-intensive applications.</h1>
        
         <img src="https://theoryofgaming.net/wp-content/uploads/2023/09/DreamShaper_v7_gaming_power_supply_unit_2.jpg" alt="Example Image" class="card-image">

         <h1>The Power Supply Unit (PSU) powers all computer hardware by converting alternating current (AC) from your wall outlet into the direct current (DC) that components require.</h1>

         <h1>PSUs supply multiple voltage levels (+12V, +5V, +3.3V, and others) to different components. Modern PSUs include efficiency ratings (80 Plus Bronze, Silver, Gold, or Platinum) indicating how much electricity converts to usable power versus heat loss. Quality PSUs protect components from power surges while providing stable, clean power.</h1>
        
        <img src="https://miro.medium.com/max/900/1*Zdw6rMDZLtBVzYZQ1oljIA.jpeg" alt="Example Image" class="card-image">
        
        <h1> The Graphics Processing Unit (GPU) handles all visual output, processing and rendering every pixel you see whether watching videos, gaming, or viewing your desktop.</h1>

        <h1>Modern GPUs are powerful processors designed for parallel computing, excelling at thousands of simultaneous calculations. This makes them essential for gaming, video editing, 3D rendering, and cryptocurrency mining. GPUs use dedicated GDDR memory with extremely high bandwidth to handle massive amounts of visual data. </h1>
        
        <img src="https://m.media-amazon.com/images/I/81KhtncsNAL._AC_SL1500_.jpg" alt="Example Image" class="card-image">

        <h1> The computer case (chassis or tower) houses and protects all internal components while providing airflow management, electromagnetic shielding, and physical protection.</h1>

        <h1>Cases come in various form factors (Mini-ITX, Micro-ATX, Full ATX) to accommodate different motherboard sizes and components.

They include front panel connectors for power buttons, USB ports, and audio jacks, with quality cases focusing on thermal management, component compatibility, and build durability. </h1>

         <img src="https://m.media-amazon.com/images/I/61eWUoBXB2L._AC_SL1000_.jpg" alt="Example Image" class="card-image">

         <h1>Expansion cards plug into motherboard slots to add specific functionality beyond what's built into the system. These cards connect through PCIe (Peripheral Component Interconnect Express) slots of varying sizes and speeds. </h1>
        
        <style>
  h1, h2, h3 {
    font-family: "Times New Roman", Times, serif;
  }
</style>


    </div>

</section>

<!-- Contact Section -->

<section id="contact" class="section">

    <div class="container">

        <h2 class="section-title">Colossians 3:23 </h2>


    </div>

</section>

@endsection