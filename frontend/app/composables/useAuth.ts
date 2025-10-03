export const useAuth = () => {
  const user = useState<any>("user", () => null);
  const token = useState<string | null>("auth_token", () => null);
  const isAuthenticated = computed(() => !!token.value);

  const login = async (email: string, password: string) => {
    try {
      const response: any = await $fetch("http://localhost/api/login", {
        method: "POST",
        body: { email, password },
      });

      token.value = response.access_token;
      user.value = { email }; // Store user info

      // Store token in localStorage
      if (process.client) {
        localStorage.setItem("auth_token", response.access_token);
      }

      return { success: true };
    } catch (error: any) {
      console.error("Login error:", error);
      return {
        success: false,
        error: error?.data?.message || "Login failed",
      };
    }
  };

  const logout = async () => {
    try {
      if (token.value) {
        await $fetch("http://localhost/api/logout", {
          method: "POST",
          headers: {
            Authorization: `Bearer ${token.value}`,
          },
        });
      }

      token.value = null;
      user.value = null;

      if (process.client) {
        localStorage.removeItem("auth_token");
      }

      return { success: true };
    } catch (error) {
      console.error("Logout error:", error);
      token.value = null;
      user.value = null;
      if (process.client) {
        localStorage.removeItem("auth_token");
      }
      return { success: false };
    }
  };

  const loadToken = () => {
    if (process.client) {
      const savedToken = localStorage.getItem("auth_token");
      if (savedToken) {
        token.value = savedToken;
        user.value = { email: "user" }; // You can fetch user details if needed
      }
    }
  };

  return {
    user,
    token,
    isAuthenticated,
    login,
    logout,
    loadToken,
  };
};
