@extends('index-main')
@section('csscontent')
 <style>
        #header-1 {
            display: none;
        }

        @media only screen and (min-width: 990px){
            #breadcrumb-section{
                margin-top: 130px;
            }
        }
        
         .privacy-policy {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.8;
            font-size: 16px;
            color: #333;
        }

        .privacy-policy h2,
        .privacy-policy h5 {
            margin-top: 30px;
            margin-bottom: 15px;
            color: #007bff;
            /*font-weight: bold;*/
        }

        .privacy-policy p {
            margin-bottom: 15px;
            text-align: justify;
        }


        .privacy-policy strong {
            font-weight: bold;
        }

        .privacy-policy a {
            color: #007bff;
            text-decoration: none;
        }

        .privacy-policy a:hover {
            text-decoration: underline;
        }

        .privacy-policy hr {
            margin: 30px 0;
            border: none;
            border-top: 1px solid #ccc;
        }

    </style>
@endsection

@section('content')

 <section id="breadcrumb-section" class="breadcrumb-section clearfix">
        <div class="jarallax" style="background-image: url(assets/images/breadcrumb/event11.jpg);">
            <div class="overlay-black">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-6 col-md-12 col-sm-12">

                            <!-- breadcrumb-title - start -->
                            <div class="breadcrumb-title text-center mb-50">
                                <span class="sub-title">all you need to know</span>
                                <h2 class="big-title" style="text-transform: none;"><strong style="text-transform: uppercase;">about</strong> superior events</h2>
                            </div>
                            <!-- breadcrumb-title - end -->

                            <!-- breadcrumb-list - start -->
                            <div class="breadcrumb-list">
                                <ul>
                                    <li class="breadcrumb-item"><a href="/" class="breadcrumb-link">Home</a></li>
                                    <li class="breadcrumb-item active" aria-current="page"><a href="{{route('privacy-policy')}}" class="breadcrumb-link">Privacy Policy</li>
                                </ul>
                            </div>
                            <!-- breadcrumb-list - end -->

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- breadcrumb-section - end
      ================================================== -->

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header" style="text-align: center;">
                    Privacy Policy
                </div>

                <div class="card-body">
                   <pre style="font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; line-height: 1.8; font-size: 16px; color: #333; background-color: #f8f9fa; padding: 10px; border: 1px solid #ccc; border-radius: 5px; white-space: pre-wrap;">
    
        This Website with the URL of <a href="https://superiorevents.in/" style="color: #007bff; text-decoration: none;">https://superiorevents.in/</a> ("Website/Site") is operated by Dhita Services. We are committed to protecting and respecting your privacy. We do collect your personal information and process your personal data in accordance with the IT Act, 2000 (21 of 2000) and other national and state laws which relate to the processing of personal data. Please read the following carefully to understand our views and practices regarding your personal data.
