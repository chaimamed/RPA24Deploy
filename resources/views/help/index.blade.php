@extends('layouts.app')
@section('title','Help Center')
@section('header','Help Center')
@section('subheader','Guides, how-tos, and troubleshooting for your apps')

@section('content')
<div class="grid grid-cols-12 gap-6">
  <!-- SIDEBAR -->
  <aside class="col-span-12 md:col-span-4 lg:col-span-3">
    <div class="card p-4 sticky top-6">
      <label class="label" for="toc-search">Search topics</label>
      <input id="toc-search" class="input mb-3" placeholder="Type to filter…">

      <nav id="toc" class="space-y-2">
        <!-- Group 1 -->
        <details class="group toc-group" data-key="getting-started" open>
          <summary class="flex cursor-pointer select-none items-center justify-between rounded-lg px-3 py-2 hover:bg-gray-50 text-sm font-semibold">
            <span>Getting started</span>
            <svg class="h-4 w-4 text-gray-500 group-open:rotate-180 transition-transform" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
          </summary>
          <ul class="mt-1 space-y-0.5 pl-2">
            <li><a href="#create-account" class="toc-link block rounded-md px-3 py-2 text-sm text-gray-700 hover:bg-gray-50">Create an Account</a></li>
            <li><a href="#dashboard-overview" class="toc-link block rounded-md px-3 py-2 text-sm text-gray-700 hover:bg-gray-50">Dashboard Overview</a></li>
            <li><a href="#downloads" class="toc-link block rounded-md px-3 py-2 text-sm text-gray-700 hover:bg-gray-50">Downloads</a></li>
          </ul>
        </details>

        <!-- Group 2 -->
        <details class="group toc-group" data-key="licenses-and-slots-management">
          <summary class="flex cursor-pointer select-none items-center justify-between rounded-lg px-3 py-2 hover:bg-gray-50 text-sm font-semibold">
            <span>Licenses & Slots Management</span>
            <svg class="h-4 w-4 text-gray-500 group-open:rotate-180 transition-transform" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
          </summary>
          <ul class="mt-1 space-y-0.5 pl-2">
            <li><a href="#licenses" class="toc-link block rounded-md px-3 py-2 text-sm text-gray-700 hover:bg-gray-50">Licenses</a></li>
            <li><a href="#slots" class="toc-link block rounded-md px-3 py-2 text-sm text-gray-700 hover:bg-gray-50">Slots</a></li>
          </ul>
        </details>

        <!-- Group 3 -->
        <details class="group toc-group" data-key="integrator">
          <summary class="flex cursor-pointer select-none items-center justify-between rounded-lg px-3 py-2 hover:bg-gray-50 text-sm font-semibold">
            <span>Integrator modules</span>
            <svg class="h-4 w-4 text-gray-500 group-open:rotate-180 transition-transform" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
          </summary>
          <ul class="mt-1 space-y-0.5 pl-2">
            <li><a href="#spectrum" class="toc-link block rounded-md px-3 py-2 text-sm text-gray-700 hover:bg-gray-50">Spectrum</a></li>
            <li><a href="#combination" class="toc-link block rounded-md px-3 py-2 text-sm text-gray-700 hover:bg-gray-50">Combination</a></li>
            <li><a href="#help" class="toc-link block rounded-md px-3 py-2 text-sm text-gray-700 hover:bg-gray-50">Help</a></li>
          </ul>
        </details>

        <!-- Group 4 -->
        <details class="group toc-group" data-key="troubleshooting">
          <summary class="flex cursor-pointer select-none items-center justify-between rounded-lg px-3 py-2 hover:bg-gray-50 text-sm font-semibold">
            <span>Troubleshooting</span>
            <svg class="h-4 w-4 text-gray-500 group-open:rotate-180 transition-transform" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
          </summary>
          <ul class="mt-1 space-y-0.5 pl-2">
            <li><a href="#connect" class="toc-link block rounded-md px-3 py-2 text-sm text-gray-700 hover:bg-gray-50">Coming soon</a></li>
          </ul>
        </details>
      </nav>
    </div>
  </aside>

  <!-- CONTENT -->
  <section class="col-span-12 md:col-span-8 lg:col-span-9 space-y-6">
    <!-- Article: Getting Started -->
    <article id="create-account" class="article card p-6">
      <h2 class="text-xl font-bold text-gray-900">Create an Account</h2>
      <p class="mt-1 text-sm text-gray-600">Create an account, Verify your email address and access your dashboard.</p>

      <ol class="mt-4 list-decimal pl-5 space-y-4">
        <li>
          On the navigation bar at the top, click on <span class="chip">Register</span>
          <figure class="mt-2">
            <img
              src="/help_screenshots/nav_register.png"
              class=" block max-w-full h-auto max-h-[500px] rounded-xl border shadow-sm"
              alt="Registration screen">
          </figure>
        </li>
        <li>
          Fill the registration form with your personal information and click on <span class="chip">Register</span>
          <figure class="mt-2">
            <img
              src="/help_screenshots/register.png"
              class="block max-w-full h-auto max-h-[500px] rounded-xl border shadow-sm"
              alt="Registration screen">
          </figure>
          <p class="mt-2 text-sm text-gray-600">
            <span class="chip mr-2">Optional</span>
            The fields <strong>Username</strong>, <strong>Phone</strong>, <strong>Date of birth</strong>,
            <strong>Occupation</strong>, and <strong>Society</strong> are not mandatory and can be left blank.
          </p>
        </li>


        <li>
          A verification email will be sent to the provided email address in the registration form and the following section will appear. If you did not receive the email, click on <span class="chip">Resend Verification Email</span>
          <figure class="mt-2">
            <img
                src="/help_screenshots/verification.png"
                class="block max-w-full h-auto max-h-[200px] rounded-xl border shadow-sm"
                alt="Registration screen">
          </figure>
            <div class="mt-2 flex items-start gap-2 rounded-xl border border-blue-200 bg-blue-50 p-3 text-sm text-blue-900">
              <svg class="mt-0.5 h-4 w-4 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"><circle cx="12" cy="12" r="10"/><path d="M12 8h.01M11 12h2v5h-2z"/></svg>
              <p>
                You won't get access to the dashbaord until you verify your email address.
              </p>
            </div>
        </li>

        <li>
          Find the verification mail sent to your email address and simppy click on <span class="chip">Verify Email Address</span>
          <figure class="mt-2">
            <img
              src="/help_screenshots/email.png"
              class="block max-w-full h-auto max-h-[400px] rounded-xl border shadow-sm"
              alt="Registration screen">
          </figure>
          <p class="mt-2 text-sm text-gray-600">
            And you're done! You will be automatically logged in and redirected to your dashboard.
          </p>
        </li>
      </ol>
    </article>

    <article id="dashboard-overview" class="article card p-6">
      <h2 class="text-xl font-bold text-gray-900">Dashboard Overview</h2>
      <p class="mt-1 text-sm text-gray-600">Manage profile informations, Licenses and Slots, all in one place.</p>

      <ol class="mt-4 list-decimal pl-5 space-y-4">
        <li>
          If not already logged in, on the navigation bar at the top, click on <span class="chip">Log in</span>
          <figure class="mt-2">
            <img
              src="/help_screenshots/nav_login.png"
              class=" block max-w-full h-auto max-h-[500px] rounded-xl border shadow-sm"
              alt="Registration screen">
          </figure>
        </li>
        <li>
          At the top of your dashbaord you will find your profile information section, if you want to edit any of them you can click on <span class="chip">Edit profile</span>
          <figure class="mt-2">
            <img
              src="/help_screenshots/profile_info.png"
              class="block max-w-full h-auto max-h-[500px] rounded-xl border shadow-sm"
              alt="Registration screen">
          </figure>
        </li>


        <li>
          Next is your licenses section. You will see for every one of our products, either a section to buy a license for this product where you can click on <span class="chip">Buy license</span> to continue the purchase process if you don't own any license for this product, or all the details of your license and slots assoscaited with this product if you do own a license for it already. To buy slots, simply click on <span class="chip">Buy slots</span> and continue with the process.
          <figure class="mt-2">
            <img
                src="/help_screenshots/buy_license.png"
                class="block max-w-full h-auto max-h-[150px] rounded-xl border shadow-sm"
                alt="Registration screen">
          </figure>
          <figure class="mt-2">
            <img
                src="/help_screenshots/license_info.png"
                class="block max-w-full h-auto max-h-[400px] rounded-xl border shadow-sm"
                alt="Registration screen">
          </figure>
        </li>

        <li>
          Next is the Slots redeem section. If someone is willing to, he can offer you his master key that you can paste in the field shown down below and get you a free slot ! To do so, after pasting the master key, simply click on <span class="chip">Send request</span> and the request will be sent to the owner of the master key for approval. If you have any requests pending approval, you will see them in this section as well as it's shown in the picture down below and if you wish can cacel any reqeust by clicking on <span class="chip">Cancel</span>
          <figure class="mt-2">
            <img
                src="/help_screenshots/master_key_section.png"
                class="block max-w-full h-auto max-h-[400px] rounded-xl border shadow-sm"
                alt="Registration screen">
          </figure>
        </li>

        <li>
          Here you can see your slots section. You can view every slot you have for every product, both the ones you bought and the ones you have been gifted. You can also filter by Product and by Module, more information about this section are available in "Slots Management" rubric.
          <figure class="mt-2">
            <img
                src="/help_screenshots/slots.png"
                class="block max-w-full h-auto max-h-[400px] rounded-xl border shadow-sm"
                alt="Registration screen">
          </figure>
        </li>

        <li>
         Finally you can see Slots Requests section here. If someone sent you a request to redeem one of your slots using your master key, you will see it here and you can either approve it by clicking on <span class="chip">Approve</span> or reject it by clicking on <span class="chip">Reject</span>
          <figure class="mt-2">
            <img
                src="/help_screenshots/slots_requests.png"
                class="block max-w-full h-auto max-h-[400px] rounded-xl border shadow-sm"
                alt="Registration screen">
          </figure>
        </li>
      </ol>
    </article>

    <article id="downloads" class="article card p-6">
      <h2 class="text-xl font-bold text-gray-900">Downloads</h2>
      <p class="mt-1 text-sm text-gray-600">Get the latest versions of our products</p>

      <ol class="mt-4 list-decimal pl-5 space-y-4">
        <li>
          On the navigation bar at the top, click on <span class="chip">Downloads</span>
          <figure class="mt-2">
            <img
              src="/help_screenshots/navbar_download.png"
              class=" block max-w-full h-auto max-h-[500px] rounded-xl border shadow-sm"
              alt="Registration screen">
          </figure>
        </li>
        <li>
          At the top you can filter by product to get only the versions of the product you're looking for ordered from latest to oldest. For each version, you can see if it's stable or not, the release date of it and the size of it. By clicking on the <span class="chip">Download</span> button you can start downloading the version you selected.
          <figure class="mt-2">
            <img
              src="/help_screenshots/download.png"
              class="block max-w-full h-auto max-h-[500px] rounded-xl border shadow-sm"
              alt="Registration screen">
          </figure>
        </li>


        <li>
          If you want to read about what changed in a particular version, you can click on the down arrow at the right to expand the changelog page for that version.
          <figure class="mt-2">
            <img
                src="/help_screenshots/version_details.png"
                class="block max-w-full h-auto max-h-[300px] rounded-xl border shadow-sm"
                alt="Registration screen">
          </figure>
        </li>

        <li>
          If you scroll down the bottom of the page, you can find system requirements to run our products without any issues.
          <figure class="mt-2">
            <img
              src="/help_screenshots/system_requirements.png"
              class="block max-w-full h-auto max-h-[400px] rounded-xl border shadow-sm"
              alt="Registration screen">
          </figure>
        </li>
      </ol>
    </article>

    <!-- Article: Licenses and Slots Management -->
    <article id="licenses" class="article card p-6">
      <h2 class="text-xl font-bold text-gray-900">Licenses</h2>
      <p class="mt-1 text-sm text-gray-600">Buy, Extend and Renew your licenses.</p>

      <ol class="mt-4 list-decimal pl-5 space-y-4">
        <li>
          In your dashboard, if you don't have any license for a product, you will see a section to buy a license for this product where you can click on <span class="chip">Buy license</span> to continue the purchase process.
          <figure class="mt-2">
            <img
              src="/help_screenshots/buy_product_license.png"
              class=" block max-w-full h-auto max-h-[500px] rounded-xl border shadow-sm"
              alt="Registration screen">
          </figure>
        </li>
        <li>
          On the buy license modal that pops up, select the number of months you want to buy the license for, number of slots you want for each module and you will see the total price calculated automatically at the bottom.
          <figure class="mt-2">
            <img
              src="/help_screenshots/buy_license_modal.png"
              class="block max-w-full h-auto max-h-[500px] rounded-xl border shadow-sm"
              alt="Registration screen">
          </figure>
          <div class="mt-2 flex items-start gap-2 rounded-xl border border-blue-200 bg-blue-50 p-3 text-sm text-blue-900">
              <svg class="mt-0.5 h-4 w-4 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"><circle cx="12" cy="12" r="10"/><path d="M12 8h.01M11 12h2v5h-2z"/></svg>
              <p>
                At least one slot must be purchased to proceed with the license purchase.
              </p>
          </div>
        </li>


        <li>
          After specefying the license details, proceed to payment via Baridimob to the account which informations are shown in the payment page and attach the receipt by clicking on <span class="chip">Choose File</span>. You can add an optional comment if you have an important remark to the admins that has to do with the payment. When you're done, simpky click on <span class="chip">Send</span> to send your purchase request.
          <figure class="mt-2">
            <img
                src="/help_screenshots/payment.png"
                class="block max-w-full h-auto max-h-[270px] rounded-xl border shadow-sm"
                alt="Registration screen">
          </figure>
          <div class="mt-2 flex items-start gap-2 rounded-xl border border-blue-200 bg-blue-50 p-3 text-sm text-blue-900">
              <svg class="mt-0.5 h-4 w-4 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"><circle cx="12" cy="12" r="10"/><path d="M12 8h.01M11 12h2v5h-2z"/></svg>
              <p>
                The uploaded receipt must clearly show the amount paid, the date of payment and the sender details.
                The uploaded file must be in one of the following formats: .jpg, .png, .pdf
              </p>
          </div>
        </li>

        <li>
          Once your request to buy a license is sent, it will now be in a pending state until an admin reviews it and either approves or rejects it. You can see your pending request in the same section where you bought the license. As long as it hasn't been approved yet, you can cancel it by clicking on <span class="chip">Cancel request</span>
          <figure class="mt-2">
            <img
              src="/help_screenshots/buy_license_sent.png"
              class="block max-w-full h-auto max-h-[400px] rounded-xl border shadow-sm"
              alt="Registration screen">
          </figure>
        </li>

        <li>
          Once your request to buy a license is accepted, you will have a license for the specefic product you bought a license for associated with your account and can see the details of this license in the same section where you bought the license along with the slots assoscaited with it. Now you can also see a <span class="chip">Buy slots</span> button at the bottom.To know more about the 'Master Key' and the Buy slots button, please visit the Slots rubric.
          <figure class="mt-2">
            <img
              src="/help_screenshots/license_bought.png"
              class="block max-w-full h-auto max-h-[400px] rounded-xl border shadow-sm"
              alt="Registration screen">
          </figure>
        </li>

        <li>
          When there will be only 30 days left before your license expires, you will see a notification in your dashboard under license information. To extend it, simply click on the <span class="chip">Extend license</span> button.
          <figure class="mt-2">
            <img
              src="/help_screenshots/extend_license.png"
              class="block max-w-full h-auto max-h-[400px] rounded-xl border shadow-sm"
              alt="Registration screen">
          </figure>
        </li>

        <li>
          In the extend license modal that pops up, you can see at the top you current license's information.
          <figure class="mt-2">
            <img
              src="/help_screenshots/extend_license_period.png"
              class="block max-w-full h-auto max-h-[400px] rounded-xl border shadow-sm"
              alt="Registration screen">
          </figure>
        </li>

        <li>
          The rest is similar to the buy license modal, you select the number of months you want to extend your license for, number of slots you want for each module and you will see the total price calculated automatically at the bottom. The only additional thing here is that you get to choose whether you want the changed to apply now or when your license completely expires. After that you proceed to payment the same way as when buying a license and await admin approval. You can also cancel at anytime your pending extend request before it's approved by clicking on <span class="chip">Cancel request</span>
          <figure class="mt-2">
            <img
              src="/help_screenshots/extend_license_modal.png"
              class="block max-w-full h-auto max-h-[700px] rounded-xl border shadow-sm"
              alt="Registration screen">
          </figure>
        </li>

        <li>
          When your licese completely expires, you will see a notification in your dashboard under license information. To renew it, simply click on the <span class="chip">Renew license</span> button. The rest of the process is exactly the same as extending a license except that you don't have the option to choose when the changes apply since your license is already expired.
          <figure class="mt-2">
            <img
              src="/help_screenshots/license_expired.png"
              class="block max-w-full h-auto max-h-[400px] rounded-xl border shadow-sm"
              alt="Registration screen">
          </figure>
        </li>
      </ol>
    </article>

    <article id="slots" class="article card p-6">
      <h2 class="text-xl font-bold text-gray-900">Slots</h2>
      <p class="mt-1 text-sm text-gray-600">Buy and Manage your Slots</p>

      <ol class="mt-4 list-decimal pl-5 space-y-4">
        <li>
          In order to buy slots for a product, in your dashboard under the license section of the product you want to buy slots for, click on <span class="chip">Buy slots</span>
          <figure class="mt-2">
            <img
              src="/help_screenshots/license_info.png"
              class=" block max-w-full h-auto max-h-[400px] rounded-xl border shadow-sm"
              alt="Registration screen">
          </figure>
        </li>
        <li>
          The buy slots modal that pops up should be familiar to you by now since it's similar to the buy license modal, simply select the number of slots you want for each module and you will see the total price calculated automatically at the bottom. After that you proceed to payment the same way as when buying a license and await admin approval. You can also cancel at anytime your pending buy slots request before it's approved by clicking on <span class="chip">Cancel request</span>
          <figure class="mt-2">
            <img
              src="/help_screenshots/buy_slot.png"
              class="block max-w-full h-auto max-h-[500px] rounded-xl border shadow-sm"
              alt="Registration screen">
          </figure>
          <div class="mt-2 flex items-start gap-2 rounded-xl border border-blue-200 bg-blue-50 p-3 text-sm text-blue-900">
              <svg class="mt-0.5 h-4 w-4 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"><circle cx="12" cy="12" r="10"/><path d="M12 8h.01M11 12h2v5h-2z"/></svg>
              <p>
                The period is automatically set to match your current license's expiration date.
              </p>
          </div>
        </li>


        <li>
          After your request gets approved, the slots you bought will be added to your account and you can see them in the slots section of your dashboard. When newly bought, a slot is in a "free" status meaning that it's still not assigned to any user yet. To assign it to a user, simply click on <span class="chip">Assign</span> button next to the slot you want to assign.
          <figure class="mt-2">
            <img
                src="/help_screenshots/slots_initial.png"
                class="block max-w-full h-auto max-h-[270px] rounded-xl border shadow-sm"
                alt="Registration screen">
          </figure>
        </li>

        <li>
          Once you click on assign, a modal will pop up giving you two options, either assing it to yourself by clicking on <span class="chip">Assign to me</span> or assign it to another user by copying the master key shown and sending it to the user you want to assign the slot to. We will cover how the master key works in details further below.
          <figure class="mt-2">
            <img
              src="/help_screenshots/assign_slot.png"
              class="block max-w-full h-auto max-h-[300px] rounded-xl border shadow-sm"
              alt="Registration screen">
          </figure>
        </li>

        <li>
          Once assigned to a user, the slot status will change from "free" to "assigned" and you will no longer be able to assign it to another user unless you first revoke it by clicking on <span class="chip">Revoke</span> button next to the slot you want to unassign and it will pass to "free" status. If you are the owner of the slot, you can revoke slots as much as you want at any time. 
          <figure class="mt-2">
            <img
              src="/help_screenshots/slot_assigned.png"
              class="block max-w-full h-auto max-h-[400px] rounded-xl border shadow-sm"
              alt="Registration screen">
          </figure>
          However, if you do not own the slot and it was assigned to you using a master key, you won't be able to see the <span class="chip">Revoke</span> button. The only thing you can do is to ask for a "PC Change" once the slot is "active", we will cover activating slots later. You can only freely ask for a "PC Change" once by clicking on <span class="chip">Change PC</span>. Any subsequent "PC change" request will require the owner's approval. You can cancel the request anytime by clicking on <span class="chip">Cancel</span> as shown below.
          <figure class="mt-2">
            <img
              src="/help_screenshots/change_pc.png"
              class="block max-w-full h-auto max-h-[400px] rounded-xl border shadow-sm"
              alt="Registration screen">
          </figure>
                    <figure class="mt-2">
            <img
              src="/help_screenshots/change_pc_pending.png"
              class="block max-w-full h-auto max-h-[400px] rounded-xl border shadow-sm"
              alt="Registration screen">
          </figure>
        </li>

        <li>
          The slot owner on his side will see the pending requests in the pc change requests section of his dashboard where he can either approve it by clicking on <span class="chip">Approve</span> or reject it by clicking on <span class="chip">Reject</span>. Approving the request will switch the slot's status to "assigned" allowwing the user who requested the change to use it on his new PC.
          <figure class="mt-2">
            <img
              src="/help_screenshots/pc_change_request.png"
              class="block max-w-full h-auto max-h-[400px] rounded-xl border shadow-sm"
              alt="Registration screen">
          </figure>
        </li>

        <li>
          Now "assigned" slots do not mean they active yet, they simply mean they are assigned to a user. To activate a slot and bind it to a unique device, the user must simply log in to the software. The software will automatically detected any slot that has an "assigned" status waiting to be activated and will activate it on the current device. Once activated, the slot status will change from "assigned" to "active" and will be bound to the unique device ID of the device where it was activated. An active slot cannot be used on another device unless first revoked by the owner.
          <figure class="mt-2">
            <img
              src="/help_screenshots/change_pc.png"
              class="block max-w-full h-auto max-h-[400px] rounded-xl border shadow-sm"
              alt="Registration screen">
          </figure>
        </li>

        <li>
          Now let's tackle how "Master keys" work. When you buy a license, you're automatically assigned a code called "Master key" for each pack of this license. You can find all your master keys under your license information section in your dashboard as shown below.
          <figure class="mt-2">
            <img
              src="/help_screenshots/master_keys.png"
              class="block max-w-full h-auto max-h-[400px] rounded-xl border shadow-sm"
              alt="Registration screen">
          </figure>
          If you want to gift a slot to another person you simply copy the master key of the pack you want to gift and send it to the person you want to gift the slot to.
        </li>

        <li>
          The person who you want to gift the slot to, must paste the master key you sent him in the "Have a Master Key?" section of his dashboard and click on <span class="chip">Send request</span> to send you a request to redeem one of your slots.
          <figure class="mt-2">
            <img
              src="/help_screenshots/master_key_pasted.png"
              class="block max-w-full h-auto max-h-[200px] rounded-xl border shadow-sm"
              alt="Registration screen">
          </figure>
          The requester will see his pending requests in the same section and can cancel them anytime before approval by clicking on <span class="chip">Cancel</span> as shown below
          <figure class="mt-2">
            <img
              src="/help_screenshots/master_key_pending.png"
              class="block max-w-full h-auto max-h-[200px] rounded-xl border shadow-sm"
              alt="Registration screen">
          </figure>
        </li>

        <li>
          On your side as the owner of the master key, you will see the pending requests in the slots requests section of your dashboard where you can either approve it by clicking on <span class="chip">Approve</span> or reject it by clicking on <span class="chip">Reject</span>. Approving the request will assign one of your free slots to the requester and change the slot status to "assigned" allowwing the requester to use it on his device.
          <figure class="mt-2">
            <img
              src="/help_screenshots/master_key_request.png"
              class="block max-w-full h-auto max-h-[200px] rounded-xl border shadow-sm"
              alt="Registration screen">
          </figure>
        </li>
      </ol>
    </article>

    <!-- Article: Integrator -->
    <article id="spectrum" class="article card p-6">
      <h2 class="text-xl font-bold text-gray-900">Spectrum</h2>
      <p class="mt-1 text-sm text-gray-600">Change Later</p>

      <ol class="mt-4 list-decimal pl-5 space-y-4">
        <li>
          Important ! Before you launch integrator, make sure you got <span class="chip">Robot Structural Analysis</span> and <span class="chip">Autodesk Access</span> up and running before that. On <span class="chip">Robot Structural Analysis</span>, open a project first as shown below.
          <figure class="mt-2">
            <img
              src="/help_screenshots/robot.png"
              class=" block max-w-full h-auto max-h-[400px] rounded-xl border shadow-sm"
              alt="Registration screen">
          </figure>
        </li>
        <li>
          Now in integrator, under <span class="chip">Spectrum Analysis</span> Module, select your parameters however you want and give a name to your spectrum as shown below.
          <figure class="mt-2">
            <img
              src="/help_screenshots/spectrum.png"
              class="block max-w-full h-auto max-h-[350px] rounded-xl border shadow-sm"
              alt="Registration screen">
          </figure>
          When you're done, simply click on <span class="chip">Export Spectrum to Robot</span> to continue with Robot Structural Analysis or click on <span class="chip">Save Spectrum to File</span> to generate two files, one for the X-axis points and one for the Y-axis points. 
          <figure class="mt-2">
            <img
              src="/help_screenshots/spectrum_buttons.png"
              class="block max-w-full h-auto max-h-[350px] rounded-xl border shadow-sm"
              alt="Registration screen">
          </figure>
        </li>


        <li>
          If you clicked on <span class="chip">Export Spectrum to Robot</span>, Wait to see the progress bar fully filled with a <span class="chip">Export Completed Successfully</span> message as shown below, this means the spectrum was successfully exported to Robot Structural Analysis.
          <figure class="mt-2">
            <img
                src="/help_screenshots/spectrum_export_complete.png"
                class="block max-w-full h-auto max-h-[270px] rounded-xl border shadow-sm"
                alt="Registration screen">
          </figure>
          Now you can find the exported spectrun data in Robot Structural Analysis as shown below.
          <figure class="mt-2">
            <img
                src="/help_screenshots/spectrum_data_robot.png"
                class="block max-w-full h-auto max-h-[270px] rounded-xl border shadow-sm"
                alt="Registration screen">
          </figure>
        </li>
      </ol>
    </article>

    <article id="combination" class="article card p-6">
      <h2 class="text-xl font-bold text-gray-900">Combination</h2>
      <p class="mt-1 text-sm text-gray-600">Change Later</p>

      <ol class="mt-4 list-decimal pl-5 space-y-4">
        <li>
          Important ! Before you launch integrator, make sure you got <span class="chip">Robot Structural Analysis</span> and <span class="chip">Autodesk Access</span> up and running before that. On <span class="chip">Robot Structural Analysis</span>, open a project first as shown below.
          <figure class="mt-2">
            <img
              src="/help_screenshots/robot.png"
              class=" block max-w-full h-auto max-h-[400px] rounded-xl border shadow-sm"
              alt="Registration screen">
          </figure>
        </li>
        <li>
          Now in integrator, under <span class="chip">Load Combinations</span> Module, first click on <span class="chip">Get Cases</span> Button to import all load cases from Robot Structural Analysis.
          <figure class="mt-2">
            <img
              src="/help_screenshots/get_cases.png"
              class="block max-w-full h-auto max-h-[350px] rounded-xl border shadow-sm"
              alt="Registration screen">
          </figure>
          When your cases are loaded, you can check them on the loaded cases table and include which ones you want in the combination by checking the checkbox next to them as shown below.
          <figure class="mt-2">
            <img
              src="/help_screenshots/loaded_cases.png"
              class="block max-w-full h-auto max-h-[350px] rounded-xl border shadow-sm"
              alt="Registration screen">
          </figure>
        </li>


        <li>
          After selecting the cases you want to include, you want to check which options to select for the combination generation as shown below.
          <figure class="mt-2">
            <img
                src="/help_screenshots/generation_options.png"
                class="block max-w-full h-auto max-h-[270px] rounded-xl border shadow-sm"
                alt="Registration screen">
          </figure>
          When you get all your generation options set, simply click on <span class="chip">Generate Combinations</span> to continue.
          <figure class="mt-2">
            <img
                src="/help_screenshots/generate_combinations.png"
                class="block max-w-full h-auto max-h-[270px] rounded-xl border shadow-sm"
                alt="Registration screen">
          </figure>
          You will find the gennerated combinations in the <span class="chip">Generated Combinations</span> table as shown below.
          <figure class="mt-2">
            <img
                src="/help_screenshots/generated_combinations.png"
                class="block max-w-full h-auto max-h-[270px] rounded-xl border shadow-sm"
                alt="Registration screen">
          </figure>
        </li>

        <li>
          Finally you can click on <span class="chip">Export Combinations to Robot</span> to export the generated combinations to Robot Structural Analysis.
          <figure class="mt-2">
            <img
                src="/help_screenshots/combination_export.png"
                class="block max-w-full h-auto max-h-[270px] rounded-xl border shadow-sm"
                alt="Registration screen">
          </figure>
          Wait for the progress bar to be fully filled with a <span class="chip">Ready</span> message as shown below, this means the combinations were successfully exported to Robot Structural Analysis.
          <figure class="mt-2">
            <img
                src="/help_screenshots/combination_progress_bar.png"
                class="block max-w-full h-auto max-h-[270px] rounded-xl border shadow-sm"
                alt="Registration screen">
          </figure>
          And you're done! Now you can find the exported combinations in Robot Structural Analysis as shown below.
          <figure class="mt-2">
            <img
                src="/help_screenshots/combinations.png"
                class="block max-w-full h-auto max-h-[270px] rounded-xl border shadow-sm"
                alt="Registration screen">
          </figure>
        </li>
      </ol>
    </article>

    <article id="help" class="article card p-6">
      <h2 class="text-xl font-bold text-gray-900">Help</h2>
      <p class="mt-1 text-sm text-gray-600">Find more help about integrator modules</p>

      <ol class="mt-4 list-decimal pl-5 space-y-4">
        <li>
          You can head into the <span class="chip">Help</span> section of integrator to find more detailed help about each module of integrator as shown below.
          <figure class="mt-2">
            <img
              src="/help_screenshots/help_spectrum.png"
              class=" block max-w-full h-auto max-h-[300px] rounded-xl border shadow-sm"
              alt="Registration screen">
          </figure>
          <figure class="mt-2">
            <img
              src="/help_screenshots/help_combination.png"
              class=" block max-w-full h-auto max-h-[350px] rounded-xl border shadow-sm"
              alt="Registration screen">
          </figure>
          And if you need any kind of assitance, you can always reach out to us via the contact informations provided in the section below.
          <figure class="mt-2">
            <img
              src="/help_screenshots/help_contact.png"
              class=" block max-w-full h-auto max-h-[250px] rounded-xl border shadow-sm"
              alt="Registration screen">
          </figure>
        </li>
      </ol>
    </article>

    <!-- Article: Troubleshooting -->
  </section>
