class User {
  final int id;
  final String name;
  final String email;
  final bool isActive;
  final String? profileImageUrl;
  final List<String>? roles;
  final List<String>? permissions;
  final DateTime? createdAt;

  User({
    required this.id,
    required this.name,
    required this.email,
    required this.isActive,
    this.profileImageUrl,
    this.roles,
    this.permissions,
    this.createdAt,
  });

  factory User.fromJson(Map<String, dynamic> json) {
    return User(
      id: json['id'],
      name: json['name'],
      email: json['email'],
      isActive: json['is_active'] ?? true,
      profileImageUrl: json['profile_image_url'],
      roles: (json['roles'] as List?)?.map((r) => r.toString()).toList(),
      permissions: (json['permissions'] as List?)?.map((p) => p.toString()).toList(),
      createdAt: json['created_at'] != null ? DateTime.tryParse(json['created_at']) : null,
    );
  }

  Map<String, dynamic> toJson() {
    return {
      'id': id,
      'name': name,
      'email': email,
      'is_active': isActive,
      'profile_image_url': profileImageUrl,
      'roles': roles,
      'permissions': permissions,
    };
  }

  String get primaryRole => roles?.isNotEmpty == true ? roles!.first : 'Staff';
}