</pre>


                    <h5>1. Information We Collect:</h5>
                    <ul>
                        ● <strong>Personal Information:</strong> This includes names, contact details, email addresses, and any other information provided voluntarily by clients or event attendees.<br>
                        ● <strong>Event Details:</strong> Information related to events, such as event dates, locations, and preferences.<br>
                        ● <strong>Website Usage Data:</strong> We may collect data on how users interact with our website, including IP addresses, browser types, and pages visited, to improve our services.
                    </ul>

                    <h5>2. How We Use Your Information:</h5>
                    <ul>
                        ● <strong>To Provide Services:</strong> We use personal information to deliver event management services, respond to inquiries, and fulfill client requests.<br>
                        ● <strong>Communication:</strong> We may use contact details to send event-related communications, newsletters, or marketing materials. Users can opt out of receiving such communications.<br>
                        ● <strong>Website Improvement:</strong> Collected data helps us analyze website usage trends and enhance user experience.
                    </ul>

                    <h5>3. Information Sharing:</h5>
                    <ul>
                        ● <strong>We do not sell or rent personal information to third parties.</strong><br>
                        ● <strong>Disclosure:</strong> Disclosure may occur in cases where it is required by law or necessary to protect our legal rights.
                    </ul>

                    <h5>4. Data Security:</h5>
                    <ul>
                        <strong>We implement industry-standard security measures to safeguard personal information from unauthorized access, alteration, or disclosure.</strong><br>
                        ● <strong>Risks:</strong> Despite our efforts, no method of transmission over the internet or electronic storage is entirely secure. Users share information at their own risk.
                    </ul>

                    <h5>5. Third-Party Links:</h5>
                    <ul>
                        ● <strong>Our website may contain links to third-party websites.</strong> We are not responsible for the privacy practices or content of these websites.
                    </ul>

                    <h5>6. Consent:</h5>
                    <ul>
                        <strong>By using our website or providing personal information, users consent to the terms outlined in this Privacy Policy.</strong>
                    </ul>

                    <h5>7. Children's Privacy:</h5>
                    <ul>
                        ● <strong>Our services are not directed at children under the age of 13.</strong> We do not knowingly collect personal information from individuals under this age group.
                    </ul>

                    <h5>8. Changes to Privacy Policy:</h5>
                    <ul>
                        ● <strong>We reserve the right to update or modify this Privacy Policy at any time.</strong> Changes will be effective immediately upon posting on our website.
                    </ul>

                    <hr>

                    <h4>Images Privacy Policy</h4>

                    <p><strong>This Privacy Policy outlines how we collect, use, disclose, and protect images submitted to us through our event management website.</strong></p>



                    <h5>1. Collection of Images:</h5>
                    <ul>
                        ● <strong>We may collect images from users through various channels, including:</strong>
                        <ul>
                            Direct uploads: Users may upload images to our website when registering for events, submitting testimonials, or participating in contests.<br>
                            Social media integration: Users may authorize us to access their social media accounts to retrieve and display images related to events or activities.
                        </ul>
                    </ul>

                    <h5>2. Types of Images Collected:</h5>
                    <ul>
                        ● <strong>Event Photos:</strong> These may include photographs taken during events organized or managed by us, such as conferences, seminars, or social gatherings.<br>
                        ● <strong>User Submissions:</strong> Users may voluntarily submit images for inclusion on our website, such as profile pictures, testimonials, or event-related content.
                    </ul>

                    <h5>3. Use of Images:</h5>
                    <ul>
                        ● <strong>We use images for the following purposes:</strong>
                        <ul>
                            Event Promotion: Images may be used to promote past, present, or future events on our website, social media channels, or marketing materials.<br>
                            Website Content: Images may be displayed on our website to enhance user experience, showcase event highlights, or feature user testimonials.<br>
                            Social Media Sharing: With user consent, images may be shared on our social media platforms to engage with our audience and promote our services.
                        </ul>
                    </ul>

                    <h5>4. Disclosure of Images:</h5>
                    <ul>
                        ● <strong>We do not sell or rent images to third parties.</strong><br>
                        ● <strong>We may disclose images in the following circumstances:</strong>
                        <ul>
                            With Consent: We may share images with third parties if we have obtained explicit consent from the individuals depicted in the images.<br>
                            Legal Obligations: We may disclose images if required to do so by law or in response to valid legal requests.
                        </ul>
                    </ul>

                    <h5>5. Image Security:</h5>
                    <ul>
                        ● <strong>We implement industry-standard security measures</strong> to protect images from unauthorized access, disclosure, alteration, or destruction.<br>
                        ● <strong>Access:</strong> Access to images is restricted to authorized personnel who require access for legitimate business purposes.
                    </ul>

                    <h5>6. User Rights:</h5>
                    <ul>
                        <strong>Users have the right to request access to, correction of, or deletion of their images</strong> in our possession, subject to legal and contractual obligations.
                    </ul>

                    <h5>7. Consent:</h5>
                    <ul>
                        ● <strong>By submitting images to our website, users consent</strong> to the terms outlined in this Privacy Policy and acknowledge that they have the necessary rights and permissions to share the images.
                    </ul>

                    <h5>8. Contact Us:</h5>
                    <ul>
                        <strong>For inquiries regarding this Privacy Policy or personal information management, please contact us at <a href="https://superiorevents.in/contact#">https://superiorevents.in/contact#</a>.</strong>
                    </ul>

                    <p>By using our services or visiting our website, you acknowledge that you have read and understood this Privacy Policy.</p>
                    <p><strong>Last Updated: 11/06/2024</strong></p>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('jscontent')

@endsection