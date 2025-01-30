
using Microsoft.AspNetCore.Identity.EntityFrameworkCore;
using Microsoft.EntityFrameworkCore;
using ManoirIVAuthTest.Authentication;
using ManoirIVAuthTest.Models;

namespace ManoirIVAuthTest.DataAccess.Context
{
    public class ManoirDbContext : IdentityDbContext<ManoirUser, ManoirRole, string>
    {
        public ManoirDbContext(DbContextOptions<ManoirDbContext> options)
            : base(options)
        {
        }

        protected override void OnModelCreating(ModelBuilder builder)
        {
            base.OnModelCreating(builder);

            builder.Entity<ManoirUserRole>()
                .HasKey(ur => new { ur.UserId, ur.RoleId });

            builder.Entity<ManoirUserRole>()
                .HasOne<ManoirUser>()
                .WithMany()
                .HasForeignKey(ur => ur.UserId)
                .OnDelete(DeleteBehavior.Cascade);

            builder.Entity<ManoirUserRole>()
                .HasOne<ManoirRole>()
                .WithMany()
                .HasForeignKey(ur => ur.RoleId)
                .OnDelete(DeleteBehavior.Cascade);
        }
    }
}
