using Microsoft.AspNetCore.Identity;
using Microsoft.EntityFrameworkCore;
using ManoirIVAuthTest.Authentication;
using ManoirIVAuthTest.DataAccess.Context;
using ManoirIVAuthTest.Models;

var builder = WebApplication.CreateBuilder(args);

// Add Database Context
builder.Services.AddDbContext<ManoirDbContext>(options =>
    options.UseSqlServer(builder.Configuration.GetConnectionString("DefaultConnection")));

// Configure Identity
builder.Services.AddIdentity<ManoirUser, ManoirRole>()
    .AddEntityFrameworkStores<ManoirDbContext>()
    .AddDefaultTokenProviders();

// Add Controllers with Views
builder.Services.AddControllersWithViews();

var app = builder.Build();

if (!app.Environment.IsDevelopment())
{
    app.UseExceptionHandler("/Home/Error");
    app.UseHsts();
}

app.UseHttpsRedirection();
app.UseStaticFiles();
app.UseRouting();
app.UseAuthentication();
app.UseAuthorization();

app.MapControllerRoute(
    name: "default",
    pattern: "{controller=Home}/{action=Index}/{id?}");

app.Run();
