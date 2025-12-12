<template>
    <form @submit.prevent="sendMessage">
        <div v-if="success" class="alert alert-success mt-3" role="alert">
            Message sent successfully!
        </div>

        <div class="mb-3">
            <label class="form-label">Name</label>
            <input v-model="name" type="text" class="form-control" placeholder="Please enter your name" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input v-model="email" type="email" class="form-control" placeholder="Please enter your email" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Message</label>
            <textarea v-model="message" class="form-control" placeholder="Please enter your message" rows="4" required></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Send Message</button>
    </form>
</template>

<script>
export default {
    name: "ContactForm",
    data() {
        return {
            name: "",
            email: "",
            message: "",
            success: false,
        };
    },
    methods: {
        sendMessage() {
            this.success = true;
            this.name = "";
            this.email = "";
            this.message = "";
        }
    }
};
</script>