</div>

<!-- Page-local styles -->
<style>
  .toc-link.active{ background:#eef2ff; color:#1e40af; font-weight:600; }
  .screenshot{
    border:1px solid rgba(15,23,42,.08);
    border-radius:12px;
    box-shadow:0 8px 24px rgba(2,8,20,.06);
    background:
      linear-gradient(#f8fafc,#f8fafc) top/100% 36px no-repeat,
      linear-gradient(90deg,#e5e7eb 20px, transparent 0) 16px 12px/120px 12px no-repeat,
      linear-gradient(#fff,#fff) 0 36px/100% calc(100% - 36px) no-repeat;
    height:0; padding-bottom:56.25%; position:relative;
  }
  .screenshot:before{
    content:"Replace with real screenshot";
    position:absolute; inset:0; display:flex; align-items:center; justify-content:center;
    color:#94a3b8; font-size:.9rem;
  }
  .caption{ margin-top:.5rem; font-size:.8rem; color:#64748b }
</style>

<!-- Interaction: TOC persistence, filter, single-article mode -->
<script>
(function(){
  const groups = document.querySelectorAll('.toc-group');
  const links  = [...document.querySelectorAll('.toc-link')];
  const search = document.getElementById('toc-search');
  const articles = [...document.querySelectorAll('.article')];
  const STORAGE = 'help_toc_open_v1';

  // Restore <details> open state
  const openState = JSON.parse(localStorage.getItem(STORAGE) || '{}');
  groups.forEach(d => { if(openState[d.dataset.key]) d.setAttribute('open',''); });

  // Persist on toggle
  groups.forEach(d => d.addEventListener('toggle', () => {
    openState[d.dataset.key] = d.open;
    localStorage.setItem(STORAGE, JSON.stringify(openState));
  }));

  // Single-article show/hide
  function show(id){
    articles.forEach(a => a.classList.toggle('hidden', a.id !== id));
    links.forEach(l => l.classList.toggle('active', l.getAttribute('href') === '#'+id));
    if (!location.hash || location.hash.substring(1) !== id) history.replaceState(null, '', '#'+id);
    // auto-open the parent group when navigating via hash:
    const anchor = document.querySelector(`a.toc-link[href="#${id}"]`);
    const parentDetails = anchor && anchor.closest('details');
    if (parentDetails && !parentDetails.open){ parentDetails.open = true; }
  }

  // Click handlers
  links.forEach(l => l.addEventListener('click', (e) => {
    e.preventDefault();
    show(l.getAttribute('href').substring(1));
  }));

  // Filter TOC
  search.addEventListener('input', () => {
    const q = search.value.trim().toLowerCase();
    groups.forEach(d => {
      let any = false;
      d.querySelectorAll('.toc-link').forEach(a => {
        const match = a.textContent.toLowerCase().includes(q);
        a.parentElement.classList.toggle('hidden', !match);
        if (match) any = true;
      });
      d.classList.toggle('hidden', !any);
    });
  });

  // Initial article (hash or default)
  const initial = (location.hash || '#create-account').substring(1);
  show(initial);
})();
</script>
@endsection
