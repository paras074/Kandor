<?php $get_partner_tc = \App\Models\Privacy_policy_and_terms::where('type', 'partner_terms')->first() ?>
<x-kandorguest-layout>
  <section class="faq-container partner_tc user_pp">
    <div class="container">
      @if($get_partner_tc->content){!! $get_partner_tc->content !!}@endif 
      <!-- ========= comment here start ======== -->
       <!--<h1 class="trm">Terms & Conditions</h1>
      <p>This Partner Agreement Form ("Agreement") is made and entered into between Kandor, an online wellness marketplace platform operated by Body Corporate, a trading name of Body Collective Ltd ("Kandor"), and the individual or entity identified below as the "Partner."</p>
      <ul class="SG">
        <li class="sgLi">
          <div class="boxer">
            <h3>1. Definitions</h3>
            <ul class="df">
              <li><span class="lisiting">1.1</span> "Kandor" refers to the online wellness marketplace platform operated by Body Corporate, a trading name of Body Collective Ltd. </li>
              <li><span class="lisiting">1.2</span> "Partner" refers to the individual or entity who wishes to sell their products or services on Kandor.</li>
              <li><span class="lisiting">1.3</span> "User" refers to the individuals or entities who purchase products or services from the Partner through Kandor.</li>
            </ul>
          </div>
        </li>
        <li class="sgLi">
          <div class="boxer">
            <h3>2. Agreement Scope</h3>
            <ul class="df">
              <li><span class="lisiting">2.1</span> This Agreement establishes the terms and conditions under which the Partner can sell their products or services on Kandor. </li>
              <li><span class="lisiting">2.2</span> The Partner acknowledges and agrees that they are an independent contractor and not an employee, agent, or representative of Kandor or Body Collective Ltd.</li>
            </ul>
          </div>
        </li>
        <li class="sgLi">
          <div class="boxer">
            <h3>3. Commissions and Payments</h3>
            <ul class="df">
              <li><span class="lisiting">3.1</span> Partners shall receive 70% of the total sales value (including taxes and fees) for each product or service sold through Kandor. </li>
              <li><span class="lisiting">3.2</span> Kandor shall absorb all transaction costs related to the sale of the Partner's products or services, including payment processing fees. </li>
              <li><span class="lisiting">3.3</span> Payments to the Partner shall be made instantly into their Kandor account. </li>
              <li><span class="lisiting">3.4</span> Partners may choose to receive their funds through two methods:
                <ol class="ml-4">
                  <li><span class="lisiting">(I) </span> Stripe Account: Partners have the option to receive their funds at any time through their integrated Stripe account. Upon initiating the transfer, funds will be deposited directly into the designated Stripe account associated with the partner's Kandor account. </li>
                  <li><span class="lisiting">(II)</span> Monthly Bank Transfer: Alternatively, partners may opt to receive their funds on a monthly basis via bank transfer. Funds will be transferred to the partner's designated bank account on the 7th of each month, with the total amount earned during the previous month.
                  </li>
                </ol>
              </li>

              <br>

              <li>Partners shall indicate their preferred method of fund disbursement upon entering into this agreement and may modify their selection at any time by providing written notice to Kandor.</li>

            </ul>
          </div>
        </li>
        <li class="sgLi">
          <div class="boxer">
            <h3>4. Orders, Bookings, Cancellations & Disputes</h3>
            <ul class="df">
              <li><span class="lisiting">4.1</span> Kandor shall manage all order disputes between Partners and Users. Disputes shall be resolved within 5 working days from the date of the order. If no dispute is made by the User within this time, the Partner will be paid as agreed upon in Section 3.</li>
              <li><span class="lisiting">4.2</span> If there is a dispute between the Partner and a User regarding an order or purchase, the User has 5 working days from the date of the booking to bring the dispute to Kandor's attention.</li>
              <li><span class="lisiting">4.3</span> In the event of a dispute, if the Partner's cancellation terms and conditions are unclear or not specified, Kandor will use the default order cancellation terms stated in Sections 4.4 and 4.5 to resolve the dispute.</li>
              <li><span class="lisiting">4.4</span> If a User cancels their order or purchase within 24 hours of the scheduled event, they will be charged the full cost, and the Partner will receive their payment as agreed upon in Section 3.</li>
              <li><span class="lisiting">4.5</span> If a Partner cancels an order or purchase outside of 24 hours of the scheduled event, all fees paid by the User will be returned, and the Partner shall not receive any payment for the cancelled booking.</li>
              <li><span class="lisiting">4.6</span> Kandor shall promptly investigate and resolve any disputes in a fair and impartial manner. The decision of Kandor in resolving the dispute shall be final and binding on all parties.</li>
            </ul>
          </div>
        </li>

        <li class="sgLi">
          <div class="boxer">
            <h3>5. Product and Service Listings</h3>
            <ul class="df">
              <li><span class="lisiting">5.1</span> The Partner is responsible for creating accurate and detailed listings for their products or services on Kandor.</li>
              <li><span class="lisiting">5.2</span> The Partner shall ensure that all product or service information, including descriptions, prices, and images, is accurate, up-to-date, and in compliance with applicable laws and regulations.</li>
              <li><span class="lisiting">5.3</span> Kandor reserves the right to review and approve all product or service listings before they are made publicly available on the platform.</li>
              <li><span class="lisiting">5.4</span> All Partners will provide up-to-date, valid qualifications, certificates, and insurance documents to legally operate their business.</li>
              <li><span class="lisiting">5.5</span> Kandor & Body Corporate will not accept responsibility for any User claims and liabilities towards Partners. The Partner accepts full responsibility for User claims and liabilities to reach an honest resolution.</li>
            </ul>
          </div>
        </li>

        <li class="sgLi">
          <div class="boxer">
            <h3>6. Customer Service</h3>
            <ul class="df">
              <li><span class="lisiting">6.1</span> The Partner agrees to provide timely and professional customer service to all users who purchase their products or services through Kandor.</li>
              <li><span class="lisiting">6.2</span> The Partner agrees to contact Users who purchase their services through Kandor within 24 hours to book their order into their schedule.</li>
              <li><span class="lisiting">6.3</span> The Partner shall promptly accept or reject Kandor orders within 24 hours of receiving order confirmation emails. Where orders have not been accepted or rejected during this time period, Kandor has the right to auto-cancel the order and return funds to the User.</li>
              <li><span class="lisiting">6.4</span> The Partner shall promptly respond to user enquiries, concerns, or disputes within a reasonable timeframe of 48 hours.</li>
              <li><span class="lisiting">6.5</span> In the event of a user dispute, Kandor may, at its discretion, withhold or refund payment to the Partner until the dispute is resolved.</li>
            </ul>
          </div>
        </li>

        <li class="sgLi">
          <div class="boxer">
            <h3>7. Intellectual Property</h3>
            <ul class="df">
              <li><span class="lisiting">7.1</span> The Partner represents and warrants that they have the necessary rights, licenses, or permissions to sell the products or services listed on Kandor.</li>
              <li><span class="lisiting">7.2</span> The Partner retains all intellectual property rights in their products or services.</li>
              <li><span class="lisiting">7.3</span> Kandor is granted a non-exclusive, royalty-free, worldwide license to use the Partner's intellectual property solely for the purpose of promoting and marketing the Partner's products or services on the Kandor platform.</li>
            </ul>
          </div>
        </li>

        <li class="sgLi">
          <div class="boxer">
            <h3>8. Termination</h3>
            <ul class="df">
              <li><span class="lisiting">8.1</span> Either party may terminate this Agreement at any time by providing written notice to the other party. </li>
              <li><span class="lisiting">8.2</span> In the event of termination, the Partner shall be entitled to receive any unpaid funds in their Kandor account for sales made prior to the termination date, subject to any applicable deductions or reserves.</li>
            </ul>
          </div>
        </li>
        <li class="sgLi">
          <div class="boxer">
            <h3>9. Limitation of Liability and Disclaimer</h3>
            <ul class="df">
              <li><span class="lisiting">9.1</span> Kandor and Body Corporate, a trading name of Body Collective Ltd, shall not be responsible for the Partner's orders, bookings, sales, or any outcomes related to their products or services on the Kandor platform.</li>
              <li><span class="lisiting">9.2</span> Kandor and Body Corporate do not guarantee any level of orders, bookings, sales, or revenue for the Partner.</li>
              <li><span class="lisiting">9.3</span> The Partner acknowledges and agrees that their participation on the Kandor platform is at their own risk, and Kandor and Body Corporate shall not be liable for any losses, damages, or liabilities arising from the Partner's use of the platform.</li>
              <li><span class="lisiting">9.4</span> The Partner agrees to indemnify and hold harmless Kandor and Body Corporate, their officers, directors, employees, and agents, from and against any and all claims, liabilities, damages, losses, costs, and expenses, including reasonable legal fees, arising out of or in connection with the Partner's use of the Kandor platform.</li>
            </ul>
          </div>
        </li>
        <li class="sgLi">
          <div class="boxer">
            <h3>10. Governing Law and Dispute Resolution</h3>
            <ul class="df">
              <li><span class="lisiting">10.1</span> This Agreement shall be governed by and construed in accordance with the laws of England and Wales.
              </li>
              <li><span class="lisiting">10.2</span> Any dispute arising out of or in connection with this Agreement shall be resolved by arbitration in accordance with the rules of the London Court of International Arbitration (LCIA).</li>
            </ul>
          </div>
        </li>
      </ul>-->
      <!-- ========= comment here end ======== -->

    </div>
  </section>
  <style>
    .df {
      list-style-type: none !important;
    }

    .lisiting {
      font-weight: 900 !important;
      font-size: 15px;
    }
  </style>
</x-kandorguest-layout>